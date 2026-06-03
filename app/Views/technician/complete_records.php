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
window.location.href = "<?= base_url('technician/complete_records') ?>";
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
window.location.href = "<?= base_url('technician/complete_records') ?>";
},1000);
</script>

<?php endif; ?>


<?php if (empty($edp_logs)) : ?>
 <div class="alert alert-warning mt-3" role="alert">
    No Records Found
</div>

<?php else: ?>

<section class="mt-3">
 <div class="container-fluid">
  <div class="row">
    <div class="col-md-12 col-lg-12">
     <h2 class="fw-bolder fst-italic text-uppercase animate__animated animate__fadeIn animate__infinite infinite">Completed Records</h2>
    </div>
  </div>  
 </div> 
</section>

<section class="mt-3">
 <div class="container-fluid">
  <div class="row">
  <div class="col-md-4 d-md-flex">
    <label class="mt-2">Filter:</label>
    <input type="search" id="filterComplete" class="form-control resetSearch" placeholder="Filter by Remarks, Unit Status, Services, Status Report, End User"> <button class="resetBtn btn btn-secondary btn-sm" type="button">Reset</button>
  </div> 
</div> 
 </div> 
</section>

<section class="printAll">
 <div class="container-fluid">
   <div class="row">
     <div class="text-end">
        <a class="btn btn-outline-success btn-sm btn-printCompleteAll" type="button"><i class="fa fa-print"></i></a>
     </div>
   </div>
 </div> 
</section>

<section class="print">
 <div class="container-fluid">
   <div class="row">
     <div class="text-end">
        <a class="btn btn-outline-success btn-sm btn-print" type="button"><i class="fa fa-print"></i></a>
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

<section>
 <div class="container-fluid">
 <div class="row">

  <div class="col-md-12 col-lg-12 p-0">
  	
  <div class="table-responsive" id="CompleteRecords">
  	<table class="table table-hover">
  	 <thead>
  	 	<tr class="text-center align-middle">
  	 		<th>No.</th>
        	<th>Ticket ID</th>
  	 		<th>Date Troubleshoot</th>
  	 		<th>Service</th>
  	 		<th>End User</th>
  	 		<th>Unit Status</th>
  	 		<th>Remarks</th>
	      <th>Status Report</th>
	      <th class="hidden">File</th>
  	 		<th class="hidden">Actions</th>
  	 	</tr>
  	 </thead>
  	 <tbody>

<?php $ctr = 1; ?>  <!-- // ← idagdag bago mag foreach -->
<?php foreach($edp_logs as $edp_log): ?>
<tr class="text-center align-middle">
  	<td class="align-top"><?= $ctr ?></td>
  	<td class="align-top"><?= $edp_log["ticketId"] ?></td>
  <?php 
        // ← idagdag ang date format dito sa loob ng foreach
        $date = $edp_log["date_troubleshoot"];
        $newDate = new DateTime($date);
        $formatDate = $newDate->format("M d, Y");
  ?>
    <td class="align-top"><?= $formatDate ?></td>	
  	<td class="align-top"><?= $edp_log["services"] ?></td>	
  	<td class="align-top"><?= $edp_log["end_user" ] ?></td>	
  	<td class="align-top"><?= $edp_log["unit_status"] ?></td>	
  	<td class="align-top"><?= $edp_log["remarks"] ?></td>
    <td class="align-top"><?= nl2br(str_replace(["\\r\\n","\\n",'\\"'],["\n","\n",'"'], $edp_log["status_report"])) ?></td>
    <td class="align-top"><a target="_blank" href="<?= base_url('upload/' . $edp_log['upload_file']) ?>" class="text-success fst-italic fw-bolder"><?= shortenLinkName($edp_log["upload_file"]) ?></a></td>
  	<td>
    <a href="<?= base_url('technician/complete_report') ?>?id=<?= urlencode(base64_encode($edp_log['id'])) ?>&technician=<?= urlencode(base64_encode(session()->get('first_name') . ' ' . session()->get('last_name'))) ?>" class="btn btn-outline-secondary btn-sm"><i class="fa-regular fa-eye"></i></a> <a href="#" class="btn btn-outline-primary btn-sm uploadFile" id="<?= $edp_log['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalFileUpload"><i class="fa-regular fa-file"></i></a>
	</td>
  </tr>
<?php $ctr++; ?>  <!-- // ← increment dito -->
<?php endforeach; ?>

<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</section>

<!-- // ✅ Palitan ng ito — sa dulo ng table, bago magsara ng  -->
<section>
  <hr class="border border-2 border-secondary">
<nav id="pageNav">
    <?= $pager->links('default', 'bootstrap_pagination') ?>
</nav>
</section>

<!-- HIDDEN DIV PRINT ALL RECORDS -->
<section class="d-none">
 <div class="container-fluid">
   <div class="row">
     <div class="col-12 p-0">
       
<div class="table-responsive" id="completPrintAllRecords">
 <table class="table table-hover">
   <thead>
     <tr class="text-center align-middle">
      <th>No.</th>
      <th>Ticket ID</th>
      <th>Date Troubleshoot</th>
      <th>Service</th>
      <th>End User</th>
      <th>Unit Status</th>
      <th>Remarks</th>
      <th>Status Report</th>
     </tr>
   </thead>
   <tbody>

 <?php $ctr = 1; ?>  
<?php foreach($edp_logs_all as $edp_logAll): ?>
  <tr class="text-center align-middle">
    <td class="align-top"><?= $ctr ?></td>
    <td class="align-top"><?= $edp_logAll["ticketId"] ?></td>
 <?php 
        // ← idagdag ang date format dito sa loob ng foreach
        $date = $edp_logAll["date_troubleshoot"];
        $newDate = new DateTime($date);
        $formatDate = $newDate->format("M d, Y");
  ?>
    <td class="align-top"><?= $formatDate ?></td> 
    <td class="align-top"><?= $edp_logAll["services"] ?></td>  
    <td class="align-top"><?= $edp_logAll["end_user" ] ?></td> 
    <td class="align-top"><?= $edp_logAll["unit_status"] ?></td> 
    <td class="align-top"><?= $edp_logAll["remarks"] ?></td>
    <td class="align-top"><?= $edp_logAll["status_report"] ?></td>
  </tr>
<?php $ctr++; ?>  <!-- // ← increment dito -->
<?php endforeach; ?>
<tr>
 <th class='border border-2 fw-bolder' colspan='2'>Total:</th>
 <td class='border border-2 fst-italic text-success fw-bolder'>
  <?= $totalAllRecords ?>
</td>
</tr>

   </tbody> 
 </table>
</div>

     </div> 
   </div>
 </div> 
</section>

<?php $this->endSection(); ?>