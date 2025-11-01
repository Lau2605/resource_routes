<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @foreach ($projects as $project)
            <ul>
                <li>{{ $project->project_code }}</li>
                <li>{{ $project->name }}</li>
                <li>
                    <a href="{{ route('projects.show', $project) }}">Detailweergave</a>
                </li>
                <li>
                     <a href=" {{ route('projects.edit', [$project]) }}" >
                    Project bewerken
</a>
                </li>
                <form action="{{ route('projects.destroy', $project->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Project verwijderen</button>
</form>
               
</ul>
        @endforeach
        <a href="{{ route('projects.create') }}" >
                    Project toevoegen
</a>


</body>
</html>