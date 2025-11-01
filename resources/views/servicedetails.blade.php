@extends('layout.main')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Service Image -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-lg border-0 rounded-4">
                <img src="{{ asset('storage/' . $service->image) }} " 
                     class="card-img-top rounded-top-4" 
                     style="height:500px"
                     alt="{{ $service->title }}">
            </div>
        </div>

        <!-- Service Details -->
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 p-4">
                <h1 class="mb-3">{{ $service->title }}</h1>
                <p class="text-muted fs-5">{{ $service->description }}</p>
                
                <h4 class="mt-4 text-success">₹{{ number_format($service->price, 2) }}</h4>

                <div class="d-flex mt-4">
                    <a href="{{ url('booking/services1/' . $service->id) }}" 
                       class="btn my-btn btn-lg me-3 rounded-3">
                       Book Now
                    </a>
                    <a href="{{ route('home') }}" 
                       class="btn btn-outline-secondary btn-lg rounded-3">
                       Back to Services
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Rating Form Section -->
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-3">Rate This Service</h3>

        @if(session('rating_success'))
            <div class="alert alert-success" id="rating-alert">
                {{ session('rating_success') }}
            </div>
        @endif

        <form action="{{ route('service.rating', $service->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating</label>
                <select name="rating" id="rating" class="form-select" required>
                    <option value="">Select rating</option>
                    <option value="1">⭐ 1</option>
                    <option value="2">⭐⭐ 2</option>
                    <option value="3">⭐⭐⭐ 3</option>
                    <option value="4">⭐⭐⭐⭐ 4</option>
                    <option value="5">⭐⭐⭐⭐⭐ 5</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="comment" class="form-label">Comment</label>
                <textarea name="comment" id="comment" rows="3" class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Submit Rating</button>
        </form>
    </div>
</div>

<!-- Previous Ratings Section -->
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-3">Previous Ratings</h3>

        @forelse($service->ratings as $rating)
            <div class="card mb-3 shadow-sm border-0 rounded-4 p-3">
                <div class="d-flex justify-content-between">
                    <h5>{{ $rating->name }}</h5>
                    <span>
                        @for($i=0; $i < $rating->rating; $i++)
                            ⭐
                        @endfor
                    </span>
                </div>
                @if($rating->comment)
                    <p class="mt-2">{{ $rating->comment }}</p>
                @endif
                <small class="text-muted">{{ $rating->created_at->format('d M Y') }}</small>
            </div>
        @empty
            <p>No ratings yet. Be the first to rate!</p>
        @endforelse
    </div>
</div>

<!-- Optional: Auto hide alert after 3 seconds -->
<script>
    setTimeout(function(){
        let alert = document.getElementById('rating-alert');
        if(alert) alert.style.display = 'none';
    }, 3000);
</script>


    <!-- Extra Section: Features -->
    <div class="row mt-5">
    <div class="col-12">
        <h2 class="mb-4">Why Choose This Service?</h2>
    </div>

    @if($service->point1)
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-4 p-3">
            <h5>✔️ {{ $service->point1 }}</h5>
        </div>
    </div>
    @endif

    @if($service->point2)
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-4 p-3">
            <h5>✔️ {{ $service->point2 }}</h5>
        </div>
    </div>
    @endif

    @if($service->point3)
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-4 p-3">
            <h5>✔️ {{ $service->point3 }}</h5>
        </div>
    </div>
    @endif

    @if($service->point4)
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm border-0 rounded-4 p-3">
            <h5>✔️ {{ $service->point4 }}</h5>
        </div>
    </div>
    @endif
</div>

</div>
@endsection
