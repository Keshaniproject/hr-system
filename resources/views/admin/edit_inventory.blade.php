@extends('admin.layouts.front', ['main_page' => 'yes'])

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Inventory</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.inventory') }}">Inventory</a></li>
                            <li class="breadcrumb-item active">Edit Inventory</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Edit Inventory Form</h3>
                </div>

                <form class="form-horizontal" method="POST" action="{{ route('adminupdate.inventory', $inventory->id) }}">
                    @csrf
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Office Name</label>
                            <div class="col-sm-10">
                                <input type="text" name="office_name" class="form-control"
                                    value="{{ old('office_name', $inventory->office_name) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Inventory Type</label>
                            <div class="col-sm-10">
                                <input type="text" name="inventory_type" class="form-control"
                                    value="{{ old('inventory_type', $inventory->inventory_type) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Inventory Name</label>
                            <div class="col-sm-10">
                                <input type="text" name="inventory_name" class="form-control"
                                    value="{{ old('inventory_name', $inventory->inventory_name) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Owner Name</label>
                            <div class="col-sm-10">
                                <input type="text" name="user_name" class="form-control"
                                    value="{{ old('user_name', $inventory->user_name) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Quantity</label>
                            <div class="col-sm-10">
                                <input type="number" name="quantity" class="form-control"
                                    value="{{ old('quantity', $inventory->quantity) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Use Status</label>
                            <div class="col-sm-10">
                                <select name="use_status" class="form-control" required>
                                    <option value="Used" {{ old('use_status', $inventory->use_status) == 'Used' ? 'selected' : '' }}>Used</option>
                                    <option value="Unused" {{ old('use_status', $inventory->use_status) == 'Unused' ? 'selected' : '' }}>Unused</option>
                                    <option value="Maintenance" {{ old('use_status', $inventory->use_status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-info">Update</button>
                        <button type="button" class="btn btn-default float-right"
                            onclick="window.history.back()">Cancel</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection