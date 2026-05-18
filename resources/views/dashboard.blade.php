@extends('layout.app')
  
    @section('content')
        @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
            <!-- Bread crumb and right sidebar toggle -->
            <!-- Container fluid -->
                
            <div class="container-fluid py-3" id="dashboard">
                <?php //dd($allItems);
                     $total_user = 0;
                     $aprovel_orders = 0;
                     $rejected_orders =0;
                     $pending_orders = 0;
                     $total_jobs = 0;
                     $priceListItems = 0;
                     $invoicesCount =0;
                     $scrapCount = 0;
                     $customers = 0;
                     $allUsers = 0;

                    foreach ($allItems as $items) {
                        $total_jobs++;
                        if (isset($items['aprovel_status']) && $items['aprovel_status'] === "Approve") {
                            $aprovel_orders++;
                        }
                        if(isset($items['aprovel_status']) && $items['aprovel_status'] === "Reject"){
                            $rejected_orders++;
                        }
                        if (empty($items['aprovel_status'])) {
                            $pending_orders++;
                        }
                        
                        if (empty($items['itemsData'])) {
                            continue;
                        }
                    
                        // scrap count
                        $decodedItems = $items['itemsData'];
                    
                        if (!is_array($decodedItems)) {
                            continue;
                        }
                    
                        foreach ($decodedItems as $item) {
                            if (
                                isset($item['tag_status']) &&
                                strtolower($item['tag_status']) === 'scrap'
                            ) {
                                $scrapCount++;
                            }
                        }
                    }
                    
                    // allItemsPriceLIst records
                    
                    foreach($allItemsPriceLIst as $itemList){
                        $priceListItems++;
                    }
                    
                    // invoices records 
                    foreach($allItems as $inv){
                        if($inv['invoice'] != null){
                            $invoicesCount++;
                        }
                    }
                    
                    // users records
                    
                    foreach($users as $user){
                        if($user['role'] == 'user'){
                            $allUsers++;
                        }
                        
                        if($user['role'] == 'customer'){
                            $customers++;
                        }
                    }
                    
                    $erpagEmailsCount =0;
                   foreach ($erpag_emails as $emailsCount) {

                        $emails = $emailsCount['email_ids'] ?? '';
                    
                        if (!empty($emails)) {
                    
                            if (is_array($emails)) {
                                $erpagEmailsCount += count($emails);
                    
                            } elseif (is_string($emails)) {
                                $decodedEmails = json_decode($emails, true);
                    
                                if (is_array($decodedEmails)) {
                                    $erpagEmailsCount += count($decodedEmails);
                                }
                            }
                        }
                    }
                    
                    $salesOrderRunTime;
                    $salesReportRunTime;
                    foreach ($setTimeShedule as $sheduleTime){
                        if($sheduleTime['type'] == 'sales_order'){
                            $salesOrderRunTime = $sheduleTime['minuts'] . ' ' .
                                       $sheduleTime['hours'] . ' ' .
                                       $sheduleTime['day'] . ' ' .
                                       $sheduleTime['month'] . ' ' .
                                       $sheduleTime['weekday'];
                        }
                        
                        elseif($sheduleTime['type'] == 'sales_report'){
                            $salesReportRunTime = $sheduleTime['minuts'] . ' ' .
                                       $sheduleTime['hours'] . ' ' .
                                       $sheduleTime['day'] . ' ' .
                                       $sheduleTime['month'] . ' ' .
                                       $sheduleTime['weekday'];
                        }
                    }
                    
                    // invoiced Target
                    $targetVal;
                    foreach($invoicedTarget as $invoiced){
                        $targetVal = $invoiced['target_value'];
                    }
                ?>
                <!-- Header -->
                <div class="row mb-4">
                    <div class="col-12">
                        <small class="text-muted">Quick summary of records</small>
                    </div>
                </div>
            
                <!-- Stats Cards -->
                <div class="row g-3">
            
                    <!-- Total Jobs -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-briefcase"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $total_jobs ?? 0 }}</h5>
                                    <small class="text-muted">Total Jobs</small>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Approved Jobs -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $aprovel_orders }}</h5>
                                    <small class="text-muted">Approved Jobs</small>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Pending Jobs -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-clock"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $pending_orders }}</h5>
                                    <small class="text-muted">Pending Jobs</small>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Scrap Items -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-trash"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $scrapCount }}</h5>
                                    <small class="text-muted">Scrap Items</small>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Out for Repair -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-tools"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $priceListItems ?? 0 }}</h5>
                                    <small class="text-muted">Price List's item</small>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Invoices -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-file-invoice"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $invoicesCount ?? 0 }}</h5>
                                    <small class="text-muted">Invoices</small>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Customers -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $customers ?? 0 }}</h5>
                                    <small class="text-muted">Customers</small>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Speedy Customers -->
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;">
                                    <i class="fa fa-bolt"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $allUsers ?? 0 }}</h5>
                                    <small class="text-muted">Users</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if(Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')
                        <!-- Erpag Report's Email Addresses -->
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="mdi mdi-email-newsletter"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">{{ $erpagEmailsCount ?? 00 }}</h5>
                                        <small class="text-muted">Report's Email Addresses</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="mdi mdi-clock-outline"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">{{ $salesOrderRunTime ?? 00 }}</h5>
                                        <small class="text-muted">Erpag's Sales Order Script Shedule </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="mdi mdi-clock-outline"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">{{ $salesReportRunTime ?? 00 }}</h5>
                                        <small class="text-muted">Erpag's Sales Report Script Shedule </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    
                                    <!-- Icon -->
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="mdi mdi-cash-check"></i>
                                    </div>
                        
                                    <!-- Content -->
                                    <div class="w-100">
                                        <label class="fw-bold text-muted mb-1 d-block">
                                            Erpag's Sales Invoiced Target
                                        </label>
                                    
                                        <div class="position-relative">
                                    
                                            <!-- Input -->
                                            <input type="number"
                                                   class="form-control form-control-sm fw-bold pe-5"
                                                   id="invoicedTarget"
                                                   placeholder="Enter target"
                                                   value="{{ $targetVal ?? '' }}"
                                                   {{ !empty($targetVal) ? 'readonly' : '' }}>
                                    
                                            <!-- Pencil Icon -->
                                            <span id="editTargetBtn"
                                                  style="position:absolute; right:10px; top:50%; transform:translateY(-50%);
                                                         cursor:pointer; color:#0d6efd; {{ !empty($targetVal) ? '' : 'display:none;' }}">
                                                <i class="fa fa-pencil"></i>
                                            </span>
                                    
                                        </div>
                                    
                                        <!-- Save Button -->
                                        <button class="btn btn-sm btn-primary mt-2 w-100"
                                                id="saveTargetBtn"
                                                {{ !empty($targetVal) ? 'style=display:none;' : '' }}>
                                            Save Target
                                        </button>
                                    </div>
                        
                                </div>
                            </div>
                        </div>
                        
                        
                    @endif
            
                </div>
            </div>
            <div id="loadModel"></div>
        @elseif(Auth::check() && Auth::user()->role == 'user')
            <!-- Container fluid -->
            <div class="container-fluid py-4" id="Dashboard">
                
                <!-- Welcome Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                    <div>
                        <!--<h4 class="fw-bold mb-1">Welcome, {{ Auth::user()->email }}</h4>-->
                        <p class="text-muted mb-0 small">Here is your dashboard overview</p>
                    </div>
                </div>
                @if(Auth::user()->email != 'phill.warren@utssalesandrepair.co.uk')
                    <div class="row g-4">
                
                        <!-- Total Uploaded Lists -->
                        <?php
                            $totalUploadeList = 0;
                            $totalpendingitemsCount;
                            $totalApproveitemsCount;
                            
                            $totalApproveJobs = 0;
                            $totalpendingJobs = 0;
                            $totalrejectedJobs = 0;
                        
                        ?>
                        @foreach ($allItems as $items)
                            <?php 
                                if($items['client_email'] == "phill.warren@utssalesandrepair.co.uk"){
                                    $totalUploadeList++;
                                }
                                if($items['client_email'] == "phill.warren@utssalesandrepair.co.uk" && $items['aprovel_status'] == "Approve"){
                                    $totalApproveJobs++;
                                    $totalApproveitemsCount = count($items['itemsData']);
                                    $totalApproveitemsCount = $totalApproveitemsCount*$totalApproveJobs;
                                    
                                }
                                if($items['client_email'] == "phill.warren@utssalesandrepair.co.uk" && $items['aprovel_status'] == null){
                                    $totalpendingJobs++;
                                    $totalpendingitemsCount = count($items['itemsData']);
                                    $totalpendingitemsCount = $totalpendingitemsCount * $totalpendingJobs;
                                }
                                
                                if($items['client_email'] == "phill.warren@utssalesandrepair.co.uk" && $items['aprovel_status'] == 'Reject'){
                                    $totalrejectedJobs++;
                                }
                            ?>
                        @endforeach
                        
                        <!-- Total Uploaded Lists -->
                        <div class="col-12 col-md-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="fa fa-upload"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="fw-bold mb-0">{{ $totalUploadeList }}</h3>
                                        <small class="text-muted">Total Uploaded Lists</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                
                        <!-- Pending Items -->
                        <div class="col-12 col-md-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="fa fa-list"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="fw-bold mb-0">{{ $totalpendingitemsCount }}</h3>
                                        <small class="text-muted">Pending Items</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                
                        <!-- Approved Items -->
                        <div class="col-12 col-md-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="fa fa-upload"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="fw-bold mb-0">{{ $totalApproveitemsCount }}</h3>
                                        <small class="text-muted">Approved Items</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="row g-4 mt-1">
    
                        <!-- Total Approved Jobs -->
                        <div class="col-12 col-md-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="fa fa-check-circle"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="fw-bold mb-0">{{ $totalApproveJobs }}</h3>
                                        <small class="text-muted">Approved Jobs</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                
                        <div class="col-12 col-md-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    
                                    <div class="bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="fa fa-hourglass-half"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="fw-bold mb-0">{{ $totalpendingJobs }}</h3>
                                        <small class="text-muted">Pending Jobs</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                
                        <div class="col-12 col-md-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center">
                                    
                                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width:48px;height:48px;">
                                        <i class="fa fa-times-circle"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="fw-bold mb-0">{{ $totalrejectedJobs }}</h3>
                                        <small class="text-muted">Rejected Jobs</small>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                    <!-- Empty container to load modal content -->
                    <div id="loadModel"></div>
                @endif
                
            </div>
        @else
            <script>
                window.location.href = "{{ url('/login') }}";
            </script>
        @endif
    @endsection