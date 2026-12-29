<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div style="float:left;margin:7px 8px 0 0;width:36px;height:34px;background:url(<?php echo COSMOSFARM_MEMBERS_URL . '/images/icon-big.png'?>) left top no-repeat;"></div>
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_members_label('PSCORE 회원관리')); ?></h1>
	<a href="<?php echo admin_url("admin.php?page=cosmosfarm_members_notification&action=new")?>" class="page-title-action"><?php echo esc_html(edu_members_label('알림 등록하기')); ?></a>
	
	<hr class="wp-header-end">
	
	<form method="get">
		<input type="hidden" name="page" value="cosmosfarm_members_notification">
		<?php $table->search_box(__('Search', 'cosmosfarm-members'), 'notification_search')?>
	</form>
	<form method="post">
		<?php $table->display()?>
	</form>
</div>