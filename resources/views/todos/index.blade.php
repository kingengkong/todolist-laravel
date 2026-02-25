<!DOCTYPE html>
<html>
<head>
    <title>Todo List Laravel 10</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Todo List</h2>

    {{-- FORM TAMBAH --}}
    <form action="{{ route('todos.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-2">
            <input type="text" name="title" class="form-control"
                placeholder="Judul Todo" required>
        </div>
        <div class="mb-2">
            <textarea name="description" class="form-control"
                placeholder="Deskripsi (opsional)"></textarea>
        </div>
        <button class="btn btn-success">Tambah</button>
    </form>

    {{-- SEARCH + FILTER --}}
    <form method="GET" action="{{ route('todos.index') }}" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari todo..." value="{{ $search }}">
            </div>

            <div class="col-md-3">
                <select name="filter" class="form-select">
                    <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>All</option>
                    <option value="pending" {{ $filter == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $filter == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">Apply</button>
            </div>
        </div>
    </form>

    {{-- TABLE --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="60px">Status</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th width="180px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($todos as $todo)
                <tr class="{{ $todo->is_completed ? 'table-success' : '' }}">
                    <td>
                        {{-- TOGGLE TANPA FORM --}}
                        <button 
                            type="button"
                            class="btn btn-sm toggle-btn 
                            {{ $todo->is_completed ? 'btn-secondary' : 'btn-success' }}"
                            data-id="{{ $todo->id }}">
                            {{ $todo->is_completed ? '↺' : '✓' }}
                        </button>
                    </td>

                    <td class="todo-title">
                        @if($todo->is_completed)
                            <s>{{ $todo->title }}</s>
                        @else
                            {{ $todo->title }}
                        @endif
                    </td>

                    <td class="todo-desc">
                        @if($todo->is_completed)
                            <s>{{ $todo->description }}</s>
                        @else
                            {{ $todo->description }}
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('todos.edit', $todo->id) }}"
                            class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('todos.destroy', $todo->id) }}"
                            method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Tidak ada todo
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center">
        {{ $todos->links() }}
    </div>

</div>


{{-- SCRIPT TARUH DI BAWAH --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".toggle-btn").forEach(button => {
        button.addEventListener("click", function () {

            let todoId = this.dataset.id;
            let btn = this;
            let row = btn.closest("tr");

            fetch(`/todos/${todoId}/toggle`, {
                method: "PATCH",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                }
            })
            .then(response => response.json())
            .then(data => {

                if (data.is_completed) {
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-secondary');
                    btn.innerHTML = "↺";

                    row.classList.add("table-success");
                    row.querySelector(".todo-title").innerHTML =
                        "<s>" + row.querySelector(".todo-title").innerText + "</s>";
                    row.querySelector(".todo-desc").innerHTML =
                        "<s>" + row.querySelector(".todo-desc").innerText + "</s>";

                } else {
                    btn.classList.remove('btn-secondary');
                    btn.classList.add('btn-success');
                    btn.innerHTML = "✓";

                    row.classList.remove("table-success");
                    row.querySelector(".todo-title").innerHTML =
                        row.querySelector(".todo-title").innerText;
                    row.querySelector(".todo-desc").innerHTML =
                        row.querySelector(".todo-desc").innerText;
                }

            });

        });
    });

});
</script>

</body>
</html>
