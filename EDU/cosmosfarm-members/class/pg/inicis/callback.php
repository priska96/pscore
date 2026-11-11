<?php if(!defined('ABSPATH')) exit;?>
<!DOCTYPE html>
<html <?php language_attributes()?>>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,user-scalable=no">
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">
	<meta name="robots" content="noindex,follow">
	<title><?php wp_title('')?></title>
	
	<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.min.js"></script>
	<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
	
	<style>
	html, body { margin: 0; padding: 0; width: 1px; min-width: 100%; *width: 100%; }
	</style>
</head>
<body>
<script>
jQuery(document).ready(function(){
	parent.parent.cosmosfarm_members_builtin_pg.close_dialog({
		success : <?php echo $success?>,
		message : '<?php echo esc_js($message)?>',
		error_msg : '<?php echo esc_js($error_msg)?>'
	});
});
</script>
</body>
</html>