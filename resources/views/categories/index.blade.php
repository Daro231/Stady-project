@extends('tamplate.layout')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1>Category Page</h1>
                @if(session('warning'))
                    <div class="alert alert-warning" role="alert">
                        {{ session('warning') }}
                    </div> 
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                {{-- <th>ID</th> --}}
                                <th>Name</th>
                                <th>Icon</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                            <tr>
                                {{-- <th scope="row">{{ $category->id }}</th> --}}
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->icon_path }}
                                    {{-- <i class="{{ $category->icon_path }}"></i> --}}
                                </td>
                                <td><a href="{{ route('categories.edit', $category) }}"
                                    class="btn btn-sm btn-success"
                                    >Update</a> | 
                                    <form action="{{ route('categories.destroy', $category) }}"
                                            method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Delete this category?')" class="btn btn-sm btn-danger c:\wamp64\www\Myproject.rar" type="submit">
                                                Delete
                                            </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Form create new category --}}
            <div class="col-md-5">
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div> 
                @endif

                <form action="{{ route('categories.store') }}" method="POST" class="mt-4">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="icons" class="form-label">Icon Class</label>
                        <input type="text" class="form-control" id="icon_path" name="icon_path" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Category</button>
                </form>
            </div>
        </div>
    </div>
@endsection