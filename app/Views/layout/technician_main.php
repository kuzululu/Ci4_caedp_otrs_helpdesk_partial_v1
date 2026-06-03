<!DOCTYPE html>
<html lang="en">
<head>
<!-- FOR CHECKSESSIONSTATUS -->
<script type="text/javascript">
	const BASE_URL = "<?= base_url() ?>";
</script>

	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<base href="/">
	<title>CAEDP OTRS HelpDesk</title>

	<link rel="stylesheet" type="text/css" href="<?= base_url('css/bootstrap.min.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css/custom.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css/jquery-ui/jquery-ui.min.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css/animate.min.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css/aos.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css_tech/cssRecords.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css_tech/cssReport.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css_tech/custom.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css/sweetalert2.min.css') ?>">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="<?= base_url('css/jquery-ui-timepicker-addon.min.css') ?>">
	
	<script type="text/javascript" src="<?= base_url('js/jQuery-3.7.1.min.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url('js/jquery-ui.min.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url('js/sweetalert2.all.min.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url('js/all.min.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url('js/number.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url('js/dtPicker.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url('js/jquery-ui-timepicker-addon.min.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url('js_tech/filter.js') ?>"></script>
</head>
<body>

<!-- Mas maganda pa — ilagay sa layout/technician_main.php para automatic sa lahat ng pages: -->
<?= $this->include('technician/partials/navbar') ?>
<?= $this->include('technician/partials/modal') ?>
<!--  -->

<?= $this->renderSection("body") ?>

<script type="text/javascript" src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js/custom-need-validation.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js/resetPage.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js/resetSearch.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js_tech/ajax.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js/print-shortcut-val.js') ?>"></script>


<!-- ✅ I-declare MUNA bago mag-load ng print.js -->
<script type="text/javascript">
    const technicianName = <?= json_encode(session()->get('first_name') . ' ' . session()->get('last_name')) ?>;
</script>

<!-- ✅ Pagkatapos lang i-load ang print.js -->
<script type="text/javascript" src="<?= base_url('js_tech/print.js') ?>"></script>

<script type="text/javascript" src="<?= base_url('js_tech/filler.js') ?>"></script>

<script type="text/javascript" src="<?= base_url('js_tech/checkSessionStatus.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js_tech/script.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js_tech/ajaxFetchIncidentCount.js') ?>"></script>
<!--  -->
</body>
</html>