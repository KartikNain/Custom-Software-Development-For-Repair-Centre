@extends('layout.app')

@section('content')
@if(Auth::check() && Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')

<?php //dd($emailAddresses); ?>

<div class="container-fluid" id="erpagSalesReportEmails">
    <div class="card shadow-sm rounded-3">
        <div class="card-body">

            <div class="row g-4 align-items-center">

                <!-- LEFT : Upload Email List -->
                <div class="col-12 col-md-6 border-md-end mb-4 mb-md-0">

                    <form id="emailUploadForm" enctype="multipart/form-data">
                        @csrf

                        <h6 class="fw-semibold mb-3">
                            <i class="fas fa-file-import me-2 text-primary"></i>
                            Upload Email List
                        </h6>

                        <input type="file" name="emailList" accept=".xlsx,.xls" class="form-control mb-3" required>

                        <div class="d-grid d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary px-4 w-100 w-md-auto">
                                Upload
                            </button>
                        </div>
                    </form>

                </div>

                <!-- RIGHT : Add Email Button -->
                <div class="col-md-6 text-center">

                    <h6 class="fw-semibold mb-2">
                        <i class="fas fa-envelope-open-text me-2 text-success"></i>
                        Add Email Manually
                    </h6>

                    <button type="button" class="btn btn-success btn-lg px-4 mb-2 w-100 w-md-auto" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fas fa-plus me-1"></i>
                        Add Email
                    </button>

                    <div class="text-muted small">
                        Add a single email address manually
                    </div>

                </div>

            </div>
            <br><br><hr><br>
            
            <div class="table-responsive">
                <h5 class="text-center"> Emails for receiving the sales report</h5><hr>
                <table id="emailList" class="emailsDataTable table table-bordered table-striped align-middle text-center text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">
                                <input type="checkbox" id="salesReportCheckbox">&nbsp &nbsp
                                <button type="button" id="erpagSalesReportEmails_deleteChecked" class="btn btn-danger btn-sm mb-1">
                                    Delete checked
                                </button>
                            </th>
                            <th class="text-center">S.No.</th>
                            <th class="text-center">Email Addresses</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                   <tbody id="emailsTbody">
                        @php $Sn = 1; @endphp
                    
                        @foreach ($emailAddresses as $addresses)
                            @php
                                // If email_ids is stored as JSON in DB
                                $emails = is_array($addresses->email_ids)
                                            ? $addresses->email_ids
                                            : json_decode($addresses->email_ids, true);
                            @endphp
                    
                            @foreach ($emails as $email)
                                <tr data-id="{{ $addresses->id }}">
                                    <td class="text-center">
                                        <input type="checkbox" class="row-checkbox" value="{{ $email }}">
                                    </td>
                                    <td>{{ $Sn++ }}</td>
                                    <td class="email_addresses text-break" style="max-width: 280px;" data-original="{{ $email }}">
                                        {{ $email }}
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column flex-md-row justify-content-center gap-2">
                                            <button class="email-edit-btn btn btn-success btn-sm w-100 w-md-auto" type="button">
                                                Edit
                                            </button>
                                            <button class="email-delete-btn btn btn-danger btn-sm w-100 w-md-auto" type="button">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    
    <!-- Model pop-up for add single-single email -->

    <div class="modal fade" id="exampleModal" tabindex="-1"
         aria-labelledby="exampleModalLabel" aria-hidden="true">
    
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
    
                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        Add Email Addresses
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
    
                <!-- Body -->
                <div class="modal-body">
                    <form id="addEmailsForm">
                        @csrf
                        <div id="emailFields">
                            <!-- First Email Field -->
                            <div class="input-group mb-2 email-row flex-nowrap">
                                <input type="email" name="emails[]" class="form-control" placeholder="Enter email address" required>
                                <button type="button" class="btn btn-success add-email">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <!-- Submit Button -->
                    <button type="submit" form="addEmailsForm" class="btn btn-primary">
                        Save changes
                    </button>
                </div>
    
            </div>
        </div>
    </div>
    
</div>
<style>
    /*@media (max-width: 768px) {*/
    
    /*    #erpagEmailsPage h6 {*/
    /*        text-align: center;*/
    /*    }*/
    
    /*    #erpagEmailsPage .btn-lg {*/
    /*        font-size: 15px;*/
    /*        padding: 10px;*/
    /*    }*/
    
    /*    #emailList th,*/
    /*    #emailList td {*/
    /*        font-size: 13px;*/
    /*        padding: 6px;*/
    /*    }*/
    
    /*    #erpagEmailsPage .border-md-end {*/
    /*        border-right: none !important;*/
    /*    }*/
    /*}*/
</style>




@else
<script>
    window.location.href = "{{ url('/login') }}";
</script>
@endif
@endsection
