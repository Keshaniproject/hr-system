@extends('admin.layouts.front', ['main_page' > 'yes'])
@section('content')
    <div class="content-wrapper">
        <div class="container">
            <h1>Edit Category</h1>

            <form action="{{ route('category.update', $Category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $Category->name }}" required>
                </div>
                <button type="submit" class="btn btn-success mt-3">Update</button>
            </form>
        </div>
    </div>

@endsection