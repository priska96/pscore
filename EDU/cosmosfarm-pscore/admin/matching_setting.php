<?php if(!defined('ABSPATH')) exit;?>
<div class="wrap">
	<div class="kboard-header-logo"></div>
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_matching_label('매칭 관리')); ?></h1>
	
	<hr class="wp-header-end">
	
	<form method="post" action="<?php echo admin_url('admin-post.php')?>">
		<?php wp_nonce_field('pscore_matching_setting_save', 'nonce')?>
		<input type="hidden" name="action" value="pscore_matching_setting_save">
		
		<table class="form-table">
			<tbody>
				<tr valign="top">
					<th scope="row"><label for=""><?php echo esc_html(edu_matching_label('선생님 아이디')); ?></label></th>
					<td>
						<input type="text" name="teacher_login" class="regular-text" placeholder="<?php echo esc_attr(edu_matching_label('영문만 입력해주세요.')); ?>">
						<p class="description"><?php echo esc_html(edu_matching_label('선생님 아이디 영문을 입력해주세요.')); ?></p>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row"><label for=""><?php echo esc_html(edu_matching_label('학생 아이디')); ?></label></th>
					<td>
						<input type="text" name="student_login" class="regular-text" placeholder="<?php echo esc_attr(edu_matching_label('영문만 입력해주세요.')); ?>">
						<p class="description"><?php echo esc_html(edu_matching_label('학생 아이디 영문을 입력해주세요.')); ?></p>
					</td>
				</tr>
			</tbody>
		</table>
		
		<p class="submit">
			<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_matching_label('매칭 정보 입력')); ?>">
		</p>
	</form>
</div>