<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<h2>New Application Submitted</h2>
	<p>Applicant Name: {{ $application_data->your_name ?? 'N/A' }}</p>
	<p>Email: {{ $application_data->email ?? 'N/A' }}</p>
	<p>Documents Link: {{ $application_data->pdf ?? 'N/A' }}</p>
	<!-- Add more fields as needed -->
</body>
</html>