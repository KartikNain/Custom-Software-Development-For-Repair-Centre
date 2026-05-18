@extends('layout.app')
@section('content')
@if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
<div class="container-fluid" id="addDepot">
    <div class="card shadow-sm rounded-3">
        <!-- Card Body -->
        <div class="card-body">
            <!-- Inline Upload Form (was previously inside modal) -->
            <div class="d-flex justify-content-center">
                <section id="uploadSection" class="border rounded-3 p-3 mb-3 bg-light w-100 w-md-75 w-lg-50">
                    <form id="depotList" enctype="multipart/form-data" class="d-flex flex-column align-items-start">
                        @csrf
                        <label class="mb-2" style="font-size: 0.9rem;">
                            <i class="fas fa-file-import me-1"></i> Upload Depot Item List
                        </label>

                        <input type="file" name="depotList" id="depotList" accept=".xlsx,.xls" class="form-control mb-2" required>

                        <div class="d-grid d-md-flex justify-content-md-end w-100">
                            <button type="submit" id="UploadList" class="btn btn-primary w-100 w-md-auto">Upload DepotList</button>
                        </div>
                    </form>
                    <div id="message" class="mt-2"></div>
                </section>
            </div><br>
            
            <div class="table-responsive">

                <table id="depotListTable" class="listDataTable table table-bordered table-striped align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>S.No.</th>
                            <th>Depot Name</th>
                            <th>Address</th>
                            <th>Post Code</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="depotsTbody">
                        <?php //dd($depotItems); ?>
                        @php $Sn = 1; @endphp
                        
                        @foreach ($depotItems as $item)
                            <tr data-id="{{ $item->id }}">
                                <td>{{ $Sn++ }}</td> 
                                <td class="depot_name">{{ $item['depot_name'] }}</td>
                                <td class="address text-break" style="max-width:250px;">{{ $item['address'] }}</td>
                                <td class="postCode">{{ $item['post_code'] }}</td>
                                <td>
                                <div class="d-flex flex-column flex-md-row justify-content-center gap-2">
                                    <button class="depot-edit-btn btn btn-success btn-sm w-100 w-md-auto" type="button">
                                        Edit
                                    </button>
                                    <button class="depot-delete-btn btn btn-danger btn-sm w-100 w-md-auto" type="button">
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
</div>

@else
<script>
    window.location.href = "{{ url('/login') }}";
</script>
@endif
@endsection