@extends('tamplate.layout')
@section('content')


<div class="container mt-5">
    <form action="{{ route('tasks.store') }}" method="POST" class="mt-4">
        @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" class="form-control" id="description" name="description" required>
            </div>
            <div class="mb-3">
                <label for="categories_id" class="form-label">Category</label>
                {{-- <input type="text" class="form-control" id="category_id" name="category_id" required> --}}
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Task</button>                 
    </form>
</div>

@endsection