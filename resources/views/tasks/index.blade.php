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
                                <th>Name</th>
                                <th>Icon</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>                        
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