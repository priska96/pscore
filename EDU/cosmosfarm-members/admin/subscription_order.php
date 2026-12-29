<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div style="float:left;margin:7px 8px 0 0;width:36px;height:34px;background:url(<?php echo COSMOSFARM_MEMBERS_URL . '/images/icon-big.png'?>) left top no-repeat;"></div>
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_members_label('PSCORE 회원관리')); ?></h1>
	<a href="<?php echo admin_url('admin.php?page=cosmosfarm_subscription_order&action=order_new')?>" class="page-title-action"><?php echo esc_html(edu_members_label('주문 추가하기')); ?></a>
	
	<hr class="wp-header-end">
	
	<?php $table->views()?>
	<form method="get">
		<input type="hidden" name="page" value="cosmosfarm_subscription_order">
		<?php $table->search_box(__('Search', 'cosmosfarm-members'), 'subscription_order_search')?>
	</form>
	<form method="post">
		<?php $table->display()?>
	</form>
</div>