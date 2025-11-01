<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('projects.update', [$project -> id]) }}" method="POST">
      @csrf
      @method('PUT')

        <div>
            <label for="project_code">Project code:</label>
            <input type="text" name="project_code" id="project_code" required>
        </div>

        <div>
            <label for="name">Naam:</label>
            <input type="text" name="name" id="name" required>
        </div>  

        <div>
            <label for="status">Status:</label>
            <select name="status" id="status" required>
                <option value="planned">Planned</option>
                <option value="active">Active</option>
                <option value="on_hold">On Hold</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div>
            <label for="start_date">Startdatum:</label>
            <input type="date" name="start_date" id="start_date" required>
        </div>

        <button type="submit">Opslaan</button>
    </form>
    <a href="{{ route('projects.index') }}" >
                    Terug
</a>
</body>
</html>