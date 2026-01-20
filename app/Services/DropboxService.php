<?php

namespace App\Services;

use App\Models\DropboxToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class DropboxService
{
    public static function refreshAccessToken(DropboxToken $token): DropboxToken
    {
        // If token is still valid, return it
        if (Carbon::now()->lt($token->token_expires_at)) {
            return $token;
        }

        // Refresh the token
        $response = Http::asForm()->post('https://api.dropboxapi.com/oauth2/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $token->refresh_token,
            'client_id' => config('services.dropbox.client_id'),
            'client_secret' => config('services.dropbox.client_secret'),
        ]);

        if ($response->successful()) {
            $data = $response->json();

            $token->update([
                'access_token' => $data['access_token'],
                'token_expires_at' => Carbon::now()->addSeconds($data['expires_in']),
            ]);

            return $token;
        }

        throw new \Exception("Token refresh failed: " . $response->body());
    }
}
