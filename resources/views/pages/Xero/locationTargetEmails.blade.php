@extends('layout.app')

@section('content')
@if(Auth::check() && Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')

<div class="container-fluid" id="locationTargetEmails">
<!--<div class="container-fluid" id="locationTargetEmailsContainer" data-loaded="true">-->
    <div class="card shadow-sm rounded-3">

        <div class="card-body">

            <div class="row g-4 align-items-center">

                <!-- LEFT : Upload Email List -->
                <div class="col-12 col-md-6 border-md-end mb-4 mb-md-0">

                    <form id="locationTarget_emailUploadForm" enctype="multipart/form-data">
                        @csrf

                        <h6 class="fw-semibold mb-3">
                            <i class="fas fa-file-import me-2 text-primary"></i>
                            Upload Location Target Email List
                        </h6>

                        <input type="file"
                               name="emailList"
                               accept=".xlsx,.xls"
                               class="form-control mb-3"
                               required>

                        <div class="d-grid d-md-flex justify-content-md-end">
                            <button type="submit"
                                    class="btn btn-primary px-4 w-100 w-md-auto">
                                Upload
                            </button>
                        </div>

                    </form>

                </div>

                <!-- RIGHT : Add Email Button -->
                <div class="col-md-6 text-center">

                    <h6 class="fw-semibold mb-2">
                        <i class="fas fa-envelope-open-text me-2 text-success"></i>
                        Add Location Target Email
                    </h6>

                    <button type="button"
                            class="btn btn-success btn-lg px-4 mb-2 w-100 w-md-auto"
                            data-bs-toggle="modal"
                            data-bs-target="#locationTargetEmailModal">

                        <i class="fas fa-plus me-1"></i>
                        Add Email
                    </button>

                    <div class="text-muted small">
                        Add a single email address manually
                    </div>

                </div>

            </div>

            <br><br><hr><br>

            <!-- TABLE -->
            <div class="table-responsive">

                <h5 class="text-center">
                    Emails for receiving Location Target Reports
                </h5>

                <hr>

                <table id="locationTargetEmailsTable"
                       class="locationTargetEmailsDataTable table table-bordered table-striped align-middle text-center text-nowrap">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center">
                                <input type="checkbox" id="locationTargetCheckbox">&nbsp &nbsp
                                <button type="button" id="erpagLocationTargetEmails_deleteChecked" class="btn btn-danger btn-sm mb-1">
                                    Delete checked
                                </button>
                            </th>
                            <th class="text-center">S.No.</th>
                            <th class="text-center">Email Addresses</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody id="locationTargetEmailsTbody">

                        <?php 
                            $Sn = 1;
                    
                            foreach($emailAddresses as $emails){
                    
                                $emailList = json_decode($emails->email_ids, true);
                    
                                if(is_array($emailList)){
                    
                                    foreach($emailList as $email){
                        ?>
                    
                            <tr data-id="<?= $emails->id; ?>">
                                
                                <td class="text-center">
                                    <input type="checkbox" class="row-checkbox" value="{{ $email }}">
                                </td>
                    
                                <td><?= $Sn++; ?></td>
                    
                                <td class="locationTarget_email_address text-break"
                                    style="max-width: 280px;"
                                    data-original="<?= $email; ?>">
                    
                                    <?= $email; ?>
                    
                                </td>
                    
                                <td>
                    
                                    <div class="d-flex flex-column flex-md-row justify-content-center gap-2">
                    
                                        <button class="locationTargetEmail-edit-btn btn btn-success btn-sm w-100 w-md-auto"
                                                type="button">
                                            Edit
                                        </button>
                    
                                        <button class="locationTargetEmail-delete-btn btn btn-danger btn-sm w-100 w-md-auto"
                                                type="button">
                                            Delete
                                        </button>
                    
                                    </div>
                    
                                </td>
                    
                            </tr>
                    
                        <?php 
                                    }
                                }
                            }
                        ?>
                    
                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- MODAL -->

    <div class="modal fade"
         id="locationTargetEmailModal"
         tabindex="-1"
         aria-labelledby="locationTargetEmailModalLabel"
         aria-hidden="">

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content">

                <!-- HEADER -->
                <div class="modal-header">
                    <h5 class="modal-title" id="locationTargetEmailModalLabel">
                        Add Location Target Email Addresses
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>

                <!-- BODY -->
                <div class="modal-body">

                    <form id="locationTarget_addEmailsForm">

                        @csrf

                        <div id="locationTargetEmailFields">

                            <!-- FIRST FIELD -->
                            <div class="input-group mb-2 locationTarget-email-row flex-nowrap">

                                <input type="email" name="emails[]" class="form-control" placeholder="Enter email address" required>

                                <button type="button" class="btn btn-success locationTarget-add-email">
                                    <i class="fas fa-plus"></i>
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" form="locationTarget_addEmailsForm" class="btn btn-primary">
                        Save Changes
                    </button>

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