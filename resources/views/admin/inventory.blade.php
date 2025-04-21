
@extends('admin.layouts.front')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Inventory Details</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Inventory</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Add New Inventory Item</h3>
                    </div>
                    
                    <form class="form-horizontal" method="POST" action="{{ route('store.admininventory') }}">
                        @csrf
                        <input type="hidden" name="parent_id" value="0">
                        
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="office_name">Department</label>
                                        <div class="input-group">
                                        
                                            <input type="text" class="form-control @error('office_name') is-invalid @enderror" 
                                                id="office_name" name="office_name" placeholder="Enter department" 
                                                value="{{ old('office_name') }}" required>
                                            @error('office_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inventory_type">Inventory Type</label>
                                        <div class="input-group">
                                           
                                            <input type="text" class="form-control @error('inventory_type') is-invalid @enderror" 
                                                id="inventory_type" name="inventory_type" placeholder="Enter inventory type" 
                                                value="{{ old('inventory_type') }}" required>
                                            @error('inventory_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="quantity">Quantity</label>
                                        <div class="input-group">
                                           
                                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                                id="quantity" name="quantity" placeholder="Enter quantity" 
                                                value="{{ old('quantity') }}" required min="0">
                                            @error('quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="use_status">Use Status</label>
                                        <div class="input-group">
                                            
                                            <select class="form-control @error('use_status') is-invalid @enderror" 
                                                id="use_status" name="use_status" required>
                                                <option value="">Select status</option>
                                                <option value="Used" {{ old('use_status') == 'Used' ? 'selected' : '' }}>Used</option>
                                                <option value="Unused" {{ old('use_status') == 'Unused' ? 'selected' : '' }}>Unused</option>
                                                <option value="Maintenance" {{ old('use_status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                            </select>
                                            @error('use_status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inventory_name">Inventory Name</label>
                                        <div class="input-group">
                                           
                                            <input type="text" class="form-control @error('inventory_name') is-invalid @enderror" 
                                                id="inventory_name" name="inventory_name" placeholder="Enter inventory name" 
                                                value="{{ old('inventory_name') }}" required>
                                            @error('inventory_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_name">Owner Name</label>
                                        <div class="input-group">
                                           
                                            <input type="text" class="form-control @error('user_name') is-invalid @enderror" 
                                                id="user_name" name="user_name" placeholder="Enter owner name" 
                                                value="{{ old('user_name') }}" required>
                                            @error('user_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        Save
                                    </button>
                                    {{-- <div class="card-body">
                                        
                                        <a href="{{ route('admininventory.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-eye"></i> View Inventory
                                        </a>

                                        
                                        <a href="{{ route('admininventory.edit.latest') }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Edit Latest Entry
                                        </a>
                                    </div> --}}
                                   
                                    <button type="button" class="btn btn-default float-right" onclick="window.history.back()">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    



<!-- Inventory Table -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Main Inventory List</h3>
                    </div>

                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Department</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Owner</th>
                                    <th>Qty</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($inventories as $inventory)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $inventory->office_name }}</td>
                                        <td>{{ $inventory->inventory_type }}</td>
                                        <td>{{ $inventory->inventory_name }}</td>
                                        <td>{{ $inventory->user_name }}</td>
                                        <td>{{ $inventory->quantity }}</td>
                                        <td>{{ $inventory->use_status }}</td>
                                        <td>
                                            <a href="{{ route('admininventory.edit.latest', $inventory->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            
                                            
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>Office</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Owner</th>
                                    <th>Qty</th>
                                    <th>Status</th>
                                    <th>Actions</th>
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

@push('styles')
<style>
    .card-primary.card-outline {
        border-top: 3px solid #007bff;
    }
    .form-group label {
        font-weight: 500;
    }
    .input-group-text {
        width: 40px;
        justify-content: center;
    }
    .card {
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        border-radius: 10px;
    }
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        padding: 8px 20px;
    }
    .btn-default {
        background-color: #f8f9fa;
        border-color: #ddd;
        padding: 8px 20px;
    }
</style>
@endpush