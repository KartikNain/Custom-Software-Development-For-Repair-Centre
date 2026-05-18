@extends('layout.app')
@section('content')
@if(Auth::check() && Auth::user()->role == 'user')

<style>
    /* ============================= */
    /*       DESKTOP (default)       */
    /* ============================= */
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f4f6f9;
        font-size: 15px;
    }
    
    .job-header {
        font-size: 14px;
        font-weight: 600;
    }
    
    .customerRecord .client_name {
        font-size: 14px;
    }
    
    .customerRecord .col-12.col-md span.fw-bold {
        font-size: 14px;
    }
    
    .table {
        font-size: 14px;
    }
    
    .table thead th {
        font-size: 13px;
        font-weight: 600;
    }
    
    .table tbody td {
        font-size: 13px;
    }
    
    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
        font-size: 13px;
    }
    
    .dataTables_wrapper .dataTables_info {
        font-size: 13px;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button a.page-link {
        font-size: 13px;
    }
    
    #customerSearch,
    #clientNameFilter {
        font-size: 14px;
    }
    
    .btn {
        font-size: 14px;
    }
    
    .form-label {
        font-size: 14px;
    }
    
    h5 {
        font-size: 20px;
    }
    
    /* ============================= */
    /*       TABLET  ≤ 992px         */
    /* ============================= */
    @media (max-width: 992px) {
    
        body {
            font-size: 14px;
        }
    
        h5 {
            font-size: 18px;
        }
    
        .job-header {
            font-size: 13px;
        }
    
        .job-header .btn {
            font-size: 12px;
        }
    
        .customerRecord .client_name {
            font-size: 13px;
        }
    
        .customerRecord .col-12.col-md span.fw-bold {
            font-size: 13px;
        }
    
        .customerRecord span.text-warning,
        .customerRecord span.text-success,
        .customerRecord span.text-danger {
            font-size: 13px;
        }
    
        .table {
            font-size: 13px;
        }
    
        .table thead th {
            font-size: 12px;
        }
    
        .table tbody td {
            font-size: 12px;
        }
    
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            font-size: 12px;
        }
    
        .dataTables_wrapper .dataTables_info {
            font-size: 12px;
        }
    
        .dataTables_wrapper .dataTables_paginate .paginate_button a.page-link {
            font-size: 12px;
        }
    
        #customerSearch,
        #clientNameFilter {
            font-size: 13px;
        }
    
        .btn {
            font-size: 13px;
        }
    
        .form-label {
            font-size: 13px;
        }
    }
    
    /* ============================= */
    /*       MOBILE  ≤ 576px         */
    /* ============================= */
    @media (max-width: 576px) {
    
        body {
            font-size: 13px;
        }
    
        h5 {
            font-size: 16px;
        }
    
        .job-header {
            font-size: 12px;
        }
    
        .job-header .btn {
            font-size: 11px;
        }
    
        .customerRecord .client_name {
            font-size: 12px;
        }
    
        .customerRecord .col-12.col-md span.fw-bold {
            font-size: 12px;
        }
    
        .customerRecord span.text-warning,
        .customerRecord span.text-success,
        .customerRecord span.text-danger {
            font-size: 12px;
        }
    
        .table {
            font-size: 12px;
        }
    
        .table thead th {
            font-size: 11px;
        }
    
        .table tbody td {
            font-size: 11px;
        }
    
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            font-size: 11px;
        }
    
        .dataTables_wrapper .dataTables_info {
            font-size: 11px;
        }
    
        .dataTables_wrapper .dataTables_paginate .paginate_button a.page-link {
            font-size: 11px;
            padding: 3px 7px !important;
        }
    
        #customerSearch,
        #clientNameFilter {
            font-size: 13px;
        }
    
        .btn {
            font-size: 12px;
        }
    
        .form-label {
            font-size: 12px;
        }
    }
