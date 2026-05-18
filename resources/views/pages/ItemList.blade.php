@extends('layout.app')
@section('content')
@if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
<div class="container-fluid" id="ListItem">
    <div class="card shadow-sm rounded-3">

        <!-- Card Header -->
        <div class="card-header bg-primary text-white d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <h5 class="mb-0">Item List</h5>
        </div>

        <!-- Select Item Button (Visible only to 'user') -->
        @if(Auth::check() && Auth::user()->role == 'user' && Auth::user()->email != 'phill.warren@utssalesandrepair.co.uk')
        <div class="d-flex justify-content-end my-2">
            <button type="button" id="selectItem" class="btn btn-success">
                Select Item
            </button>
        </div>
        @endif

        @if(Auth::check() && Auth::user()->role == 'user' && Auth::user()->email !== 'phill.warren@utssalesandrepair.co.uk')
        <div class="d-flex justify-content-end my-2">
            <button type="button" id="selectItem" class="btn btn-success w-25">
                Select Item
            </button>
        </div>

        @endif

        <!-- Card Body -->
        <div class="card-body">
            
            <div class="d-flex justify-content-center">
                <section id="uploadSection" class="border rounded-3 p-3 mb-3 bg-light w-100 w-md-75 w-lg-50">
                    <form id="customerListItem" enctype="multipart/form-data" class="d-flex flex-column align-items-start">
                        @csrf
                        <label class="mb-2" style="font-size: 0.9rem;">
                            <i class="fas fa-file-import me-1"></i> Upload Item Price List
                        </label>

                        <input type="file" name="itemList" id="itemList" accept=".xlsx,.xls" class="form-control mb-2" required>

                        <div class="d-flex justify-content-end w-100">
                            <button type="submit" id="UploadList" class="btn btn-primary me-2">Upload List</button>
                        </div>
                    </form>
                    <div id="message" class="mt-2"></div>
                </section>
            </div><br>
            <h5 class="text-center">Price List's Record</h5><br>
            <div class="table-responsive">
                @if(Auth::check() && Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')
                <div class="d-flex flex-column flex-md-row justify-content-center gap-2 my-3">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">AssignToShop
                    </button>&nbsp &nbsp
                    <button type="button" class="btn btn-primary" id="selectAndAdd">Repair Quote
                    </button>&nbsp &nbsp
                    
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AddItemModal">
                        AddItem
                    </button>
                </div>
                @endif 


                <table id="itemsTable" class="table table-bordered table-striped align-middle text-center text-nowrap">

                    <thead class="table-light">
                        <tr>
                            <th scope="col">S.No.</th>
                            <th scope="col">Description</th>
                            <th scope="col">Item Code</th>
                            <th scope="col">Price</th>
                            @if(Auth::check() && Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')
                            <th scope="col">Tag Status</th>
                            @endif
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="ItemsTbody">
                        @php $Sn = 1; @endphp
                        @foreach ($items as $item)
                        <tr data-id="{{ $item->id }}">
                            <td>
                                <input type="checkbox" class="selectCustomerItem d-none" style="pointer-events:auto;">
                                {{ $Sn++; }}
                            </td>
                            <td class="description">{{ $item->description }}</td>
                            <td class="itemCode">{{ $item->code }}</td>
                            <td class="price">{{ $item->price }}</td>

                            @if (Auth::check() && Auth::user()->role === 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')
                            <td>
                                <select class="tagStatus {{ $item->tag_status == 'Repair' || !$item->tag_status ? 'text-success' : 'text-danger' }}"
                                    data-id="{{ $item->id }}">
                                    <option value="Repair" {{ $item->tag_status === 'Repair' ? 'selected' : '' }}>Repair</option>
                                    <option value="Scrap" {{ $item->tag_status === 'Scrap' ? 'selected' : '' }}>Scrap</option>
                                </select>
                            </td>
                            @endif
                            <td>
                                <div class="d-flex flex-column flex-md-row gap-2">
                                    <button class="list-item-edit btn btn-success btn-sm w-100 w-md-auto" type="button">
                                        Edit
                                    </button>
                                    <button class="list-item-delete btn btn-danger btn-sm w-100 w-md-auto" type="button">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
                <br><br>
                <div class="card shadow-sm rounded-3 mt-4 d-none selectedItemsCard">
                    <div class="card-header bg-light fw-bold">Selected Items</div>

                    <div class="card-body">

                        <!-- Name & Email -->
                        
                        <form id="customerListForrm">
                            @csrf
                            <div class="row g-3">
                                
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <select id="uploadEmail" class="form-select" required>
                                        <option value="">Select Email</option>
                                        @foreach($customers as $customer)
                                            <option 
                                                value="{{ $customer->email }}"
                                                data-name="{{ $customer->name }}"
                                                data-address="{{ $customer->address }}"
                                            >
                                                {{ $customer->email }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <label class="form-label fw-bold">Name</label>
                                    <input type="text" id="uploadName" class="form-control" placeholder="Enter Name" required>
                                </div>
                                
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <label class="form-label fw-bold">Journal Nu. <small class="text-danger">fill only digits</small></label>
                                    <input type="number" id="uploadJournal_nu" class="form-control" placeholder="Enter Journal Number" required>
                                </div>
                                
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <label class="form-label fw-bold">PO number<small class="text-danger">*</small></label>
                                    <input type="text" id="puNumber" class="form-control" placeholder="Enter Purchase Order Number" required>
                                </div>
                                
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <label class="form-label fw-bold">Address</label>
                                   <textarea id="uploadAddress" class="form-control" placeholder="Enter Address" required></textarea>

                                </div>
                            </div>

                            <!-- Selected Table -->
                            <table class="table table-bordered text-center text-nowrap" id="selectedItemsTable">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Description</th>
                                        <th>Item Code</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Tag Status</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <div class="d-grid d-md-flex justify-content-md-end">
                                <input type="submit" class="btn btn-primary mt-3 w-100 w-md-auto" id="uploadList" value="Upload List">
                            </div>
                        </form>

                    </div>
                </div>


                <!-- Add Button (Visible only to 'user') -->
                @if(Auth::check() && Auth::user()->role == 'user' && Auth::user()->email != 'phill.warren@utssalesandrepair.co.uk')
                <div class="d-grid d-md-flex justify-content-md-start mt-3">
                    <button type="button" id="addItem" class="btn btn-primary w-100 w-md-auto">
                        Add
                    </button>
                </div>
                <!-- Success Message -->
                <div class="success mb-3" id="addItemResponse" style="display: none; background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px;"></div>
                @endif

            </div>


        </div>


        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <ul>
                            <li><input type="checkbox"> Shop1 </li>
                            <li><input type="checkbox"> Shop2 </li>
                            <li><input type="checkbox"> Shop3 </li>
                        </ul>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end my-2">

        </div>
        
        
        <!-- Model Popup for add List Item -->
        <div class="modal fade" id="AddItemModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="AddItemForm">
                            @csrf
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter item description" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="code" class="form-label">Code</label>
                                <input type="text" class="form-control" id="code" name="code" placeholder="Enter item code" required>
                            </div>
                    
                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" class="form-control" id="price" name="price" placeholder="Enter price" step="0.01" required>
                            </div> 
                            <div class="mb-3">
                                <label for="tag_status" class="form-label">Tag Status</label>
                                <select class="form-select" id="tag_status" name="tag_status" required>
                                    <option value="" disabled selected>Select status</option>
                                    <option value="repair">Repair</option>
                                    <option value="scrap">Scrap</option>
                                </select>
                            </div> 
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                    <!--<div class="modal-footer">-->
                    <!--    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
                    <!--    <button type="button" class="btn btn-primary">Save changes</button>-->
                    <!--</div>-->
                </div>
            </div>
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