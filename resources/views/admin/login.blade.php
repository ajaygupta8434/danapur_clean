@extends('admin.layout.main')
@section('content')
    <div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header text-center bg-secondary text-white">
                <h3>Admin Login</h3>
            </div>
            <div class="card-body">
                <form action="{{route('adminloginMatch')}}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="Enter admin email">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Enter password">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">Login</button>
                    </div>
                        @if(session('error'))
                        <div class="alert alert-danger mt-3">
                            {{ session('error') }}
                        </div>
                    @endif
                </form>
               <div class="m-4 text-center">
                    <p>If you have no account <a href="{{route('adminsignUp')}}">Sign Up</a></p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection