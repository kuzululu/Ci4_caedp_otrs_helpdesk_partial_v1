<?php 
$this->extend("layout/main.php"); //<-- locates the directories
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
window.location.href = "<?= base_url('caedp_otrs_helpdesk/create_admin') ?>";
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
window.location.href = "<?= base_url('caedp_otrs_helpdesk/create_admin') ?>";
},1000);
</script>

<?php endif; ?>


<section class="mt-3" id="registration">
 <div class="container">
  
  <div class="row">
  	<div class="col-md-12 col-lg-12">
  	 <h2 class="text-center text-uppercase fst-italic">Admin Registration</h2>	
  	</div>
  </div>

  <div class="row">
  
  	<div class="col-md-2 col-lg-2"></div>
  
  	<div class="col-md-8 col-lg-8 p-5">
  	 
  	 <form class="row needs-validation" novalidate="" method="POST" action="<?= base_url('caedp_otrs_helpdesk/adminRegister') ?>">
  	  
  	  <div class="col-md-6 mb-3">
  	  	<label class="fw-bolder">Last Name</label>
  	  	<div class="input-group">
  	  		<span class="input-group-text"><i class="fa fa-user"></i></span>
  	  		<input type="text" name="reg_lname" class="form-control" required="">
  	  		<small class="invalid-feedback">Pleaes Input Last Name</small>
  	  	</div>
  	  </div>

  	  <div class="col-md-6 mb-3">
  	  	<label class="fw-bolder">First Name</label>
  	  	<div class="input-group">
  	  		<span class="input-group-text"><i class="fa fa-user"></i></span>
  	  		<input type="text" name="reg_fname" class="form-control" required="">
  	  		<small class="invalid-feedback">Pleaes Input First Name</small>
  	  	</div>
  	  </div>

  	  <div class="col-md-6 mb-3">
  	  	<label class="fw-bolder">Email</label>
  	  	<div class="input-group">
  	  		<span class="input-group-text"><i class="fa fa-envelope"></i></span>
  	  		<input type="text" oninput="this.value = this.value.replace(/@/g, '').replace(/\.com/gi, '').replace(/\.gov/gi, '').replace(/\.ph/gi, '')" name="reg_email" class="form-control" required="">
  	  		<span class="input-group-text">@comappt.gov.ph</span>
  	  		<small class="invalid-feedback">Pleaes Input Email</small>
  	  	</div>
  	  </div>

  	  <div class="col-md-6 mb-3">
  	  	<label class="fw-bolder">Contact</label>
  	  	<div class="input-group">
  	  		<span class="input-group-text"><i class="fa fa-envelope"></i></span>
  	  		<input type="number" name="contact" value="0" class="form-control num" required="">
  	  		<small class="invalid-feedback">Pleaes Input Email</small>
  	  	</div>
  	  </div>

  	  <div class="col-md-6 mb-3">
  	  	<label class="fw-bolder">Password</label>
  	  	<div class="input-group">
  	  		<span class="input-group-text"><i class="fa fa-lock"></i></span>
  	  		<input type="password" name="reg_pass" class="form-control togglePassword" title="Please enter a password with at least one capital letter, one special character, and a minimum of 8 characters" required="" pattern="^(?=.*[A-Z]).{8,}$">
  	  		<span class="bg-danger bg-gradient input-group-text toggleIcon">
  	  				<i class="text-light fa fa-eye-slash d-none hide_eyes"></i>
									<i class="text-light fa fa-eye show_eyes"></i>
  	  		</span>
  	  		<small class="invalid-feedback">Pleaes Input Password</small>
  	  	</div>
  	  </div>

  	  <div class="col-md-6 mb-3">
  	  	<label class="fw-bolder">Confirm Password</label>
  	  	<div class="input-group">
  	  		<span class="input-group-text"><i class="fa fa-lock"></i></span>
  	  		<input type="password" name="reg_pass" class="form-control togglePassword" title="Please enter a password with at least one capital letter, one special character, and a minimum of 8 characters" required="" pattern="^(?=.*[A-Z]).{8,}$">
  	  		<span class="bg-danger bg-gradient input-group-text toggleIcon">
  	  				<i class="text-light fa fa-eye-slash d-none hide_eyes"></i>
									<i class="text-light fa fa-eye show_eyes"></i>
  	  		</span>
  	  		<small class="invalid-feedback">Pleaes Input Password</small>
  	  	</div>
  	  </div>

  	  <div class="col-md-12 text-end">
  	  	<a href="<?= base_url('/caedp_otrs_helpdesk') ?>" type="button" class="btn btn-outline-primary btn-sm">Back</a> <input type="submit" name="btnAdminReg" class="btn btn-outline-dark btn-sm" value="Register">
  	  </div>

  	 </form>

  	</div>
  
  	<div class="col-md-2 col-lg-2"></div>	
  
  </div>

 </div>	
</section>

<?php $this->endSection(); ?>