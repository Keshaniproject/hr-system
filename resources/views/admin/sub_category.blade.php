@extends('admin.layouts.front', ['main_page' > 'yes'])
@section('content')

  <body>

    <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
        <h1>Sub Folder Table</h1>
        </div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          {{-- <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li> --}}
          <li class="breadcrumb-item"><a href="{{route('admin.category')}}">Company</a></li>
          <li class="breadcrumb-item active">SubFolder/li>
        </ol>
        </div>
      </div>
      </div>
    </section>

    @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

    {{-- category form --}}
    <section class="content">
      <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title">Sub Folder Form</h3>
      </div>

      <form class="form-horizontal" method="POST" action="{{ route('store.adminsubcategory') }}"
        enctype="multipart/form-data">
        @csrf
        <div class="card-body">
        <div class="form-group row">
          <label for="categoryName" class="col-sm-2 col-form-label">Company Name</label>
          <div class="col-sm-10">
          <input type="text" class="form-control" id="categoryName" name="category_name"
            value="{{ $mainCategory->category_name }}" readonly>
          <input type="hidden" name="category_id" value="{{ $mainCategory->id }}">
          </div>
        </div>

        <div class="form-group row">
          <label for="subcategoryName" class="col-sm-2 col-form-label">Subfolder Name</label>
          <div class="col-sm-10">
          <input type="text" class="form-control" id="subcategoryName" name="subcategory_name"
            placeholder="Enter subfolder name" required>
          </div>
        </div>



        </div>

        <div class="card-footer">
        <button type="submit" class="btn btn-info">Save</button>
        <button type="button" class="btn btn-default float-right" onclick="window.history.back()">Cancel</button>
        </div>
      </form>
      </div>
    </section>




    <!-- sub category table -->
    <section class="content">
      <div class="container-fluid">
      <div class="row">
        <div class="col-12">
        <div class="card">
        </div>

        <div class="card">
          <div class="card-header">
          <h3 class="card-title">Sub Folder Table</h3>
          </div>
          <div class="card-body">

          <table id="example1" class="table table-bordered table-striped">
            <thead>
            <tr>
              <th style="width: 10px">#</th>
              <th>Sub Folder Name</th>
              <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($subCategories as $subCategory)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $subCategory->category_name }}</td>

          <td class="action-icons">
          <a href="{{ route('adminadd.filecategory', $subCategory->id) }}" class="text-success">
          <span class="btn btn-success"><i class="fas fa-upload"></i> New File</span>
          </a>

          <a href="{{ route('adminedit.subcategory', $subCategory->id) }}" class="text-warning">
          <span class="btn btn-warning"><i class="fas fa-edit"></i> Edit</span>
          </a>
          <a href="{{ route('admindelete.subcategory', $subCategory->id) }}" class="text-danger"
          onclick="confirmDelete(event)">
          <span class="btn btn-danger"><i class="fas fa-trash"></i> Delete</span>
          </a>
          <a href="{{ route('adminview.filecategory', $subCategory->id) }}" class="text-secondary">
          <span class="btn btn-secondary"><i class="fas fa-eye"></i> View Files</span>
          </a>
          </td>
        </tr>

      @endforeach
            </tbody>
            <tfoot>
            <tr>
              <th style="width: 10px">#</th>
              <th>Sub Folder Name</th>
              <th>Action</th>
            </tr>
            </tfoot>
          </table>
          </div>

        </div>

        </div>

      </div>

      </div>

    </section>

    </div>
  @endsection