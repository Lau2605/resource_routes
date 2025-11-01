<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <li>Projectcode: {{ $project->project_code }}</li>
        <li>Naam: {{ $project->name }}</li>
        <li>Status: {{ ucfirst($project->status) }}</li>
        <li>Startdatum: {{ $project->start_date }}</li>
    </ul>
    <a href="{{ route('projects.index') }}" >
                    Terug
</a>
</body>
</html>