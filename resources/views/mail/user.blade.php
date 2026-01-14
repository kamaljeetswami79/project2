<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Application Received</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        h2 {
            color: #333;
        }
        p {
            line-height: 1.6;
            color: #555;
        }
        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #999;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>New Application Received</h2>

    <p><strong>Name:</strong> {{ $data->name }}</p>
    <p><strong>Email:</strong> {{ $data->email }}</p>
    <p><strong>Phone:</strong> {{ $data->phone ?? 'N/A' }}</p>
    <p><strong>Role Interested:</strong> {{ $data->role ?? 'N/A' }}</p>
    <p><strong>Interest:</strong> {{ $data->interest ?? 'N/A' }}</p>
    <p><strong>Willing to Relocate:</strong> {{ $data->relocate ? 'Yes' : 'No' }}</p>
    <p><strong>CV:</strong>
        @if($data->cv)
            <a href="{{ asset('storage/' . $data->cv) }}" target="_blank">Download CV</a>
        @else
            Not Uploaded
        @endif
    </p>

    {{-- <a href="{{ url('/admin/applications/' . $data->id) }}" class="button">View Application</a> --}}

    <div class="footer">
        &copy; {{ now()->year }} {{ env('APP_NAME') }}. All rights reserved.
    </div>
</div>
</body>
</html>
