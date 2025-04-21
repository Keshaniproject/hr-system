@extends('admin.layouts.front', ['main_page' => 'yes'])

@section('content')
    <style>
        .popout-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            padding: 15px;
        }

        .popout-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        }

        .popout-button {
            display: block;
            margin: 10px auto 0;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border-radius: 20px;
            padding: 10px 15px;
            border: 2px solid transparent;
            /* Add border */
            transition: all 0.2s ease;
            text-decoration: none;
        }

        /* Button hover styles */
        .popout-button:hover {
            background-color: #fff !important;
            color: #0f457f !important;
            border-color: #0f457f;
            /* Border color on hover */
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }

        /* Specific border colors for different buttons */
        .btn-primary {
            border-color: #007bff;
        }

        .btn-primary:hover {
            border-color: #0056b3;
        }

        .btn-success {
            border-color: #28a745;
        }

        .btn-success:hover {
            border-color: #218838;
        }

        .btn-warning {
            border-color: #ffc107;
        }

        .btn-warning:hover {
            border-color: #e0a800;
        }
    </style>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Posts Count -->
                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-info popout-card">
                            <div class="inner">
                                <h3>{{ $postsCount }}</h3>
                                <p>Total Posts</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <a href="{{ route('DetailsPost') }}" class="btn btn-primary popout-button">Post Details</a>
                        </div>
                    </div>

                    <!-- Documents Count -->
                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-success popout-card">
                            <div class="inner">
                                <h3>{{ $servicesCount }}</h3>
                                <p>Total Documents</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <a href="{{ route('services.index') }}" class="btn btn-primary popout-button">Services</a>
                        </div>
                    </div>

                    <!-- Projects Count -->
                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-warning popout-card">
                            <div class="inner">
                                <h3>{{ $projectsCount }}</h3>
                                <p>Total Projects</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <a href="{{ route('projects.index') }}" class="btn btn-primary popout-button">Projects</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection