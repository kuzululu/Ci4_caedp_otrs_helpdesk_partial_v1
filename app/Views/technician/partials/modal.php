<div class="modal fade" id="modalFileUpload" data-bs-backdrop="static" data-bs-keyboard="false">
	
<div class="modal-dialog modal-dialog-scrollable">
 
<div class="modal-content">
	
 <div class="modal-header">
 	<h4 class="text-uppercase fst-italic fw-bolder">File Upload</h4>
	<button type="button" class="btn-close closed" data-bs-dismiss="modal" aria-label="Close"></button>
 </div>

 <div class="modal-body">
 	
 <div class="col-md-12 mb-3">
 	<form class="row needs-validation" method="POST" novalidate="" action="technician/uploadFile" enctype="multipart/form-data">
 	<input type="hidden" name="fileUploadId" id="fileUploadId">

 	<div class="col-md-12 mb-3">
 	 <label class="fst-italic fw-bolder">Upload File</label>
 	 <div class="input-group">
 	 	<span class="input-group-text"><i class="fa-regular fa-file"></i></span>
 	 	<input type="file" class="form-control" name="file_upload" accept="image/*">
 	 </div>	
 	</div>

 	<div class="col-md-12">
 		<input type="submit" class="btn btn-outline-primary btn-sm" name="btnUploadFile" value="Upload">
 	</div>

 </form>
 </div>
 
 </div>

</div>

</div>

</div>


<div class="modal fade" id="modalAddName" data-bs-backdrop="static" data-bs-keyboard="false">
 <div class="modal-dialog modal-dialog-scrollable">
  <div class="modal-content">
  	
  <div class="modal-header">
  	<h4 class="text-uppercase text-primary fst-italic fw-bolder">Add Names</h4>
	<button type="button" class="btn-close closed" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>

  <div class="modal-body">
  	<form class="row needs-validation" method="POST" novalidate="">
  	 <div class="col-md-10 col-lg-10 mb-3 pe-md-0 pe-lg-0">
  	  <label>Name</label>
  	  <div class="input-group">
  	  	<span class="input-group-text"><i class="fa fa-user"></i></span>
  	  	<input type="text" name="insert_name" class="form-control" required="">
  	  </div>	
  	 </div>	
  	 <div class="col-md-2 col-lg-2 mb-3 pt-md-4 pt-lg-4 pt-0 text-end text-lg-start text-md-start">
  	 	<input type="submit" name="btnAddName" class="btn btn-outline-primary btn-sm" value="Add">
  	 </div>
  	</form>
  </div>

  </div>	
 </div>	
</div>


<div class="modal fade" id="modalUpdateName" data-bs-backdrop="static" data-bs-keyboard="false">
 <div class="modal-dialog modal-dialog-scrollable">
  <div class="modal-content">
  	
  <div class="modal-header">
  	<h4 class="text-uppercase text-success fst-italic fw-bolder">Update Names</h4>
	<button type="button" class="btn-close closed" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>

  <div class="modal-body">
  	<form class="row needs-validation" method="POST" novalidate="">
  	<input type="hidden" name="updateName_id" id="updateName_id">
  	 <div class="col-md-10 col-lg-10 mb-3 pe-md-0 pe-lg-0">
  	  <label>Name</label>
  	  <div class="input-group">
  	  	<span class="input-group-text"><i class="fa fa-user"></i></span>
  	  	<input type="text" name="update_name" id="update_name" class="form-control" required="">
  	  </div>	
  	 </div>	
  	 <div class="col-md-2 col-lg-2 mb-3 pt-md-4 pt-lg-4 pt-0 text-end text-lg-start text-md-start">
  	 	<input type="submit" name="btnUpdateName" class="btn btn-outline-success btn-sm" value="Update">
  	 </div>
  	</form>
  </div>

  </div>	
 </div>	
</div>

<div class="modal fade" id="modalDeleteName" data-bs-backdrop="static" data-bs-keyboard="false">
 <div class="modal-dialog modal-dialog-scrollable">
  <div class="modal-content">
  	
  <div class="modal-header">
  	<h4 class="text-uppercase text-danger fst-italic fw-bolder">Delete Names</h4>
	<button type="button" class="btn-close closed" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>

  <div class="modal-body">

    <div class="row">
     <div class="col-md-12 col-lg-12">
      <h3 class="fst-italic fw-bolder">Are you sure you want to delete this name <span class="text-danger" id="name"></span>?</h3>	
     </div>	
    </div>

  	<form class="row needs-validation" method="POST" novalidate="">
  	<input type="hidden" name="deleteName_id" id="deleteName_id">
  	 <div class="col-md-2 col-lg-2 mb-3 pt-md-4 pt-lg-4 pt-0 text-end text-lg-start text-md-start">
  	 	<input type="submit" name="btnDelete" class="btn btn-outline-danger btn-sm" value="Delete">
  	 </div>
  	</form>
  </div>

  </div>	
 </div>	
</div>

<script type="text/javascript">
	$(document).ready(function(){
	let modalClose = $(".closed");
	modalClose.on("click", function(){
		window.location.href = window.location.href;
	});	
});

</script>