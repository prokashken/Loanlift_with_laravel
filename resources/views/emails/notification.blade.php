<!DOCTYPE html>
<html>
<head>
    <title>New Appointment Notification</title>
</head>
<body>
    <h1>New Appointment Notification</h1>
    <p>You have a new appointment with the following details:</p>
    <ul>
        <li><strong>Client Name:</strong> {{ $form_data->name }}</li>
        <li><strong>Mobile Number:</strong> {{ $form_data->mobile_number }}</li>
        <li><strong>Email:</strong> {{ $form_data->email }}</li>
        <li><strong>Loan Type:</strong> {{ $form_data->loan_type }}</li>
        <li><strong>Message:</strong> {{ $form_data->massage }}</li>
    </ul>
</body>
</html>
