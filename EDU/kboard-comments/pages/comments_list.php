<div class="wrap">
	<div class="kboard-header-logo"></div>
	<h1 class="wp-heading-inline"><?php echo __(KBOARD_COMMENTS_PAGE_TITLE, 'kboard-comments')?></h1>
	<a href="https://www.cosmosfarm.com" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo __('Home', 'kboard-comments')?></a>
	<a href="https://www.cosmosfarm.com/threads" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo __('Community', 'kboard-comments')?></a>
	<a href="https://www.cosmosfarm.com/support" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo __('Support', 'kboard-comments')?></a>
	<a href="https://blog.cosmosfarm.com" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo __('Blog', 'kboard-comments')?></a>
	
	<hr class="wp-header-end">

	<div class="kboard-comments-list-search">
		<form method="get">
			<input type="hidden" name="page" value="kboard_comments_list">
			<input type="hidden" name="filter_board_id" value="<?php echo $table->filter_board_id?>">
			
			<select name="target">
				<option value=""<?php if(kboard_target() == 'content'):?> selected<?php endif?>><?php echo __('Content', 'kboard-comments')?></option>
				<option value="user_display"<?php if(kboard_target() == 'user_display'):?> selected<?php endif?>><?php echo __('Author', 'kboard-comments')?></option>
			</select>
			
			<?php $table->search_box(__('Search', 'kboard-comments'), 'kboard_comments_list_search')?>
		</form>
	</div>
	
	<div class="kboard-comments-list">
		<form id="kboard-comments-list" method="post">
			<?php $table->display()?>
		</form>
	</div>
</div>

<script>
function kboard_comment_list_update(){
	jQuery('#kboard-comments-list').find('.spinner').addClass('is-active');
	jQuery.post(ajaxurl, jQuery('#kboard-comments-list').serialize()+'&action=kboard_comments_list_update', function(res){
		jQuery('#kboard-comments-list').find('.spinner').removeClass('is-active');
	});
	return false;
}

function kboard_comment_list_filter(form){
	var url = '<?php echo admin_url('admin.php?page=kboard_comments_list') ?>';
	
	var start_date = jQuery('input[name=start_date]', form).val();
	var end_date = jQuery('input[name=end_date]', form).val();
	
	if(start_date){
		url += '&start_date=' + encodeURIComponent(start_date);
	}
	if(end_date){
		url += '&end_date=' + encodeURIComponent(end_date);
	}
	
	window.location.href = url;
}

jQuery(document).ready(function(){
	jQuery('.kboard-comment-content-datepicker').datepicker({
		closeText : (document.documentElement.lang.startsWith('en') ? "Close" : '닫기'),
		prevText : (document.documentElement.lang.startsWith('en') ? "Previous month" : '이전달'),
		nextText : (document.documentElement.lang.startsWith('en') ? "Next month" : '다음달'),
		currentText : (document.documentElement.lang.startsWith('en') ? "Today" : '오늘'),
		monthNames : (document.documentElement.lang.startsWith('en') ? ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"] : [ '1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월' ]),
		monthNamesShort : (document.documentElement.lang.startsWith('en') ? ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"] : [ '1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월' ]),
		dayNames : (document.documentElement.lang.startsWith('en') ? ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"] : [ '일', '월', '화', '수', '목', '금', '토' ]),
		dayNamesShort : (document.documentElement.lang.startsWith('en') ? ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"] : [ '일', '월', '화', '수', '목', '금', '토' ]),
		dayNamesMin : (document.documentElement.lang.startsWith('en') ? ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"] : [ '일', '월', '화', '수', '목', '금', '토' ]),
		weekHeader : 'Wk',
		dateFormat : 'yy-mm-dd',
		firstDay : 0,
		isRTL : false,
		duration : 0,
		showAnim : 'show',
		showMonthAfterYear : true,
		yearSuffix : (document.documentElement.lang.startsWith('en') ? "" : '년')
	});
	jQuery('.kboard-comment-content-timepicker').timepicker({'timeFormat': 'HH:mm:ss'});
});
</script>