@extends('tamplate.layout')
@section('content')


<div class="container mt-5">
    <form action="{{ route('tasks.store') }}" method="POST" class="mt-4">
        @csrf
            <div class="mb-3">
                <label for="icon" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="icon" class="form-label">Description</label>
                <input type="text" class="form-control" id="description" name="description" required>
            </div>
            <div class="mb-3">
                <label for="categories_id" class="form-label">Category</label>
                <input type="text" class="form-control" id="category_id" name="category_id" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Task</button>                 
    </form>
</div>

@endsection