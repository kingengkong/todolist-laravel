<!DOCTYPE html>
<html>
<head>
    <title>Edit Todo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Todo</h2>

    <form action="{{ route('todos.update', $todo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title"
                value="{{ $todo->title }}"
                class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description"
                class="form-control">{{ $todo->description }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('todos.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
