@extends('layout.app')
@section('content')
@if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
<?php //dd($CustomersList); ?>
<div class="container-fluid" id="customers_List">
    <div class="card shadow-sm rounded-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Customers List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">

                <table id="UserListTable" class="table table-bordered table-striped align-middle text-center text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="d-none d-md-table-cell">Address</th>
                            <th class="d-none d-sm-table-cell">Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="ItemsTbody">
                        @php $Sn = 1; @endphp
                        @foreach($CustomersList as $user)
                            <tr data-id="{{ $user->id }}">
                                <td>{{ $Sn++ }}</td>
                                <td class="name">{{ $user->name }}</td>
                                <td class="email">{{ $user->email }}</td>
                                <td class="address text-break d-none d-md-table-cell" style="max-width: 250px;">{{ $user->address }}</td>
                                <td class="d-none d-sm-table-cell">{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex flex-column flex-md-row 
                                                justify-content-center gap-2">
                                        <button class="customer-edit-btn btn btn-success btn-sm w-100 w-md-auto" type="button">
                                            Edit
                                        </button>
                                        <button class="customer-delete-btn btn btn-danger btn-sm w-100 w-md-auto" type="button">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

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
