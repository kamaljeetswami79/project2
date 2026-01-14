<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Open Data Request</title>
</head>
<body>
    <h2>New Open Data Request Submitted</h2>
    <p><strong>Name:</strong> {{ $data->name }}</p>
    <p><strong>Email:</strong> {{ $data->email }}</p>
    <p><strong>Institution:</strong> {{ $data->institution }}</p>
    <p><strong>Address:</strong> {{ $data->address }}</p>
    <p><strong>Contact Number:</strong> {{ $data->contact_number }}</p>
    <p><strong>Country:</strong> {{ $data->country }}</p>
    <p><strong>Research Objective:</strong> {{ $data->research_objective }}</p>
    <p><strong>Funding Sources:</strong> {{ $data->funding_sources }}</p>
    <p><strong>Datasets Requested:</strong> {{ $data->datasets_requested }}</p>
    <p><strong>Variables:</strong> {{ $data->variables }}</p>
    <p><strong>Additional Info:</strong> {{ $data->additional_information ?? 'N/A' }}</p>
</body>
</html>
