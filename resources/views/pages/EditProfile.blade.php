@extends('layout.app')
@section('content')
@if(Auth::check() && Auth::user()->role == 'admin')

<div class="container-fluid" id="profile">
    <div class="container-fluid py-4">
      <div class="card shadow-sm rounded-3">
        <!-- Header -->
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Profile</h5>
        </div>
    
        <!-- Body -->
        <div class="card-body">
          <div class="row g-4">
            <!-- Left Column: Profile Info -->
            <div class="col-lg-3">
            </div>
    
            <div class="col-lg-6">
              <h6 class="mb-3 text-secondary">Current Information</h6>
    
              <!-- Success Message -->
              <div class="success mb-3" id="changeResponse" style="display: none; background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px;"></div>
    
              <!-- Profile Form -->
              <form id="profileForm">
                @csrf
                <!-- Name -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Name</label>
                    <a class="editProfile text-primary text-decoration-none" style="cursor: pointer;"><i class='fas fa-marker'></i> Edit</a>
                  </div>
                  <input type="text" name="username" class="form-control" readonly value="{{ Auth::user()->name }}" required>
                </div>
    
                <!-- Email -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Email</label>
                    <a class="editProfile text-primary text-decoration-none" style="cursor: pointer;"><i class='fas fa-marker'></i>Edit</a>
                  </div>
                  <input type="email" name="email" class="form-control" readonly value="{{ Auth::user()->email }}" required>
                </div>
    
                <!-- Password -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Password</label>
                    <a class="editProfile text-primary text-decoration-none" style="cursor: pointer;"><i class='fas fa-marker'></i>Edit</a>
                  </div>
                  <input type="password" name="password" class="form-control" placeholder="Enter new password (leave blank to keep current)" readonly>
                </div>
    
                <!-- Save Button -->
                <button class="btn btn-success d-none" type="submit" id="saveChange">Save Change</button>
              </form>
    
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
@elseif(Auth::check() && Auth::user()->role == 'user')

<div class="container-fluid" id="profile">
    <div class="container-fluid py-4">
      <div class="card shadow-sm rounded-3">
        <!-- Header -->
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Profile</h5>
        </div>
    
        <!-- Body -->
        <div class="card-body">
          <div class="row g-4">
            <!-- Left Column: Profile Info -->
            <div class="col-lg-3">
            </div>
    
            <div class="col-lg-6">
              <h6 class="mb-3 text-secondary">Current Information</h6>
    
              <!-- Success Message -->
              <div class="success mb-3" id="changeResponse" style="display: none; background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px;"></div>
    
              <!-- Profile Form -->
              <form id="profileForm">
                @csrf
                <!-- Name -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Name</label>
                    <a class="editProfile text-primary text-decoration-none" style="cursor: pointer;"><i class='fas fa-marker'></i> Edit</a>
                  </div>
                  <input type="text" name="username" class="form-control" readonly value="{{ Auth::user()->name }}" required>
                </div>
    
                <!-- Email -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Email</label>
                    <a class="editProfile text-primary text-decoration-none" style="cursor: pointer;"><i class='fas fa-marker'></i>Edit</a>
                  </div>
                  <input type="email" name="email" class="form-control" readonly value="{{ Auth::user()->email }}" required>
                </div>
    
                <!-- Password -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0">Password</label>
                    <a class="editProfile text-primary text-decoration-none" style="cursor: pointer;"><i class='fas fa-marker'></i>Edit</a>
                  </div>
                  <input type="password" name="password" class="form-control" placeholder="Enter new password (leave blank to keep current)" readonly>
                </div>
    
                <!-- Save Button -->
                <button class="btn btn-success d-none" type="submit" id="saveChange">Save Change</button>
              </form>
    
            </div>
          </div>
        </div>
      </div>
    </div>
</div>

@else
<script>
    window.location.href = "{{ url('/login') }}";
</script>
@endif

@endsection