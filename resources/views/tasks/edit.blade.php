<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>
</head>
<body>

<h1>Edit Tugas</h1>

<form method="POST" action="/tasks/{{ $task->id }}">
    @csrf
    @method('PUT')

    <input type="text"
           name="title"
           value="{{ $task->title }}"
           required>

    <input type="text"
           name="description"
           value="{{ $task->description }}">

    <input type="date"
           name="due_date"
           value="{{ $task->due_date }}"
           required>

    <button type="submit">
        Simpan
    </button>
</form>

</body>
</html>