<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="customersList" enctype="multipart/form-data" class="d-flex flex-column align-items-start">
            @csrf
            <label class="mb-2" style="font-size: 0.9rem;">
                <i class="fas fa-file-import me-1"></i> Upload customers Item List
            </label>
        
            <input type="file" name="itemList" id="itemList" accept=".xlsx,.xls" class="form-control mb-2" required>
        
            <div class="d-flex justify-content-end w-100">
                <button type="submit" id="UploadList" class="btn btn-primary me-2">Upload List</button>
            </div>
        </form>
      </div>
      
    </div>
  </div>
</div>