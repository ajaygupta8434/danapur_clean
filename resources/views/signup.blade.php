@extends('layout.main')
@section('content')

<div class="container-fluid p-1">
    <h1 class="text-center"><i class="fa-regular fa-address-card"></i> Register User</h1>
</div>

<section>
    <div class="container my-2">
        <div class="row">
            <!-- Signup Form -->
            <div class="col-lg-6 shadow p-4">
                <form action="{{ route('registerSave') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label">User Name</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Enter your name">
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email">
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter your phone number">
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter password">
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" id="confirm_password" name="password_confirmation" class="form-control" placeholder="Confirm password">
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Image</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn my-btn w-100">Register</button>
                </form>

                <!-- Display Errors -->
                @if($errors->any())
                <div class="card-footer text-body-secondary mt-3">
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif
            </div>

            <!-- Login Modal -->
            <div class="col-lg-6 ms-auto">
                <div class="modal fade" id="loginModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content p-3">
                            <h5>Login</h5>
                            <hr>
                            <form action="{{ route('loginMatch') }}" method="POST">
                                @csrf

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter email" required>
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn my-btn">Log In</button>

                                <div class="signup mt-2">
                                    <p>Don't have an account? <a href="{{ url('signup') }}">Sign up</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>                        
    </div>
</section>

@endsection
