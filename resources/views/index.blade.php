   @extends('layout.main')
     @section('content')

@if(session('success'))
  <div id="success-alert" class="alert alert-success text-center mt-3">
      {{ session('success') }}
  </div>

  <script>
      // 3 seconds ke baad alert hide ho jayega
      setTimeout(function() {
          var alert = document.getElementById('success-alert');
          if(alert) {
              alert.style.display = 'none';
          }
      }, 3000); // 3000ms = 3 seconds
  </script>
@endif


  <!-- Hero with 3 videos (no controls) -->
   
    <section class="hero-section position-relative">
  <!-- Background Video/Image -->
  <div class="hero-bg">
    <video autoplay muted loop class="w-100" style="object-fit: cover; height: 80vh;">
      <source src="{{ asset('assets/video/ads.mp4') }}" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </div>

  <!-- Overlay -->
  <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.4);"></div>

  <!-- Hero Content -->
  <div class="hero-content position-absolute top-50 start-50 translate-middle text-center text-white">
    <div>

    
     <div class="tittle">
  <div class="d-flex">
    <p class="safai">Safai</p>
    <p class="wala">Wala</p>
  </div>
  <p class="sub-tittle">Safai Jo Laaye Mushkaan</p>
</div>


      
    </div>
   
    <p class="lead">Water Tank | Home | Office | Kitchen | Floor Cleaning</p>
    <a href="#plans" class="my-btn btn-lg mt-3 ms-2">View Plans</a>

  </div>
</section>


                        
<section class="service-container py-5">
  <!-- Header -->
 <div class="container">
   <div class="services-header text-center mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Our Services</h3>
    <a href="{{route('servicelist')}}" class="btn btn-secondary  btn-sm">
        More Services
    </a>
</div>
 </div>

    <div class="underline"></div>
    <p class="text-muted">Choose the best cleaning solution for your home & office</p>
  </div>
  <div class="container">
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">

        @foreach($services as $service)
        <!-- Dynamic Card -->
        <div class="swiper-slide">
          <div class="card service-card">
            <div class="img-wrapper">
              <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" alt="{{ $service->name }}">
              <div class="overlay"></div>
            </div>
            <div class="card-body text-center">
              <h5 class="card-title">{{ $service->name }}</h5>
              <h6 class="price">₹ {{ $service->price }}/-</h6>
              
              <a href="{{ url('booking/services1/' . $service->id) }}" class="btn my-btn m-2">Book Now</a>
               <a href="{{ route('serviceDetails', $service->id) }}" class="btn btn-secondary m-2">View Details</a>
            </div>
          </div>
        </div>
    @endforeach
      </div>
      <!-- Arrows -->
      <div class="swiper-button-next btn-next"></div>
      <div class="swiper-button-prev btn-prev"></div>
    </div>
  </div>
</section>

                    
<section class="subscription" id="plans">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Info -->
      <div class="col-lg-4 d-flex flex-column justify-content-center">
        <div class="plan-info-box">
          <h2 class="plan-title">Choose Your Plan</h2>
          <p class="plan-desc">
            Flexible pricing with <strong>3 months</strong>, <strong>6 months</strong>, and <strong>yearly</strong> options. 
            Pick what suits you best!
          </p>
          <ul class="plan-points">
            <li>✔ Affordable Packages</li>
            <li>✔ Cancel Anytime</li>
            <li>✔ 24/7 Support</li>
          </ul>
        </div>
      </div>

      <!-- Right Cards -->
      <div class="col-lg-8">
        <div class="row">
          <div class="plans-container">
            
            @forelse($plans as $plan)
              <div class="plan-card {{ $plan->popular ? 'popular' : '' }}">
                @if($plan->popular)
                  <div class="badge">Most Popular</div>
                @endif

                <h3>{{ $plan->name }}</h3>
                <p class="price">₹{{ $plan->price }} <span>/{{ $plan->duration }}</span></p>
                
                <ul class="features">
                  @foreach(json_decode($plan->features ?? '[]') as $feature)
                    <li>✔ {{ $feature }}</li>
                  @endforeach
                </ul>

                <button 
                  class="my-btn subscribe-btn"
                  data-plan-id="{{ $plan->id }}"
                  data-bs-toggle="modal"
                  data-bs-target="#subscribeModal">
                  Subscribe
                </button>

                <script>
document.addEventListener("DOMContentLoaded", function () {
    const subscribeButtons = document.querySelectorAll(".subscribe-btn");
    const hiddenInput = document.getElementById("selectedPlanId");

    subscribeButtons.forEach(button => {
        button.addEventListener("click", function () {
            let planId = this.getAttribute("data-plan-id");
            hiddenInput.value = planId; // ✅ hidden input me plan_id set hoga
        });
    });
});
</script>

              </div>
            @empty
              <p class="text-muted">No plans available right now.</p>
            @endforelse

          </div>
        </div>
      </div>

    </div>
  </div>
</section>



  
<!-- Fullscreen Alert Overlay -->
<div id="loginAlertOverlay">
    <div class="alert-box">
        <h5>You are not logged in!</h5>
        <button class="btn my-btn mt-3" data-bs-toggle="modal" data-bs-target="#loginModal" 
            onclick="hideOverlay()">Login</button>
    </div>
</div>


<!-- ✅ Login Modal --> 
<div class="modal fade" id="loginModal" tabindex="-1"> 
  <div class="modal-dialog modal-dialog-centered">
     <div class="modal-content p-3">
       <h5>Login</h5>
       <hr> 
           <form action="{{route('loginMatch')}}" method="POST">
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
        <button type="submit" class="btn my-btn w-100">Log In</button>
    </form>
               
               <div class="signup mt-2"> <p>You haven't any account? <a href="{{url('signup/')}}">Sign up</a></p> </div> </div> </div> </div>




               <!-- ✅ Subscribe Modal -->
<div class="modal fade" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="subscribeModalLabel">Subscribe Plan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="{{ route('subscribe.plan') }}" method="POST">
          @csrf

          <!-- Hidden Plan ID -->
          <input type="hidden" id="selectedPlanId" name="plan_id">

          <!-- Name -->
          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <!-- Phone -->
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" required>
          </div>

          <!-- Address -->
          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2" required></textarea>
          </div>

          <!-- Requirement -->
          <div class="mb-3">
            <label class="form-label">Your Requirement</label>
            <textarea name="requirement" class="form-control" rows="3"></textarea>
          </div>

          <button type="submit" class="btn my-btn w-100">Submit</button>
        </form>

      </div>
    </div>
  </div>
</div>





    @endsection 