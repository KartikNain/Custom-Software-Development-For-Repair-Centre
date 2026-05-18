@extends('layout.app')
@section('content')
@if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
<div class="container-fluid" id="ScrapList">
    <div class="card shadow-sm rounded-3">
        <div class="card-header bg-primary text-white d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <h5 class="mb-0">Scrap List</h5>
            <span class="badge bg-light text-dark">Total: {{ count($scrapItems) }} items</span>
        </div>
        <div class="card-body">
            @php 
                // Group items by customer name
                $groupedItems = collect($scrapItems)->groupBy('customer_name');
            @endphp

            @foreach ($groupedItems as $customerName => $items)
            <div class="mb-4 border rounded p-2 bg-light">
                <!-- Customer Header -->
                <div class="p-3 bg-white border rounded mb-2" 
                     style="cursor: pointer;" 
                     onclick="toggleCustomerItems('{{ addslashes(Str::slug($customerName)) }}')">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                        <div>
                            <span class="me-2 fw-bold" id="icon-{{ Str::slug($customerName) }}">▶</span>
                            <strong class="fs-6">{{ $customerName }}</strong>
                            <span class="badge bg-secondary ms-2">{{ $items->count() }} items</span>
                        </div> 
                        <div class="text-muted">
                            <small>Click to expand/collapse</small>
                        </div>
                    </div>
                </div>

                <!-- Customer Items Table -->
                <div class="customer-items-{{ Str::slug($customerName) }}" style="display: none;">
                    <div class="table-responsive">
                        <table class="table scrapTable table-bordered table-hover table-sm align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 8%;">Item No.</th>
                                    <th style="width: 25%;">Description</th>
                                    <th class="text-center" style="width: 15%;">Item Code</th>
                                    <th class="text-center" style="width: 12%;">Price/kilo</th>
                                    <th class="text-center" style="width: 12%;">Quantity</th>
                                    <th class="text-center" style="width: 15%;">Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                
                                $clientName = '';
                                $clientEmail = '';
                                
                                @endphp
                                
                                @foreach ($items as $index => $item)
                                <?php
                                    if($item['quantity']== '0'){
                                        $item['quantity'] = 1;
                                    }
                                    $clientName = $item['customer_name'];
                                    $clientEmail = $item['customer_email'];
                                    
                                    
                                    $displayPrice = '';
                                    foreach ($itemList as $Price) {
                                        if (($item['code'] ?? '') == $Price->code) {
                                            $displayPrice = $Price->price;
                                            break;
                                        }
                                    }
                                ?>
                                <tr data-id="{{ $item['customer_id'] }}" >
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="description">{{ $item['description'] }}</td>
                                    <td class="code" data-original="{{ $item['code'] }}">{{ $item['code'] }}</td>
                                    <td class="price">{{ $displayPrice !== '' ? '£' . number_format($displayPrice, 2) : '-' }}</td>
                                    <td class="quantity">{{ $item['quantity'] ?? '1' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-danger">Scrap</span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column flex-md-row gap-2">
                                            <button class="scrap-item-edit btn btn-success btn-sm w-100 w-md-auto" type="button">
                                                Edit
                                            </button>
                                            <button class="scrap-item-delete btn btn-danger btn-sm w-100 w-md-auto" type="button">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                @endforeach
                                
                            </tbody></br>
                            <tfoot class="table-light">
                            </tfoot>

                        </table>
                        
                        <div class="scrapNote d-none" style="padding: 20px; background: #fff; color: #000;">
                        
                            <!-- Header -->
                            <div style="margin-bottom: 20px;">
                                <h3 style="margin: 0;">Scrap Item List</h3>
                                <small>Generated on: {{ date('d M Y') }}</small>
                            </div>
                        
                            <!-- Customer Info -->
                            <table class="table table-borderless mb-3 small">
                                <tr>
                                    <td style="width: 50%;">
                                        <strong>Customer Name:</strong><br>
                                        <span class="customer-name">{{$clientName}}</span>
                                    </td>
                                    <td style="width: 50%;">
                                        <strong>Email:</strong><br>
                                        <span class="customer-email">{{$clientEmail}}</span>
                                    </td>
                                </tr>
                            </table>
                        
                            <!-- Scrap Items Table -->
                            <table border="1" cellspacing="0" cellpadding="6" width="100%" style="border-collapse: collapse; font-size: 13px;">
                                <thead style="background: #f2f2f2;">
                                    <tr>
                                        <th>#</th>
                                        <th>Description</th>
                                        <th>Item Code</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                        
                                    @foreach ($items as $index => $item)
                                    
                                    @php
                                    
                                        $displayPrice = '';
                                        foreach ($itemList as $Price) {
                                            if (($item['code'] ?? '') == $Price->code) {
                                                $displayPrice = $Price->price;
                                                break;
                                            }
                                        }
                                    
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item['description'] }}</td>
                                        <td>{{ $item['code'] }}</td>
                                        <td>{{ $displayPrice !== '' ? number_format($displayPrice, 2) : '-' }}</td>
                                        <td>{{ $item['quantity'] ?? 1 }}</td>
                                        <td>Scrap</td>
                                    </tr>
                                    @endforeach
                        
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
            @endforeach
                
            <div class="d-grid d-md-flex justify-content-md-end mt-3">
                @if(isset($items))
                    <button class="btn btn-primary scrapDownloadAll w-100 w-md-auto">
                        Download All
                    </button>
                @endif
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