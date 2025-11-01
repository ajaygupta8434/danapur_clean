@extends('admin.layout.main')
@section('content')
 <div class="container">
    <h2>Add New Service</h2>
    <form action="{{route('addService.store')}}" method="POST" enctype="multipart/form-data">
      <!-- Laravel blade ke liye -->
      @csrf 

      <label for="title">Service Title</label>
      <input type="text" id="title" name="title" placeholder="Enter service title" required>

      <label for="price">Price</label>
      <input type="number" id="price" name="price" placeholder="Enter price" required>

      <label for="description">Description</label>
      <textarea id="description" name="description" placeholder="Enter service description" required></textarea>

      <label for="image">Service Image</label>
      <input type="file" id="image" name="image" accept="image/*" required>

      <label for="hero_banner">Hero Banner Image</label>
      <input type="file" id="hero_banner" name="hero_banner" accept="image/*" required>
      <label>Service Includes (4 Points)</label>
      <div class="points">
        <input type="text" name="point1" placeholder="Point 1" required>
        <input type="text" name="point2" placeholder="Point 2" required>
        <input type="text" name="point3" placeholder="Point 3" required>
        <input type="text" name="point4" placeholder="Point 4" required>
      </div>

      <button type="submit" class="my-btn w-100 mt-2">Save Service</button>
    </form>
  </div>     

@endsection