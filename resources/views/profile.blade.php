  @extends('layout.main')
     @section('content')
<div class="container p-5  shadow" >
    <div class="row">
        <div class="col-lg-7 ms-auto">
            <h1>Profile</h1>
        </div>
    </div>
  <div class="row">
    <div class="col-lg-7 my-4 "style="border-radius:40px;">
        <div class="mb-3">
    <img class="img-fluid img-thumbnail"
         src="{{ asset('storage/' . Auth::user()->image) }}"
         alt="user image"
         width="150"
         height="150">
</div>

        <div class="d-flex mb-3">
            <h2>User Name : </h2>
            <h5 class="mx-3">  {{ Auth::user()->username }}</h5>
        </div>
         <div class="d-flex mb-3">
            <h2>User Email : </h2>
            <h5 class="mx-3">  {{ Auth::user()->email }}</h5>
        </div>
         <div class="d-flex mb-3">
            <h2>Phone Number : </h2>
            <h5 class="mx-3">  {{ Auth::user()->phone }}</h5>
        </div>
        <div class="d-flex mb-3">
            <a href="#" class="btn my-btn me-3">Update</a>
             <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger ">Logout</button>
                    </form>
        </div>
    </div>

  </div>
</div>
     @endsection