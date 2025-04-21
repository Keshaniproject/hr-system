@extends('admin.layouts.fonts', ['main_page' > 'yes'])
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1></h1>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->

        <form method="POST" action="{{ route('register') }}" class="p-4 border rounded shadow-sm bg-light">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus
                    autocomplete="name">
                @if($errors->has('name'))
                    <div class="text-danger mt-1">{{ $errors->first('name') }}</div>
                @endif
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required
                    autocomplete="username">
                @if($errors->has('email'))
                    <div class="text-danger mt-1">{{ $errors->first('email') }}</div>
                @endif
            </div>

            <!-- Select Department -->
            {{-- <div class="mb-3">
                <label for="SelectDepartment" class="form-label">{{ __('Select Department') }}</label>
                <select id="SelectDepartment" name="department" class="form-select" required>
                    <option value="">Select Department</option>
                    @foreach($departments as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->get_Department }}</option>
                    @endforeach
                </select>

                @if($errors->has('department'))
                <div class="text-danger mt-1">{{ $errors->first('department') }}</div>
                @endif
            </div> --}}

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password" name="password" class="form-control" required
                    autocomplete="new-password">
                @if($errors->has('password'))
                    <div class="text-danger mt-1">{{ $errors->first('password') }}</div>
                @endif
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required
                    autocomplete="new-password">
                @if($errors->has('password_confirmation'))
                    <div class="text-danger mt-1">{{ $errors->first('password_confirmation') }}</div>
                @endif
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                {{-- <a class="text-decoration-none text-primary" href="{{ route('login') }}">--}}
                    {{-- {{ __('Already registered?') }}--}}
                    {{-- </a>--}}
                <button type="submit" class="btn btn-primary">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>

    <!-- /.content -->






@endsection



{{--
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .error {
            color: red;
            font-size: 0.9em;
            text-align: left;
            margin-top: -10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .register-link {
            margin-top: 15px;
            font-size: 0.9em;
        }

        .register-link a {
            color: #007bff;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .title-txt {
            font-size: 30px;
            color: #0c84ff;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <img src="/asset/frontend/images/includes/kr.png" alt="Keen Rabbits Logo"
            STYLE="width: 100px; margin-left: 0px;">
        <h2>Register</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
            @error('name')
            <div class="error">{{ $message }}</div>
            @enderror

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            @error('email')
            <div class="error">{{ $message }}</div>
            @enderror

            <input type="password" name="password" placeholder="Password" required>
            @error('password')
            <div class="error">{{ $message }}</div>
            @enderror

            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            @error('password_confirmation')
            <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Register</button>
        </form>
        <div class="register-link">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</body>

</html> --}}