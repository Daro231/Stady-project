@extends('tamplate.layout')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 ">
                <h2 class="mb-4">Edit Category</h2>
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="icon_path" class="form-label">Icon Path</label>
                        <input type="text" class="form-control" id="icon_path" name="icon_path" value="{{ $category->icon_path }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </form>
            </div>      
        </div>
    </div>
@endsection