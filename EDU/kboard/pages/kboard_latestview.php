<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div class="kboard-header-logo"></div>
	<h1 class="wp-heading-inline"><?php echo __('KBoard : 최신글 뷰', 'kboard')?></h1>
	
	<hr class="wp-header-end">
	
	<form method="get">
		<input type="hidden" name="page" value="kboard_latestview">
		<?php $table->search_box(__('Search', 'kboard'), 'kboard_latestview_search')?>
	</form>
	<form method="post">
		<?php $table->display()?>
	</form>
</div>