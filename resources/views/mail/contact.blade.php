<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Submission</title>
</head>
<body>
    <h2>New Contact Form Submission</h2>

    <p><strong>Name:</strong> {{ $data->first_name }} {{ $data->last_name }}</p>
    <p><strong>Email:</strong> {{ $data->email }}</p>
    <p><strong>Subject:</strong> {{ $data->subject ?? 'N/A' }}</p>
    <p><strong>Message:</strong> {{ $data->message }}</p>

    <p><em>Submitted at: {{ $data->created_at->format('d M Y h:i A') }}</em></p>
</body>
</html>