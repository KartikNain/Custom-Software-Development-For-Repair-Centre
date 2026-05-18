@extends('layout.app')
@section('content')
@if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
<div class="container-fluid" id="customeritemlist">
    <div class="card shadow-sm rounded-3">
        <!-- Card Body -->
        <div class="card-body">
            <div class="card-body">
                <h5 class="text-center">Job Status</h5><br>
                <section id="uploadSection" class="border rounded-3 p-3 mb-3 bg-light w-100">
                    <?php
                    $clientNames = [];
                    foreach ($allItems as $itemsGroup) {
                        $client_name = $itemsGroup->client_name ?? '';
                        if (!empty($client_name) && !in_array($client_name, $clientNames)) {
                            $clientNames[] = $client_name;
                        }
                    }
                    ?>

                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-6">
                            <input type="text" id="customerSearch" class="form-control"
                            placeholder="Search customer...">
                        </div>
                        
                        <div class="col-12 col-md-6">
                            <select id="clientNameFilter" class="form-select mb-3 ms-2">
                                <option value="">All Customers</option>
                                <?php foreach ($clientNames as $name): ?>
                                    <option value="<?php echo $name; ?>">
                                        <?php echo $name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row text-center py-2 gy-2 align-items-center border-bottom d-none d-md-flex">
                        <div class="col fw-bold">Customer</div>
                        <div class="col fw-bold">Status</div>
                        <div class="col fw-bold">Journal Nu.</div>
                        <div class="col fw-bold">Date</div>
                    </div>

                    @php
                    $journalCounts = [];
                    foreach ($items as $item) {
                        $jn = $item['journal_number'];
                        if (!isset($journalCounts[$jn])) {
                            $journalCounts[$jn] = 0;
                        }
                        $journalCounts[$jn]++;
                    }
                @endphp
                
                @foreach ($items as $itemsGroup)
                
                        
                    @php
                         $journal_number = $itemsGroup['journal_number'];

                        // Step 2: If count >= 2 → discount = 10 else 0
                        $discountPrice = ($journalCounts[$journal_number] >= 2) ? 10 : 0;
                    
                    
                    $Approvel = $itemsGroup->aprovel_status ?? '';
                    $client_name = $itemsGroup->client_name ?? '';
                    $client_address = $itemsGroup->address ?? '';
                    $itemsData = $itemsGroup->itemsData ?? [];
                    $Sn = 1;
                    $totalPrice = 0;
                    $totaldispaly = '';
                    $customerEmail = $itemsGroup->client_email ?? '';
                    $aprovelStatus = $itemsGroup->aprovel_status ?? '';
                    $customerNote = $itemsGroup->note ?? '';
                    $updated = $itemsGroup->updated_at ?? '';
                    $journal_numbers = $itemsGroup->journal_number ?? '';
                    $item_id = $itemsGroup->id ?? '';
                    $invoice_status = $itemsGroup->invoice_status ?? '';
                    @endphp

                    <div class="customerRecord">
                        <div id="customerTableFilterName">
                            <div class="row text-center py-2 gy-2 align-items-center">
                                <div class="col-12 col-md">
                                    <h6 role="button" class="client_name">{{ $client_name ?? 'Unknown Client' }}</h6>
                                    <span class="toggle-icon" style="cursor:pointer;">&#9660;</span>
                                </div>

                                <div class="col-12 col-md">
                                    @if($Approvel == 'Approve')
                                    <span class="text-success fw-bold">Approved</span>
                                    @elseif($Approvel == 'Reject')
                                    <span class="text-danger fw-bold">Rejected</span>
                                    @else
                                    <span class="text-warning fw-bold">Pending</span>
                                    @endif
                                </div>

                                <div class="col-12 col-md">
                                    <span class="fw-bold">{{ $journal_numbers }}</span>
                                </div>

                                <div class="col-12 col-md">
                                    <span class="fw-bold">{{ \Carbon\Carbon::parse($updated)->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive">
                            <table class="listDataTable table table-bordered table-striped align-middle text-center text-nowrap clientItems">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col-12 col-md">Item No.</th>
                                        <th scope="col-12 col-md">Description</th>
                                        <th scope="col-12 col-md">Item Code</th>
                                        <th scope="col-12 col-md">Price</th>
                                        <th scope="col-12 col-md">Repair/Scrap</th>
                                        <th scope="col-12 col-md">Discount Price</th>
                                        <th scope="col-12 col-md">Quantity</th>
                                    </tr>
                                </thead>
    
                                <tbody>
                                    @if($itemsGroup->aprovel_status != 'Reject')
                                        @php $totaldispaly = 'yes'; @endphp
        
                                        @foreach($itemsData as $data)
                            
                                        
                                        @php
                                        // Normal price match
                                        $displayPrice = '';
                                        foreach ($ItemList_price as $Price) {
                                            if (($data['code'] ?? '') == $Price->code) {
                                                $displayPrice = $Price->price;
                                                break;  
                                            }
                                        }
    
                                    
                                    @endphp
    
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="selectItem d-none"> &nbsp;&nbsp; {{ $Sn++ }}
                                        </td>
    
                                        <td><span class="d-none">{{ $itemsGroup->id }}</span> {{ $data['description'] ?? '' }}</td>
    
                                        <td>{{ $data['code'] ?? '' }}</td>
    
                                        <td>{{ number_format((float) ($item->price ?? 0), 2) }}</td>
    
                                        <td>
                                            <?php if (str_starts_with($client_name, 'Speedy')) { ?>
                                                <select class="ItemtagStatus {{ ($data['tag_status'] ?? '') == 'Repair' || !$data['tag_status'] ? 'text-success' : 'text-danger' }}"
                                                    data-id="{{ $itemsGroup->id }}"
                                                    data-code="{{ $data['code'] ?? '' }}">
                                                    <option value="Repair" {{ ($data['tag_status'] ?? '') === 'Repair' ? 'selected' : '' }}>Repair</option>
                                                    <option value="Scrap" {{ ($data['tag_status'] ?? '') === 'Scrap' ? 'selected' : '' }}>Scrap</option>
                                                </select>
                                            <?php } else {
                                                echo "Repair"; ?>
                                            <?php } ?>
                                        </td>
    
                                        <td>{{ number_format($discountPrice, 2)}}</td>
                                        <td>{{ $data['quantity'] ?? '1' }}</td>
                                    </tr>
    
                                    @php
                                    if (($data['tag_status'] ?? '') == 'Repair') {
                                    $totalPrice += (float) ($data['price'] ?? 0);
                                    }
                                    @endphp
                                    @endforeach
                                    @else
                                    @php $totaldispaly = ''; @endphp
                                    @endif
    
                                    @if($totaldispaly == 'yes')
                                    <tr class="no-sort-row">
                                        <td></td>
                                        <td><strong>Total Item</strong></td>
                                        <td><strong>{{ $Sn - 1 }}</strong></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    @endif
                                </tbody>
    
                                <tfoot>
                                    <tr>
                                        <td colspan="7">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold text-secondary">Customer Note</label>
                                                <textarea class="form-control bg-success bg-opacity-10" rows="3" readonly>{{ $customerNote ?? 'No note provided.' }}</textarea>
                                            </div>
                                        </td>
                                    </tr>
    
                                    @if($aprovelStatus == 'Reject')
                                    <tr>
                                        <td colspan="7" class="text-center text-danger fw-bold">
                                            {{ $aprovelStatus }}
                                        </td>
                                    </tr>
                                    @endif
    
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="d-flex flex-column flex-md-row 
                                                        justify-content-center align-items-stretch 
                                                        gap-2">
                                        
                                                @if($aprovelStatus == '')
                                                    <button class="btn btn-primary sendMailBtn w-100 w-md-auto"
                                                        value="{{ $customerEmail ?? '' }}"
                                                        data-name="{{ $client_name ?? '' }}">
                                                        Send Mail
                                                    </button>
                                        
                                                @elseif($aprovelStatus == 'Approve')
                                        
                                                    <button class="btn btn-primary sendShop w-100 w-md-auto">
                                                        Send To Shop
                                                    </button>
                                        
                                                    <button class="btn btn-success downloadInvoice w-100 w-md-auto"
                                                        data-client="{{ $client_name ?? '' }}">
                                                        Delivery Note
                                                    </button>
                                        
                                                    @if($invoice_status !== "generated")
                                                        <button class="btn btn-secondary genrateInvoice w-100 w-md-auto"
                                                            data-client="{{ $client_name ?? '' }}"
                                                            data-id="{{ $item_id ?? '' }}">
                                                            Move To Invoice (Xero)
                                                        </button>
                                                    @endif
                                        
                                                    <button class="btn btn-primary genrateAbc w-100 w-md-auto"
                                                        data-client="{{ $client_name ?? '' }}"
                                                        data-id="{{ $item_id ?? '' }}">
                                                        ABC Generate
                                                    </button>
                                        
                                                @endif
                                        
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            
                            <div class="alert alert-primary p-4 d-none dileveryNote" style="background-color: #f8f9fa; border-color: #b8daff;">
                                
                                <?php 
                                    $client = strtolower(trim($client_name));
                                    $client = preg_replace('/\s+/', ' ', $client);
                                    
                                    $depotAddress = '';
                                    
                                    foreach($depots as $details){
                                        $depotname = strtolower(trim($details['depot_name']));
                                        $depotname = preg_replace('/\s+/', ' ', $depotname);
                                    
                                        if (substr($client, -strlen($depotname)) === $depotname) {
                                            $depotAddress = $details['address'];
                                        }
                                    }
    
                                ?>
                                
                                <div class="container-fluid my-4 px-3" style="font-family: Arial; font-size: 14px;">
    
                                    <!-- Header Section -->
                                    <div class="row mb-4 align-items-start">
                                
                                        <!-- Left: Customer Info -->
                                        <div class="col-12 col-md-4 mb-3 mb-lg-0">
                                            <h2 class="fw-bold">DELIVERY NOTE</h2>
                                            <h6>{{ $client_name ?? 'Unknown Client' }}</h6>
                                            <p class="mb-0" style="line-height: 1.4;">
                                                @php
                                                    $addressToUse = !empty($depotAddress) ? $depotAddress : $client_address;
                                                    echo nl2br(str_replace(',', ',<br>', $addressToUse));
                                                @endphp
                                            </p>
                                        </div>
                                
                                        <!-- Center: Invoice Info -->
                                        <div class="col-12 col-md-4 mb-3 mb-lg-0">
                                            <p class="mb-0">
                                                <strong>Invoice Date</strong><br>
                                                {{ $invoice_date ?? '14 Nov 2025' }}<br><br>
                                
                                                <strong>Invoice Number</strong><br>
                                                {{ $invoice_number ?? 'INV-23245' }}<br><br>
                                
                                                <strong>Reference</strong><br>
                                                {{ $reference ?? 'PSAS4836275' }}<br><br>
                                
                                                <strong>VAT Number</strong><br>
                                                {{ $vat_number ?? '134073441' }}
                                            </p>
                                        </div>
                                
                                        <!-- Right: Company Info -->
                                        <div class="col-12 col-md-4 mb-3 mb-lg-0 text-lg-end">
                                            <img src="{{ asset('public/images/UTS Banner New Heights LOGO.png') }}" 
                                                 alt="logo" class="img-fluid mb-2" style="max-width: 180px;">
                                            <p class="mb-0">
                                                UTS Sales & Repairs Ltd<br>
                                                Unit 1A<br>
                                                Canterbury Industrial Park<br>
                                                Island Road<br>
                                                Hersden<br>
                                                Kent<br>
                                                CT3 4HQ<br>
                                                UNITED KINGDOM
                                            </p>
                                        </div>
                                
                                    </div>
                                
                                    <!-- Filtered Items Table -->
                                    <div class="filtered-items mt-4">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col-12 col-md" class="text-center">S.Nu.</th>
                                                        <th scope="col-12 col-md">Description</th>
                                                        <th scope="col-12 col-md" class="text-center">Quantity</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $snFiltered = 1;
                                                        $scrapSn = 1;
                                                    @endphp
                                                    
                                                    {{-- Repair Section --}}
                                                    @foreach($itemsData as $data)
                                                        @php $status = $data['tag_status'] ?? null; @endphp
                                                        @if($status === 'Repair')
                                                            <tr>
                                                                <td class="text-center">{{ $snFiltered++ }}</td>
                                                                <td>{{ $data['description'] ?? '-' }}</td>
                                                                <td class="text-center">{{ $data['quantity'] ?? '0' }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                    
                                                    {{-- Scrap Section Separator --}}
                                                    @if(collect($itemsData)->contains('tag_status', 'Scrap'))
                                                        <tr><td colspan="3"><hr></td>
                                                        </tr>
                                                        <tr>
                                                            <td td colspan="3"> <strong>SCRAP ITEMS BEYOND REPAIR </strong></td>
                                                        </tr>
                                                        
                                                    @endif
                                                    
                                                    {{-- Scrap Section --}}
                                                    @foreach($itemsData as $data)
                                                        @php $status = $data['tag_status'] ?? null; @endphp
                                                        @if($status === 'Scrap')
                                                            <tr>
                                                                <td class="text-center">{{ $scrapSn++ }}</td>
                                                                <td>{{ $data['description'] ?? '-' }}</td>
                                                                <td class="text-center">{{ $data['quantity'] ?? '0' }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
        
        
                                                </tbody>
                                            </table>
                                        </div>
                                        <br><br>
                                        <div class="row text-center g-3">
                                            <div class="col-12 col-md-4 mb-3 mb-lg-0">
                                                <strong>Signed</strong>................................
                                            </div>
                                            <div class="col-12 col-md-4 mb-3 mb-lg-0">
                                                <strong>Print</strong>................................
                                            </div>
                                            <div class="col-12 col-md-4 mb-3 mb-lg-0">
                                               <strong> Date</strong>................................
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="abcNote d-none container-fluid p-3 bg-white"
                             style="max-width: 794px; margin: auto; font-family: Arial, sans-serif; font-size: 12px;">
                        
                            <!-- TITLE -->
                            <h2 class="text-center mb-3 fw-semibold">
                                PACKING LIST
                            </h2>
                        
                            <!-- TOP INFO -->
                            <div class="table-responsive">
                                <table class="table table-bordered text-center mb-3">
                                    <thead class="table-light">
                                        <tr>
                                            <th>PO NO.</th>
                                            <th>ORDER NO.</th>
                                            <th>DELIVERY BY</th>
                                            <th>DELIVERY DATE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $po_no ?? '-' }}</td>
                                            <td>{{ $order_no ?? '-' }}</td>
                                            <td>{{ $delivery_by ?? '-' }}</td>
                                            <td>{{ $delivery_date ?? '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        
                            <!-- ADDRESS -->
                            <div class="table-responsive">
                                <table class="table table-bordered mb-3">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th width="50%">INVOICE ADDRESS</th>
                                            <th width="50%">SHIP TO</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                {{ $client_name }}<br>
                                                {!! nl2br(e($client_address ?? '')) !!}
                                            </td>
                                            <td>
                                                {{ $client_name }}<br>
                                                {!! nl2br(e($client_address ?? '')) !!}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        
                            <!-- ITEMS -->
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle text-center">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">Item</th>
                                            <th class="text-start">Description</th>
                                            <th style="width:60px;">A</th>
                                            <th style="width:60px;">B</th>
                                            <th style="width:60px;">C</th>
                                        </tr>
                                    </thead>
                            
                                    <tbody>
                                        @php $sn = 1; @endphp
                            
                                        {{-- Repair Items --}}
                                        @foreach($itemsData as $data)
                                            @if(($data['tag_status'] ?? '') === 'Repair')
                                                <tr class="border border-primary">
                                                    <td>{{ $sn++ }}</td>
                                                    <td class="text-start">
                                                        {{ $data['description'] ?? '-' }}<br>
                                                        <small class="text-muted">Qty: {{ $data['quantity'] ?? '0' }}</small>
                                                    </td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            @endif
                                        @endforeach
                            
                                        {{-- Scrap Header --}}
                                        @if(collect($itemsData)->contains('tag_status', 'Scrap'))
                                            <tr class="table-light fw-semibold">
                                                <td colspan="5" class="text-start">
                                                    SCRAP ITEMS BEYOND REPAIR
                                                </td>
                                            </tr>
                                        @endif
                            
                                        {{-- Scrap Items --}}
                                        @foreach($itemsData as $data)
                                            @if(($data['tag_status'] ?? '') === 'Scrap')
                                                <tr>
                                                    <td>{{ $sn++ }}</td>
                                                    <td class="text-start">
                                                        {{ $data['description'] ?? '-' }}<br>
                                                        <small class="text-muted">Qty: {{ $data['quantity'] ?? '1' }}</small>
                                                    </td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        
                            <!-- SIGN -->
                            <div class="row mt-4 text-center">
                                <div class="col-4"><strong>Checked A</strong> ____________</div>
                                <div class="col-4"><strong>Checked B</strong> ____________</div>
                                <div class="col-4"><strong>Checked C</strong> ____________</div>
                            </div>
                        </div>



                        
                    </div>
                    <br>
                    @endforeach

                    {{-- PAGINATION LINKS --}}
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