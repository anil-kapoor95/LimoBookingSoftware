<!DOCTYPE html>
<html>
	<head>
		<title>Limo Booking Software - Preview</title>
		<meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
	    <link href="core/framework/libs/pj/css/pj.bootstrap.min.css?v=<?php echo date('YmdHis') . mt_rand(100, 999);?>" type="text/css" rel="stylesheet" />
	    <link href="index.php?controller=pjFrontEnd&action=pjActionLoadCss<?php echo isset($_GET['theme']) ? '&theme=' . $_GET['theme'] : null;?>&v=<?php echo date('YmdHis') . mt_rand(100, 999);?>" type="text/css" rel="stylesheet" />
	<head>
	<body>
		<div style="max-width: 1024px; padding: 30px 0">
			<script type="text/javascript" src="index.php?controller=pjFrontEnd&action=pjActionLoad<?php echo isset($_GET['theme']) ? '&theme=' . $_GET['theme'] : null;?>&v=<?php echo date('YmdHis') . mt_rand(100, 999);?>"></script>
		</div>
	</body>
</html>