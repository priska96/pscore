<div id="kboard-first-real-estate-editor">
	<?php if($board->isWriter()):?>
	<div class="editor-title">
		<h1><?php if($board->id == '1'):?>
	      선생님 등록하기
	      <?php elseif($board->id == '6'):?>
	      학생 등록하기
	      <?php else:?>
	      등록하기
	      <?php endif?>
		</h1>
 </div>
 <?php endif?>
	<form class="kboard-form" method="post" action="<?php echo $url->getContentEditorExecute()?>" enctype="multipart/form-data" onsubmit="return kboard_editor_execute(this);">
		<?php wp_nonce_field('kboard-editor-execute', 'kboard-editor-execute-nonce');?>
		<input type="hidden" name="action" value="kboard_editor_execute">
		<input type="hidden" name="mod" value="editor">
		<input type="hidden" name="uid" value="<?php echo $content->uid?>">
		<input type="hidden" name="board_id" value="<?php echo $content->board_id?>">
		<input type="hidden" name="parent_uid" value="<?php echo $content->parent_uid?>">
		<input type="hidden" name="member_uid" value="<?php echo $content->member_uid?>">
		<input type="hidden" name="member_display" value="<?php echo $content->member_display?>">
		<input type="hidden" name="date" value="<?php echo $content->date?>">
		<input type="hidden" name="user_id" value="<?php echo get_current_user_id()?>">

		<?php foreach($board->fields()->getSkinFields() as $key=>$field):?>
			<?php echo $board->fields()->getTemplate($field, $content, $boardBuilder)?>
		<?php endforeach?>

		<div class="kboard-control">
			<div class="left">
				<?php if($content->uid):?>
				<a href="javascript:history.go(-1);" class="kboard-first-real-estate-button-small"><?php echo __('Back', 'kboard')?></a>
				<a href="<?php echo $url->set('mod', 'list')->toString()?>" class="kboard-first-real-estate-button-small"><?php echo __('List', 'kboard')?></a>
				<?php else:?>
				<a href="<?php echo $url->set('mod', 'list')->toString()?>" class="kboard-first-real-estate-button-small"><?php echo __('Back', 'kboard')?></a>
				<?php endif?>
			</div>
			<div class="right">
				<?php if($board->isWriter()):?>
				<button type="submit" class="kboard-first-real-estate-button-small"><?php echo __('Save', 'kboard')?></button>
				<?php endif?>
			</div>
		</div>
	</form>
</div>

<script>
var first_real_estate_editor = {
	locale:'<?php echo get_locale()?>',
	board_id:'<?php echo intval($board->id)?>',
	permalink:'<?php echo get_permalink()?>',
	google_map_lat:'<?php echo $content->option->map_location_lat ? esc_js($content->option->map_location_lat) : esc_js(apply_filters('kboard_first_real_estate_editor_google_map_lat', '37.497913', $content, $board))?>',
	google_map_lng:'<?php echo $content->option->map_location_lng ? esc_js($content->option->map_location_lng) : esc_js(apply_filters('kboard_first_real_estate_editor_google_map_lng', '127.027574', $content, $board))?>',
	security:'<?php echo wp_create_nonce('kboard_first_real_estate_geocode')?>'
}
</script>
<?php
wp_enqueue_script('kboard-first-real-estate-editor', "{$skin_path}/editor.js", array(), KBOARD_VERSION, true);
wp_enqueue_script('kboard-first-real-estate-google-maps', 'https://maps.googleapis.com/maps/api/js?key='.kboard_first_real_estate_google_maps_api_key($board).'&language='.get_locale().'&libraries=places&callback=kboard_first_real_estate_init_map', array(), KBOARD_VERSION, true);
wp_enqueue_script('jquery-ui-datepicker');
wp_enqueue_style('jquery-flick-style', KBOARD_URL_PATH.'/template/css/jquery-ui.css', array(), '1.12.1');
wp_enqueue_script('daum-postcode', 'https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js', array(), null, true);?>
