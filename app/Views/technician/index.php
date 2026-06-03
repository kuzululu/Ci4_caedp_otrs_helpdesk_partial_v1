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
window.location.href = "<?= base_url('user') ?>";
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
window.location.href = "<?= base_url('user') ?>";
},1000);
</script>

<?php endif; ?>

<section>
 <div class="container-fluid">
   <div class="row">
     <div class="col-md-12 col-lg-12 text-end">
       <audio id="notifsound" src="<?= base_url('audio_tech/notif.mp3') ?>"></audio>
       <small class="fw-bolder text-uppercase fst-italic"><a href="incident_records">Incident Report</a> : <span id="incidentCount" class="animate__animated animate__fadeIn animate__infinite infinite text-danger fs-5 fw-bolder"></span></small>
     </div>
   </div>
 </div> 
</section>

<section class="mt-3">
 <div class="container-fluid">
  <div class="row">
    <div class="col-md-12 col-lg-12">
     <h2 class="fw-bolder fst-italic text-uppercase animate__animated animate__fadeIn animate__infinite infinite">Pending Records</h2>
    </div>
  </div>  
 </div> 
</section>

<section class="mt-3">
 <div class="container-fluid">
  <div class="row">
  <div class="col-md-4 d-md-flex">
    <label class="mt-2">Filter:</label>
    <input type="search" id="filterPending" class="form-control resetSearch" placeholder="Filter by Remarks, Unit Status, Services, Status Report, End User"> <button class="resetBtn btn btn-secondary btn-sm" type="button">Reset</button>
  </div> 
</div> 
 </div> 
</section>

<section class="printAll">
 <div class="container-fluid">
   <div class="row">
     <div class="text-end">
        <a class="btn btn-outline-success btn-sm btn-printPendingAll" type="button"><i class="fa fa-print"></i></a>
     </div>
   </div>
 </div> 
</section>

<section class="print">
 <div class="container-fluid">
   <div class="row">
     <div class="text-end">
        <a class="btn btn-outline-success btn-sm btn-printPending" type="button"><i class="fa fa-print"></i></a>
     </div>
   </div>
 </div> 
</section>

<section class="mt-3">
 <div class="container-fluid">
  <div class="row">
  	<div class="col-md-12 col-lg-12 text-end bg-danger">
  	 <a href="<?= base_url('technician/addNewRecord') ?>" class="text-light text-decoration-none">Add New</a>
  	</div>
  </div>	
 </div>	
</section>


<?php $this->endSection(); ?>