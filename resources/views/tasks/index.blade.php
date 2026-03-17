@extends('tamplate.layout')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1></h1>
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
                                <th>Tille</th>
                                <th>Description</th>
                                <th>Category</th>
                                
                                
                            </tr>
                        </thead>     
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr>
                                    {{-- <td>{{ $task->id }}</td> --}}
                                    <td>{{ $task->title }}</td>
                                    <td>{{ $task->description }}</td>
                                    <td>{{ $task->category->name }}</td>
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
            </div>
        </div>
    </div>
@endsection