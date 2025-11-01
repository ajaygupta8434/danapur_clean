@extends('admin.layout.main')
@section('content')

 @include('admin.layout.sidebar')
 <!-- Main Content -->
     <div class="main-content">
  <div id="dashboard" class="content-section active dashboard-section">
  <div class="dashboard-header">
    <h1>Dashboard</h1>
    <p>Welcome to the SafaiWala Dashboard. Here you can track your activities and manage everything easily.</p>
  </div>

  <div class="dashboard-cards">
    <div class="card">
      <h3>Total Orders</h3>
     <p>{{ $totalBookings }}</p>

    </div>
    <div class="card">
      <h3>Completed Jobs</h3>
           <p>{{ $completedJobs }}</p>
    </div>
    <div class="card">
      <h3>Pending Requests</h3>
         <p>{{ $pendingJobs }}</p>
    </div>
  </div>
</div>


<div id="services" class="content-section services-section">
  <a href="{{route('addService')}}" class="btn btn-success mb-3">Add Service</a>
  <h1>Our Services</h1>

 <div class="services-cards">
  @foreach($services as $service)
    <div class="service-card">
      <i class="bi bi-house-door-fill service-icon"></i>
      <h3>{{ $service->title }}</h3>
      <p>{{ $service->description }}</p>
      <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" style="width:100%; height:auto; border-radius:10px;">
      
      <ul>
        <li>{{ $service->point1 }}</li>
        <li>{{ $service->point2 }}</li>
        <li>{{ $service->point3 }}</li>
        <li>{{ $service->point4 }}</li>
      </ul>
      
      <strong>Price: ₹{{ $service->price }}</strong>
    </div>
  @endforeach
</div>
  </div>

 <div id="orders" class="content-section orders-section">
  <h1>Orders</h1>
  <p>Manage all your orders here. You can track status, view details, and update orders.</p>

  <div class="orders-table-wrapper">
    <table class="orders-table">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Service</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($bookings as $booking)
        <tr>
          <td>#{{ $booking->id }}</td>
          <td>{{ $booking->name ?? 'N/A' }}</td>
          <td>{{ $booking->service->title ?? 'N/A' }}</td>
          <td class="status {{ strtolower($booking->status) }}">
            {{ ucfirst($booking->status) }}
          </td>
          <td>{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
          <td>
            {{-- Optional: View/Edit button --}}
            <a href="#" class="btn-view">View</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>


<div id="customers" class="content-section customers-section">
  <h1>Customers</h1>
  <p>List of all registered customers. You can view their details and contact information.</p>

  <div class="customers-cards">
    @foreach($users as $user)
    <div class="customer-card">
      <img class="img-fluid img-thumbnail"
           src="{{ $user->image ? asset('storage/' . $user->image) : 'https://via.placeholder.com/80' }}"
           alt="{{ $user->username }}"
           width="80"
           height="80">
      <h3>{{ $user->username }}</h3>
      <p>{{ $user->email }}</p>
      <button class="btn-contact">Contact</button>
    </div>
    @endforeach
  </div>
</div>


<div id="subcription" class="content-section customers-section">
  <h1>Subcription</h1>
   <p>List of all registered customers and their subscription plans.</p>

   
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Plan</th>
        <th>Price</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <!-- Example Row -->
      <tr>
        <td>John Doe</td>
        <td>john@example.com</td>
        <td>6 Months</td>
        <td>₹1799</td>
        <td>01 Aug 2025</td>
        <td>01 Feb 2026</td>
        <td><span class="badge bg-success">Active</span></td>
        <td>
          <button class="btn btn-sm btn-primary">View</button>
          <button class="btn btn-sm btn-warning">Edit</button>
        </td>
      </tr>
    </tbody>
  </table>

  
</div>



<div id="payments" class="content-section payments-section">
  <h1>Payments</h1>
  <p>View all payment transactions and their status.</p>

  <div class="payments-table-wrapper">
    <table class="payments-table">
      <thead>
        <tr>
          <th>Payment ID</th>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>#P1023</td>
          <td>#1023</td>
          <td>Ajay Gupta</td>
          <td>$150</td>
          <td class="status completed">Completed</td>
          <td>18 Aug 2025</td>
          <td><button class="btn-view">View</button></td>
        </tr>
        <tr>
          <td>#P1024</td>
          <td>#1024</td>
          <td>Priya Sharma</td>
          <td>$200</td>
          <td class="status pending">Pending</td>
          <td>19 Aug 2025</td>
          <td><button class="btn-view">View</button></td>
        </tr>
        <tr>
          <td>#P1025</td>
          <td>#1025</td>
          <td>Rohit Kumar</td>
          <td>$180</td>
          <td class="status failed">Failed</td>
          <td>19 Aug 2025</td>
          <td><button class="btn-view">View</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

  
@php
    $admin = Auth::guard('admin')->user();
@endphp

<div id="profile" class="content-section profile-section">
  <h1>Profile</h1>
  <p>Your profile information below.</p>

  <!-- Basic Info -->
  <div class="d-flex align-items-center mb-4">
    <div>
      <h3>Name: {{ $admin->name }}</h3>
      <p>Email: {{ $admin->email }}</p>
      <p>Phone: {{ $admin->phone }}</p>
    </div>
  </div>

  <div class="mb-4">
    <h4>Account Information</h4>
    <ul>
      <li>Role: <strong>{{ $admin->role }}</strong></li>
      <li>Status: <span class="{{ $admin->status ? 'text-success' : 'text-danger' }}">
        {{ $admin->status ? 'Active' : 'Inactive' }}</span>
      </li>
      <li>Member since: {{ $admin->created_at->format('Y-m-d') }}</li>
      <li>Last Login: {{ $admin->last_login ?? 'N/A' }}</li>
    </ul>
  </div>

  <!-- Actions -->
  <div class="d-flex">
    <a href="#" class="btn btn-primary me-2">Edit Profile</a>
    <a href="#" class="btn btn-warning me-2">Change Password</a>
   <form method="POST" action="{{ route('adminlogout') }}">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>

  </div>
</div>
</div>



  

@endsection
  

   



     


  

    


