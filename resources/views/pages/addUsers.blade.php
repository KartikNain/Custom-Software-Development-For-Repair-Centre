@extends('layout.app')
@section('content')
@if(Auth::check() && Auth::user()->role == 'admin')


<div class="container-fluid" id="addUser">
    <div class="d-flex justify-content-center">
        <section class="card shadow-sm rounded-3 border p-3 mb-4 bg-light w-100">

            <form method="POST" id="addUserForm" class="d-flex flex-column">

                @csrf

                <h5 class="mb-3 text-center">Create New User/Customer</h5>

                <!-- Name -->
                <label class="mb-1 fw-semibold">Name</label>
                <input type="text" name="name" class="form-control mb-2" placeholder="Enter name" required>

                <!-- Email -->
                <label class="mb-1 fw-semibold">Email</label>
                <input type="email" name="email" class="form-control mb-2" placeholder="Enter email" required>
                
                <!-- User Role -->
                <div class="mb-3">
                    <label class="mb-1 fw-semibold"> User Role </label>
                    <select name="userRole" id="userRole" class="form-select" required>
                        <option value="" disabled selected>Select role</option>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                        <option value="customer">Customer</option>
                    </select>
                
                    <small class="text-muted d-block mt-1">
                        Select the access level for this user
                    </small>
                </div>

                <!-- Password -->
                <div class="mb-3 passwords">
                    <label class="mb-1 fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Enter password" required>
                    
                    <!-- Confirm Password -->
                    <label class="mb-1 fw-semibold">Confirm Password</label>
                    <input type="password" name="ConfirmPassword" class="form-control mb-2" placeholder="Enter ConfirmPassword" required>
                </div>

                <!-- Address -->
                <label class="mb-1 fw-semibold">Address</label>
                <textarea name="address" rows="2" class="form-control mb-3" placeholder="Enter address" required></textarea>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary w-100 w-md-auto">Save User</button>
                </div>
            </form>

        </section>
    </div>
</div>


@else
<script>
    window.location.href = "{{ url('/login') }}";
</script>
@endif

@endsection