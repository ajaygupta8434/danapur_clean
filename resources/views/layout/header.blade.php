<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Home Page</title>

    <!-- ✅ Bootstrap CSS (latest stable ek hi use karo) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- ✅ Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" crossorigin="anonymous" />

    <!-- ✅ Custom CSS (sabse last me rakho taaki override ho sake) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
     <link rel="stylesheet" href="{{ asset('css/darkstyle.css') }}">
  </head>
  <body>
    
    <!-- ✅ Navbar -->
    <section>
      <div class="nav-container">
        <nav class="navbar navbar-expand-sm navbar-light bg-light">
          <div class="container-fluid">

            <!-- Logo -->
            <div>
              <img src="{{ asset('assets/image/logo/SafaiWala.png') }}" class="navbar-logo" alt="Logo" style="height:40px;">
            </div>

            <!-- Mobile Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
              aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Items -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
             <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
    <li class="nav-item">
        <a class="nav-link me-3 items" href="{{url('/')}}">Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link me-3 items" href="#about">About Us</a>
    </li>
 
    <!-- ✅ Agar user login nahi hai -->
    @guest
        <li class="nav-item">
            <a class="nav-link me-3 items" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
        </li>
    @endguest

    <!-- ✅ Agar user login hai -->
    @auth
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle me-3 items" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                {{ Auth::user()->username }} {{-- yahan naam dikhega --}}
            </a>
            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </li>
    @endauth

     <button class="btn btn-outline-secondary ms-auto btn-sm"   id="modeToggle">
        🌙 Dark Mode
    </button>
</ul>

            </div>
          </div>
        </nav>
      </div>
    </section>


  

