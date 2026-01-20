<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DropboxToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class DropboxController extends Controller
{
 
    public function connect()
    {
        $clientId = config('services.dropbox.client_id');
        $redirectUri = route('dropbox.callback');

        $authUrl = "https://www.dropbox.com/oauth2/authorize?" . http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'token_access_type' => 'offline',
            'force_reapprove' => 'true',
        ]);

        return redirect($authUrl);
    }

    public function callback(Request $request)
    {
        $code = $request->query('code');
        $clientId = config('services.dropbox.client_id');
        $clientSecret = config('services.dropbox.client_secret');
        $redirectUri = route('dropbox.callback');

        $response = Http::asForm()->post('https://api.dropboxapi.com/oauth2/token', [
            'code' => $code,
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            DropboxToken::updateOrCreate(
                ['user_id' => Auth::id()],
                [
                    'access_token' => $data['access_token'],
                    'refresh_token' => $data['refresh_token'],
                    'expires_in' => $data['expires_in'],
                    'token_expires_at' => now()->addSeconds($data['expires_in']),
                ]
            );

            return redirect()->route('dashboards.index')->with('success', 'Dropbox connected!');
        }

        return response()->json(['error' => 'OAuth failed', 'details' => $response->json()], 400);
    }

    // Refresh access token if expired
    private function getValidAccessToken()
    {
        $token = DropboxToken::where('user_id', Auth::id())->firstOrFail();

        if (now()->gte($token->token_expires_at)) {
            $clientId = config('services.dropbox.client_id');
            $clientSecret = config('services.dropbox.client_secret');

            $response = Http::asForm()->post('https://api.dropboxapi.com/oauth2/token', [
                'grant_type' => 'refresh_token',
                'refresh_token' => $token->refresh_token,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $token->update([
                    'access_token' => $data['access_token'],
                    'expires_in' => $data['expires_in'],
                    'token_expires_at' => now()->addSeconds($data['expires_in']),
                ]);
            } else {
                throw new \Exception('Failed to refresh Dropbox token.');
            }
        }

        return $token->access_token;
    }

    // Example usage: List files
    public function listFiles()
    {
        $accessToken = $this->getValidAccessToken();

        $response = Http::withToken($accessToken)->post(
            'https://api.dropboxapi.com/2/files/list_folder',
            ['path' => '']
        );

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json(['error' => 'Failed to list files'], 500);
    }

}
