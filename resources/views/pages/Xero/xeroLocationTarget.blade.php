@extends('layout.app')

@section('content')
@if(Auth::check() && Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')

<div class="container-fluid" id="xeroLocationTargets" data-loaded="true">
    <div class="card shadow-sm rounded-3">
        <div class="card-body">

            {{-- ── Page Header ── --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
                <div>
                    <h5 class="fw-semibold mb-0">
                        <i class="mdi mdi-bullseye-arrow me-2 text-primary"></i>
                        Location Sales Targets
                    </h5>
                </div>
                <button class="btn btn-primary px-4"
                        data-bs-toggle="modal"
                        data-bs-target="#addLocationModal">
                    <i class="fas fa-plus me-1"></i> Add Location
                </button>
            </div>

            <hr>
            
        
            <div class="row g-3" id="targetCardsRow">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped locationTable" id="locationTable">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Location</th>
                                <th>Target</th>
                                <th>Account Codes</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    
                        <tbody id="locationTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="addLocationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
    
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2 text-primary"></i>
                        Add New Location Target
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
    
                <form id="xerolocationTargetForm">
                    @csrf
                
                    <div class="modal-body">
                
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Location Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="location" class="form-control"
                                   placeholder="e.g. Waltham Abbey" required>
                        </div>
                
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Monthly Target (£) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">£</span>
                                <input type="number" name="target"
                                       class="form-control" required>
                            </div>
                        </div>
                
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Xero Account Codes</label>
                
                            <div id="accountCodeFields">
                                <div class="input-group mb-2 ac-row">
                                    <input type="text" name="account_codes[]"
                                           class="form-control">
                
                                    <button type="button" class="btn btn-success add-ac-btn">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                
                    </div>
                
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Cancel</button>
                
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Save Location
                        </button>
                    </div>
                </form>
        </div>
    </div>
    
</div>



<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title mb-0">Confirm Delete</h6>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <i class="fas fa-exclamation-triangle text-danger fs-1 mb-3 d-block"></i>
                <p class="mb-0">Delete <strong id="deleteLabel"></strong>?</p>
                <p class="text-muted small mb-0">This cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger btn-sm px-4"
                        id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

{{-- Toast --}}
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="saveToast" class="toast align-items-center text-white border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMsg"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

@else
<script>window.location.href = "{{ url('/login') }}";</script>
@endif
@endsection