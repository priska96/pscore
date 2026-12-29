<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div class="kboard-header-logo"></div>
	<h1 class="wp-heading-inline">KBoard : <?php echo esc_html(edu_kboard_label($board->board_name))?></h1>
	
	<hr class="wp-header-end">
	
	<div class="metabox-holder">
		<div class="post-body">
			<div class="postbox">
				<div class="inside"><?php echo kboard_builder(array('id'=>$board_id))?></div>
			</div>
		</div>
	</div>
</div>