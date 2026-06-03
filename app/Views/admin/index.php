<?php 
$this->extend("layout/admin_main.php"); //<-- locates the directories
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

<a href="<?= base_url('user/logout') ?>">Logout</a>

<?php $this->endSection(); ?>