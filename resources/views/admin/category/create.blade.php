@extends('admin.layouts.front', ['main_page' > 'yes'])
@section('content')

<body>
    <div class="content-wrapper">
        <div class="container">
            <h1>Create New Category</h1>

            <form action="{{ route('category.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success mt-3">Create</button>
            </form>
        </div>
    </div>
@endsection