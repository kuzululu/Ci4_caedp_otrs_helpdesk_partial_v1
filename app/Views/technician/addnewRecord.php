<?php 
$this->extend("layout/technician_main.php"); //<-- locates the directories
$this->section("body"); //rendering inside the first extend method
?>

<?php if (session()->getFlashdata("success")): ?>
<script type="text/javascript">
	Swal.fire({
position: 'top-end',
title: '<?= session()->getFlashdata("success"); ?>',
icon: 'info',
allowOutsideClick: false,
showConfirmButton: false,
allowEscapeKey: false,
});
setTimeout(()=>{
window.location.href = "<?= base_url('technician/addNewRecord') ?>"; // ✅ mag-reload para may bagong ticketId
},1000);
</script>

<?php endif; ?>

<?php if (session()->getFlashdata("error")): ?>
<script type="text/javascript">
	Swal.fire({
position: 'top-end',
title: '<?= session()->getFlashdata("error"); ?>',
icon: 'error',
allowOutsideClick: false,
showConfirmButton: false,
allowEscapeKey: false,
});
setTimeout(()=>{
window.location.href = "<?= base_url('technician/addNewRecord') ?>"; // ✅ mag-reload para may bagong ticketId
},1000);
</script>

<?php endif; ?>

<section class="mt-5">
 <div class="container-fluid">
  <div class="row">
    <div class="col-md-12 col-lg-12">
     <h2 class="fw-bolder fst-italic text-uppercase animate__animated animate__fadeIn animate__infinite infinite">Add Records</h2>
    </div>
  </div>  
 </div> 
</section>

<section>

  <div class="container-fluid">
    
  <div class="row">
   <div class="col-md-12 col-lg-12">
     
   <form class="row needs-validation" method="POST" novalidate="" action="<?= base_url('technician/storeNewRecord') ?>">
     
   <div class="col-6 mb-3">
     <label class="fw-bolder">Ticket ID</label>
     <div><?= $ticketId ?></div>
     <input type="hidden" required="" name="insert_ticketId" value="<?= $ticketId ?>">
     <input type="hidden" required="" name="insert_tech" value="<?= $full_name ?>">
     <input type="hidden" required="" name="insert_techUserid" value="<?= $user_id ?>">
   </div>

   <div class="col-6 mb-3 text-end">
      <button type="submit" name="btnInsertRecords" class="mt-3 btn btn-outline-success btn-sm"><i class="fa-solid fa-plus"></i></button>  <a href="<?= base_url('technician') ?>" class="btn btn-outline-danger btn-sm mt-3 text-decoration-none"><i class="fa-solid fa-door-open"></i></a>
   </div>

   <div class="col-md-3 mb-3">
     <label class="fw-bolder">Date Troubleshoot</label>
     <div class="input-group">
       <span class="input-group-text"><i class="fa fa-calendar"></i></span>
       <input type="text" name="insert_datetroubleshoot" class="form-control datePicker" required="">
     </div>
   </div>

   <div class="col-md-3 mb-3">
     <label class="fw-bolder">Service</label>
     <div class="input-group">
       <span class="input-group-text"><i class="fa fa-users"></i></span>
       <select class="form-control" name="insert_service" required="">
        <option value=""></option>
        <option value="Accounting">Accounting</option>
        <option value="Aris">Aris</option>
        <option value="Budget">Budget</option>
        <option value="Cab">Cab</option>
        <option value="Cash">Cash</option>
        <option value="Cts">Cts</option>
        <option value="Coa">Coa</option>
        <option value="Dbls">Dbls</option>
        <option value="Gs">Gs</option>
        <option value="Hrms">Hrms</option>
        <option value="Irs">Irs</option>
        <option value="Legal">Legal</option>
        <option value="Odsa">Odsa</option>
        <option value="Odsla">Odsla</option>
        <option value="Odsear">Odsear</option>
        <option value="Odsiar">Odsiar</option>
        <option value="Osec">Osec</option>
        <option value="Osaa">Osaa</option>
        <option value="Saa">Saa</option>
        <option value="Tss">Tss</option>
       </select>
     </div>
   </div>

   <div class="col-md-3 mb-3">
     <label class="fw-bolder">End User</label>
     <div class="input-group autocomplete">
       <span class="input-group-text"><i class="fa fa-user"></i></span>
         <input type="text" name="insert_endUser" class="form-control myInputs" required="">
     </div>
   </div>

   <div class="col-md-3 mb-3">
     <label class="fw-bolder">Unit Status</label>
     <div class="input-group">
       <span class="input-group-text"><i class="fa-regular fa-note-sticky"></i></span>
       <input type="text" name="insert_unitStatus" class="form-control" required="">
     </div>
   </div>

   <div class="col-md-6 mb-3">
     <label class="fw-bolder">Problem</label>
     <div class="input-group">
      <textarea class="form-control" required="" rows="4" name="insert_problem"></textarea>
      <span class="input-group-text"><i class="fa-regular fa-note-sticky"></i></span>  
     </div>
   </div>

   <div class="col-md-6 mb-3">
     <label class="fw-bolder">Assessments</label>
     <div class="input-group">
      <textarea class="form-control" rows="4" name="insert_asessment"></textarea> 
      <span class="input-group-text"><i class="fa-regular fa-note-sticky"></i></span> 
     </div>
   </div>

   <div class="col-md-6 mb-3">
     <label>Remarks</label>
     <div class="row">
       <div class="col-md-12 mb-3">
         
        <div class="input-group">
         <span class="input-group-text"><i class="fa-brands fa-evernote"></i></span>
         <select class="form-control" name="insert_remarks" id="insert_remarks">
          <option value=""></option>
          <option value="Problem Resolved/Repaired">Problem Resolved/Repaired</option>
          <option value="Hardware Replaced">Hardware Replaced</option>
          <option value="Software Installed/Reconfigured">Software Installed/Reconfigured</option>
          <option value="Replace Parts">Replace Parts</option>
          <option value="Escalated to Supplier">Escalated to Supplier</option>
          <option value="User Error/Training Provided">User Error/Training Provided</option>
          <option value="Could Not Reproduce Issue">Could Not Reproduce Issue</option>
          <option value="Network Troubleshoot">Network Troubleshoot</option>
          <option value="Unserviceable">Unserviceable</option>
          <option value="Others">Others</option>
         </select>
       </div>

       </div>
     </div>

     <div class="row" id="insert_remSpecify">
       <div class="col-md-12 mb-3">
         <label class="fw-bolder">Specify</label>
         <textarea class="form-control" disabled="" rows="4" name="insert_remSpecify"></textarea>
       </div>
     </div>

   </div>

   <div class="col-md-6 mb-3">
     <label>Status Report</label>
     <div class="row">
       <div class="col-md-12 mb-3">
         
        <div class="input-group">
         <span class="input-group-text"><i class="fa-brands fa-evernote"></i></span>
         <select class="form-control" name="insert_statusReport" id="insert_statusReport">
          <option value=""></option>
          <option value="Accomplished">Accomplished</option>
          <option value="Incident Report">Incident Report</option>
          <option value="Resolved">Resolved</option>
         </select>
       </div>

       </div>
     </div>

     <div class="row" id="insert_statsSpecify">
       <div class="col-md-12 mb-3">
         <label class="fw-bolder">Specify</label>
         <textarea class="form-control" disabled="" rows="4" name="insert_statsSpecify"></textarea>
       </div>
     </div>

   </div>

   </form> 

   </div>
  </div>

  </div> 
</section>


<?php $this->endSection(); ?>