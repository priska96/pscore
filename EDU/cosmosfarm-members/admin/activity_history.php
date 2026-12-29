<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div style="float:left;margin:7px 8px 0 0;width:36px;height:34px;background:url(<?php echo COSMOSFARM_MEMBERS_URL . '/images/icon-big.png'?>) left top no-repeat;"></div>
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_members_label('PSCORE 회원관리')); ?></h1>
	
	<hr class="wp-header-end">
	
	<form method="get">
		<input type="hidden" name="page" value="cosmosfarm_members_activity_history">
		<?php $table->search_box(__('Search', 'cosmosfarm-members'), 'activity_history_search')?>
	</form>
	<form method="post">
		<?php $table->display()?>
	</form>
</div>