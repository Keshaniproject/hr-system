@extends('admin.layouts.front')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h4>Upload Files</h4>
            </div>
        </section>

        <section class="content">
            <div class="card card-info">
                <div class="card-body">
                    <form method="POST" action="{{ route('adminstore.filecategory', $subcategory->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Choose Images</label>
                            <input type="file" name="images[]" class="form-control" multiple required>
                        </div>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </form>
                </div>
            </div>




            {{-- SHOW EXISTING FILES --}}
            @if ($subcategory->images->count() > 0)
                <div class="card mt-4">
                    <div class="card-body">
                        <h5>Uploaded Files:</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>File Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subcategory->images as $image)
                                    <tr>
                                        <td>{{ $image->filename }}</td>
                                        <td>
                                            <a href="{{ asset('asset/images/' . $image->filename) }}" class="btn btn-info btn-sm"
                                                target="_blank">View</a>

                                            <form method="POST" action="{{ route('admindelete.filecategory', $image->id) }}"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete this file?')">Delete</button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif



        </section>
    </div>
@endsection