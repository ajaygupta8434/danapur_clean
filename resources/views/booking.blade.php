  @extends('layout.main')
     @section('content')
       

         {{-- Hero Banner include --}}
@include('partial.hero', ['service' => $service])
 
 <section class="py-5" style="background-color: #f4f6f8;">
  <div class="container">
    <div class="row g-4 align-items-start">

      <!-- Left Column: Service Info + Ratings -->
      <div class="col-lg-6">
      <h1 class="hero__title">{{ $service->title ?? 'Default Service' }}</h1>
      
      {{-- Description --}}
      <p class="mb-4">
        {{ $service->description ?? 'Our professional team provides deep cleaning for every corner of your home. We ensure hygienic and sparkling clean results with eco-friendly products.' }}
      </p>

        <!-- Ratings -->
    <!-- Ratings -->
<div class="mb-4">
    <div class="stars" aria-label="{{ round($averageRating, 1) }} out of 5 stars">
        @for ($i = 1; $i <= 5; $i++)
            <span class="star {{ $i <= round($averageRating) ? 'filled' : '' }}">★</span>
        @endfor
    </div>
    <span class="ms-2">{{ number_format($averageRating, 1) }}/5 based on {{ $totalReviews }} reviews</span>
</div>

<!-- Customer Reviews -->
<div class="reviews">
    @foreach ($service->ratings as $rating)
        <div class="mb-3 p-3 bg-white rounded shadow-sm">
            <strong>
    {{ $rating->user->name ?? $rating->name ?? 'Guest' }}
</strong>

            <div class="stars" aria-label="{{ $rating->rating }} out of 5 stars">
                @for ($i = 1; $i <= 5; $i++)
                    <span class="star {{ $i <= $rating->rating ? 'filled' : '' }}">★</span>
                @endfor
            </div>
            <p class="mb-0 mt-2">{{ $rating->review }}</p>
        </div>
    @endforeach
</div>
      </div>


    <!-- Right Column: Booking Form -->
    <div class="col-lg-6">
      <div class="card shadow-lg p-4 w-100">
        <h4 class="mb-3 text-center">Book a Cleaning</h4>
        <form id="bookingForm" method="POST" action="{{ route('booking.store') }}">
          @csrf
          <input type="hidden" name="service_id" value="{{ $service->id }}">

          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="name" id="name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="tel" class="form-control" name="phone" id="phone" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Preferred Date</label>
            <input type="date" class="form-control" name="date" id="date" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea class="form-control" name="address" id="address" rows="3" required></textarea>
          </div>

          <!-- Button to open modal -->
          <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#paymentModal">
            Proceed to Pay
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm & Pay</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <h6>Booking Details</h6>
        <ul class="list-group mb-3">
          <li class="list-group-item"><strong>Name:</strong> <span id="confirmName"></span></li>
          <li class="list-group-item"><strong>Email:</strong> <span id="confirmEmail"></span></li>
          <li class="list-group-item"><strong>Phone:</strong> <span id="confirmPhone"></span></li>
          <li class="list-group-item"><strong>Address:</strong> <span id="confirmAddress"></span></li>
          <li class="list-group-item"><strong>Preferred Date:</strong> <span id="confirmDate"></span></li>
          <li class="list-group-item"><strong>Total Price:</strong> ₹{{ $service->price }}</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <!-- Submit form on confirm -->
        <button type="button" class="btn btn-success" onclick="submitBooking()">Pay Now</button>
      </div>
    </div>
  </div>
</div>

<script>
  // Fill modal with form data
  document.querySelector('[data-bs-target="#paymentModal"]').addEventListener('click', function() {
    document.getElementById('confirmName').textContent = document.getElementById('name').value;
    document.getElementById('confirmEmail').textContent = document.getElementById('email').value;
    document.getElementById('confirmPhone').textContent = document.getElementById('phone').value;
    document.getElementById('confirmAddress').textContent = document.getElementById('address').value;
    document.getElementById('confirmDate').textContent = document.getElementById('date').value;
  });

  function submitBooking() {
    document.getElementById('bookingForm').submit();
  }
</script>

</section>
      @endsection 