</style>
<div class="container-fluid" id="speedyUploadeJobs">
    <div class="card shadow-sm rounded-3">
        <!-- Card Body -->
        <div class="card-body">
            <!-- Inline Upload Form (was previously inside modal) -->
            <div class="card-body d-flex justify-content-center align-items-center py-4">
                <section id="uploadSection" class="border rounded-3 p-3 mb-3 bg-light w-100 w-sm-75 w-md-50">
                    <form id="UploadCustomers" action="" method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow-sm">
                        @csrf
                    
                        <!-- Warehouse Dropdown -->
                        <div class="mb-3">
                            <label for="whereHous" class="form-label fw-bold">Select Warehouse</label>
                            <select name="whereHouses" id="whereHous" class="form-select" required>
                                <option value="" selected disabled>Choose warehouse</option>
                                @foreach($depotName as $names)
                                    <option value="{{ $names }}">{{ $names }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Purchase Order Number</label>
                            <input type="text" id="purchaseOrderNumber" name="purchase_order_number" class="form-control" placeholder="Enter Purchase Order Number" required>
                        </div>
                    
                        <!-- File Upload -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Upload Customers List</label>
                            <input type="file" name="Customers_list" class="form-control" required>
                        </div>
                    
                        <!-- Submit Button -->
                        <button class="btn btn-primary w-100 py-2">
                            <i class="bi bi-upload"></i> Upload & Read
                        </button>
                    
                        <!-- Message Area -->
                        <div id="message" class="mt-3"></div>
                    </form>
                    
                    <div id="uploadMessage" class="mt-2"></div>
                </section>
            </div><br><hr>
            <div class="card-body justify-content-center align-items-center vh-50">
                <h5 class="text-center">Job Status</h5><br>
                <section class="border rounded-3 p-3 mb-3 bg-light w-100">
                
                    <?php
                        $clientNames = [];
                        foreach ($allItems as $itemsGroup) {
                            $client_name = $itemsGroup->client_name ?? '';
                            $client_email = $itemsGroup->client_email ?? '';
                            
                            if($client_email == "phill.warren@utssalesandrepair.co.uk" && $itemsGroup->aprovel_status ==null){
                                if (!empty($client_name) && !in_array($client_name, $clientNames)) {
                                    $clientNames[] = $client_name;
                                }
                            }
                        }
                    ?>

                    <div class="d-flex gap-2">
                        <input type="text" id="customerSearch" class="form-control mb-3"
                            placeholder="Search customer...">

                        <select id="clientNameFilter" class="form-select mb-3 ms-2">
                            <option value="">All Customers</option>
                            <?php foreach ($clientNames as $name): ?>
                                <option value="<?php echo $name; ?>">
                                    <?php echo $name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    @php
                        $clientNames = [];
                        foreach ($allItems as $itemsGroup) {
                            if (!empty($itemsGroup->client_name) && !in_array($itemsGroup->client_name, $clientNames)) {
                                $clientNames[] = $itemsGroup->client_name;
                            }
                        }
                        $journalCounts = [];
                        foreach ($items as $item) {
                            $jn = $item['journal_number'];
                            if (!isset($journalCounts[$jn])) {
                                $journalCounts[$jn] = 0;
                            }
                            $journalCounts[$jn]++;
                        }
                    @endphp
                
                    <!-- Table header -->
                    <div class="row text-center text-md-start py-2 border-bottom align-items-center job-header">
                        <div class="col-12 col-md fw-bold mb-2 mb-md-0">
                            All <input type="checkbox" id="selectAll" class="ms-1">
                            <button id="deleteSelectedJobs" class="btn btn-danger btn-sm"> Delete </button>
                        </div>
                        <div class="col-12 col-md fw-bold mb-2 mb-md-0">Customer</div>
                        <div class="col-12 col-md fw-bold mb-2 mb-md-0">Status</div>
                        <div class="col-12 col-md fw-bold mb-2 mb-md-0">Journal Nu.</div>
                        <div class="col-12 col-md fw-bold mb-2 mb-md-0">Date</div>
                    </div>
                
                    <!-- Display only Phill's items -->
                    @foreach ($items as $itemsGroup)
                        @if($itemsGroup->client_email === "phill.warren@utssalesandrepair.co.uk" && $itemsGroup->aprovel_status ==null)
                
                            @php
                                $client_name   = $itemsGroup->client_name ?? '';
                                $itemsData     = $itemsGroup->itemsData ?? [];
                                $aprovelStatus = $itemsGroup->aprovel_status ?? '';
                                $updated       = $itemsGroup->updated_at ?? '';
                                $journalNumber = $itemsGroup->journal_number ?? '';
                                $Sn            = 1;
                            @endphp
                
                            <div class="customerRecord">
                                <!-- Customer row -->
                                <div id="customerTableFilterName">
                                    <div class="row text-center text-md-start py-2 align-items-center">
                                        <div class="col-12 col-md mb-2 mb-md-0">
                                            <input type="checkbox" class="selectItem rowCheck" value="{{$itemsGroup->id}}">
                                        </div>
                                        <div class="col-12 col-md mb-2 mb-md-0">
                                            <h6 role="button" class="client_name mb-0">{{ $client_name ?? 'Unknown Client' }}</h6>
                                            <span class="toggle-icon ms-2" style="cursor:pointer;">&#9660;</span>
                                        </div>
                
                                        <div class="col-12 col-md mb-2 mb-md-0">
                                            @if($aprovelStatus == 'Approve')
                                                <span class="text-success fw-bold">Approved</span>
                                            @elseif($aprovelStatus == 'Reject')
                                                <span class="text-danger fw-bold">Rejected</span>
                                            @else
                                                <span class="text-warning fw-bold">Pending</span>
                                            @endif
                                        </div>
                
                                        <div class="col-12 col-md mb-2 mb-md-0">
                                            <span class="fw-bold">{{ $journalNumber }}</span>
                                        </div>
                
                                        <div class="col-12 col-md mb-2 mb-md-0">
                                            <span class="fw-bold">{{ \Carbon\Carbon::parse($updated)->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                
                                <hr>
                
                                <!-- Items table -->
                                <div class="table-responsive">
                                    <table class="listDataTable display table table-bordered table-striped align-middle text-center clientItems">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Item No.</th>
                                                <th>Description</th>
                                                <th>Item Code</th>
                                                <th>Price</th>
                                                <th>Repair/Scrap</th>
                                                <th>Discount Price</th>
                                                <th>Quantity</th>
                                            </tr>
                                        </thead>
                
                                        <tbody>
                                            @if($aprovelStatus != 'Reject' && $aprovelStatus != 'Pending')
                                                @foreach($itemsData as $data)
                                                    @php
                                                        $discountPrice = ($journalCounts[$journalNumber] >= 2) ? 10 : 0;
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $Sn++ }}</td>
                                                        <td>{{ $data['description'] ?? '' }}</td>
                                                        <td>{{ $data['code'] ?? '' }}</td>
                                                        <td>{{ number_format((float) ($data['price'] ?? 0), 2) }}</td>
                
                                                        <td>
                                                            @if(str_starts_with($client_name, 'Speedy'))
                                                                <span class="{{ ($data['tag_status'] ?? '') == 'Repair' || !$data['tag_status'] ? 'text-success' : 'text-danger' }}">
                                                                    {{ $data['tag_status'] ?? 'Repair' }}
                                                                </span>
                                                                <small class="text-muted d-block">Don't changeable</small>
                                                            @else
                                                                Repair
                                                            @endif
                                                        </td>
                
                                                        <td>{{ number_format($discountPrice, 2) }}</td>
                                                        <td>{{ $data['quantity'] ?? 1 }}</td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                        @endif
                    @endforeach
                
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $items->links('pagination::bootstrap-5') }}
                    </div>
                
                </section>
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