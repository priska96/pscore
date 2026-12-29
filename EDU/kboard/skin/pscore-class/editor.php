<?php
$language = function_exists('pll_current_language') ? pll_current_language('slug') : substr(get_locale(), 0, 2);
$lesson_labels = array(
	'author'   => 'Author',
	'student'  => 'Student',
	'tutor'    => 'Tutor',
	'subject'  => 'Subject',
	'date'     => 'Date',
	'sessions' => 'Sessions',
	'location' => 'Location',
	'duration' => 'Duration',
	'contents' => 'Lesson Comments',
	'review'   => 'Opinion & Review',
);
?>
<div id="kboard-default-editor">
	<form class="kboard-form" method="post" action="<?php echo $url->getContentEditorExecute()?>" enctype="multipart/form-data" onsubmit="return kboard_editor_execute(this);">
		<?php $skin->editorHeader($content, $board)?>
		
		<?php foreach($board->fields()->getSkinFields() as $key=>$field):?>
			<?php
			$meta_key = $field['meta_key'] ?? '';
			if ($language === 'en' && isset($lesson_labels[$meta_key])) {
				$field['field_name'] = $lesson_labels[$meta_key];
			}
			echo $board->fields()->getTemplate($field, $content, $boardBuilder);
			?>
		<?php endforeach?>
		
		<div class="kboard-control">
			<div class="left">
				<?php if($content->uid):?>
				<a href="<?php echo $url->getDocumentURLWithUID($content->uid)?>" class="kboard-default-button-small"><?php echo __('Back', 'kboard')?></a>
				<a href="<?php echo $url->getBoardList()?>" class="kboard-default-button-small"><?php echo __('List', 'kboard')?></a>
				<?php else:?>
				<a href="<?php echo $url->getBoardList()?>" class="kboard-default-button-small"><?php echo __('Back', 'kboard')?></a>
				<?php endif?>
			</div>
			<div class="right">
				<?php if($board->isWriter()):?>
				<button type="submit" class="kboard-default-button-small"><?php echo __('Save', 'kboard')?></button>
				<?php endif?>
			</div>
		</div>
	</form>
</div>

<?php
wp_enqueue_script('kboard-default-script', "{$skin_path}/script.js", array(), KBOARD_VERSION, true);
wp_enqueue_script('jquery-ui-datepicker');
wp_enqueue_style('jquery-flick-style', KBOARD_URL_PATH.'/template/css/jquery-ui.css', array(), '1.12.1');
?>