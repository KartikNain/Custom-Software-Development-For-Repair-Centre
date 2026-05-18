@extends('layout.app')

@section('content')
@if(Auth::check() && (Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))

<div class="container-fluid" id="erpagItemSummary">
    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            
            <!-- Header -->
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="mdi mdi-package-variant me-2"></i>
                    Item Summary
                </h5>
    
                <button class="btn btn-sm btn-primary">
                    <!--<i class="mdi mdi-download"></i> Export-->
                </button>
            </div>
    
            <div class="card-body">
    
                <!-- Filters -->
                <div class="row mb-4">
    
                    <!--<div class="col-md-3">-->
                    <!--    <label class="form-label">From Date</label>-->
                    <!--    <input type="date" class="form-control">-->
                    <!--</div>-->
    
                    <!--<div class="col-md-3">-->
                    <!--    <label class="form-label">To Date</label>-->
                    <!--    <input type="date" class="form-control">-->
                    <!--</div>-->
    
                    <div class="col-md-6">
                        <label class="form-label">SKU</label>
                        <input type="text" class="form-control" placeholder="Search SKU">
                    </div>
    
                    <div class="col-md-6">
                        <label class="form-label">Customer</label>
                        <input type="text" class="form-control" placeholder="Search Customer">
                    </div>
    
                </div>
    
                <!-- Action buttons -->
                <div class="mb-3">
                    <button class="btn btn-primary">
                        <i class="mdi mdi-filter"></i> Apply Filters
                    </button>
    
                    <button class="btn btn-light">
                        <i class="mdi mdi-refresh"></i> Reset
                    </button>
                </div>
    
                <!-- Summary Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
    
                        <thead class="table-light">
                            <tr>
                                <th width="120">SKU</th>
                                <th>Item</th>
                                <th width="120">Total Qty</th>
                            </tr>
                        </thead>
    
                        <tbody>
    
                            <tr>
                                <td>SWT28H</td>
                                <td>UTS STAIRWELL SCAFFOLD TOWER 2.8M PLATFORM HEIGHT</td>
                                <td>15</td>
                            </tr>
    
                            <tr>
                                <td>DW2RSF</td>
                                <td>1450 X 1M SPAN FRAME</td>
                                <td>9</td>
                            </tr>
    
                            <tr>
                                <td>DW2RLF</td>
                                <td>1450 X 1M LADDER FRAME</td>
                                <td>7</td>
                            </tr>
    
                        </tbody>
    
                    </table>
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
