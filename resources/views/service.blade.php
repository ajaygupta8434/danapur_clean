@extends('layout.main')
@section('content')

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Our Services</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-primary  btn-sm">Back to Home</a>
    </div>

    <!-- Services Grid -->
    <div class="row">
        @foreach($services as $service)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    
                    <!-- Image -->
                    @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" 
                             class="card-img-top rounded-top-4" 
                             alt="{{ $service->title }}" 
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="{{ asset('assets/img/default.jpg') }}" 
                             class="card-img-top rounded-top-4" 
                             alt="default image" 
                             style="height: 200px; object-fit: cover;">
                    @endif

                    <!-- Card Body -->
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $service->title }}</h5>
                        <p class="card-text text-muted">
                            {{ Str::limit($service->description, 100) }}
                        </p>
                        <p class="fw-bold text-primary mb-2">₹ {{ $service->price }}</p>
                        <a href="{{ url('services/' . $service->id) }}" 
                           class="btn my-btn w-100">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
