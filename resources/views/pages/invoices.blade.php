@extends('layout.app')
@section('content')
@if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
<div class="container-fluid" id="invoices">
    <!-- ========================== -->
    <!--        DATE FILTER         -->
    <!-- ========================== -->
    <form method="GET" class="card p-3 mb-4 shadow-sm">

        <div class="row g-3">

            <!-- From Date -->
            <div class="col-12 col-md-4">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date"
                       value="{{ request('from_date') }}"
                       class="form-control">
            </div>

            <!-- To Date -->
            <div class="col-12 col-md-4">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date"
                       value="{{ request('to_date') }}"
                       class="form-control">
            </div>

            <!-- Filter -->
            <div class="col-6 col-md-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>

            <!-- Reset -->
            <div class="col-6 col-md-2">
                <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                    Reset
                </a>
            </div>

        </div>

    </form>


    <!-- ========================== -->
    <!--      INVOICE LIST CARD     -->
    <!-- ========================== -->
    <div class="card shadow-sm rounded-3">
        
         <!-- ACTION BAR -->
        <div class="card-body border-bottom py-2">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="form-check mb-0">
                    <input class="form-check-input border border-secondary"
                           type="checkbox"
                           id="checkAllInvoices">
                    <label class="form-check-label fw-semibold" for="checkAllInvoices">
                        Select All
                    </label>
                </div>
    
                <button id="deleteSelected" class="btn btn-danger btn-sm">
                    Delete Selected
                </button>
            </div>
        </div>
        
        <div id="downloadedPdf" class="list-group list-group-flush">
            @foreach ($data as $invoice)
                
                @if(!empty($invoice->invoice))
                    @php
                        $path = public_path($invoice->invoice);
                        $file = asset("/public/" . $invoice->invoice);

            
                        $size = file_exists($path) ? round(filesize($path) / 1024, 1) : 0;
                        $dateModified = file_exists($path) 
                        ? \Carbon\Carbon::createFromTimestamp(filemtime($path))->format('d-m-Y H:i') 
                        : '-';
                        $client_name = $invoice->client_name;
                    @endphp
                    

                    <div class="list-group-item py-3">
                        <!--<button class="text-start btn btn-primary checkAllInvoices">check all</button><br><br>-->
                        <div class="row align-items-center g-3">
                            
                            <!-- PDF Icon -->
                            <div class="col-2 col-md-auto">
                                <div class="form-check m-0">
                                    <input type="checkbox"
                                           class="form-check-input invoiceCheck border border-secondary"
                                           name="invoiceCheck[]"
                                           value="{{ $invoice->id }}">
                                </div>
                            </div>

                            
                            <!-- PDF Icon -->
                            <div class="col-2 col-md-auto">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/8/87/PDF_file_icon.svg"
                                     width="36" class="img-fluid">
                            </div>
            
                            <!-- Invoice Title + Modified Date -->
                            <div class="col-8 col-md">
                                <a href="{{ $file }}" target="_blank"
                                   class="fw-bold text-decoration-none">
                                    Invoice
                                </a>
                                <div class="text-muted small">
                                    Modified: {{ $dateModified }}
                                </div>
                            </div>
            
                            <!-- Client Name -->
                            <div class="col-6 col-md-auto text-secondary fw-semibold">
                                {{ $client_name }}
                            </div>
            
                            <!-- File Type -->
                            <div class="col-6 col-md-auto text-muted d-none d-md-block">
                                PDF Document
                            </div>
            
                            <!-- File Size -->
                            <div class="col-6 col-md-auto text-muted">
                                {{ $size }} KB
                            </div>
            
                            <!-- Download Button -->
                            <div class="col-12 col-md-auto">
                                <a href="{{ $file }}" download class="btn btn-primary btn-sm w-100 w-md-auto">
                                    Download
                                </a>
                            </div>
            
                        </div>
                    </div>
                @endif
            @endforeach


        </div>
        
        <!-- PAGINATION -->
        <div class="d-flex justify-content-center justify-content-md-end mt-3">
            {{ $data->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@else
<script>
    window.location.href = "{{ url('/login') }}";
    
    
</script>
@endif
@endsection