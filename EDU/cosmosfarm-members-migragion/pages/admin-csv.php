<div class="wrap">
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_migration_label('회원 데이터 관리')); ?></h1>
	<a href="https://www.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_migration_label('홈페이지')); ?></a>
	<a href="https://www.cosmosfarm.com/threads" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_migration_label('커뮤니티')); ?></a>
	<a href="https://www.cosmosfarm.com/support" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_migration_label('고객지원')); ?></a>
	<a href="https://blog.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_migration_label('블로그')); ?></a>
	<p><?php echo esc_html(edu_migration_label('대량으로 워드프레스 사용자를 등록하거나 다운로드 할 수 있습니다.')); ?></p>
	
	<hr class="wp-header-end">
	
	<form id="cosmosfarm-members-migration-form" action="<?php echo admin_url('admin-post.php')?>" method="post" enctype="multipart/form-data" onsubmit="cosmosfarm_members_migration_upload_submit(this); return false;">
		<?php wp_nonce_field('cosmosfarm-members-migration-execute', 'cosmosfarm-members-migration-execute-nonce');?>
		<input type="hidden" name="action" value="cosmosfarm_members_migration_upload">
		<input type="hidden" name="piece" value="0">
		
		<div class="cosmosfarm-members-migrationsetting">
			<table class="form-table">
				<tbody>
					<tr valign="top">
						<th scope="row"><?php echo esc_html(edu_migration_label('CSV 파일 다운로드')); ?></th>
						<td>
							<input type="button" class="button-primary" value="<?php echo esc_attr(edu_migration_label('다운로드')); ?>" onclick="window.location.href='<?php echo wp_nonce_url(add_query_arg(array('action'=>'cosmosfarm_members_migration_download'), admin_url('admin-post.php')), 'cosmosfarm-members-migration-execute', 'cosmosfarm-members-migration-execute-nonce')?>'">
							<p class="description"><?php echo esc_html(edu_migration_label('대략')); ?> <?php echo number_format($total_users)?><?php echo esc_html(edu_migration_label('명의 사용자 정보를 다운로드합니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_migration_label('사용자 양이 많다면 웹호스팅의 트래픽 사용량이 높아지니 주의해주세요.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><?php echo esc_html(edu_migration_label('CSV 파일 업로드')); ?></th>
						<td>
							<select name="cosmosfarm_members_migration_csv_upload_execute">
								<option value=""><?php echo esc_html(edu_migration_label('업데이트 [기본값]')); ?></option>
								<option value="insert"><?php echo esc_html(edu_migration_label('추가')); ?></option>
							</select>
							<br>
							<input type="file" id="cosmosfarm_members_migration_csv_upload_file" name="cosmosfarm_members_migration_csv_upload_file" accept=".csv">
							<br>
							<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_migration_label('업로드')); ?>">
							<p class="description"><strong><?php echo esc_html(edu_migration_label('업데이트')); ?></strong><?php echo esc_html(edu_migration_label('는 이미 등록된 사용자 정보를 업데이트하고 새로운 사용자는 새로 추가합니다.')); ?><br><strong><?php echo esc_html(edu_migration_label('추가')); ?></strong><?php echo esc_html(edu_migration_label('는 새로운 사용자만 새로 추가합니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_migration_label('CSV 파일의 인코딩을 UTF-8로 변경해서 시도해보세요.')); ?><br><?php echo esc_html(edu_migration_label('너무 많은 데이터를 한 번에 업로드하게 되면 에러가 발생될 수 있으니 가급적 나눠서 여러 번 업로드해주세요.')); ?></p>
							
							<p class="submit"></p>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</form>
</div>
<div class="clear"></div>

<script>
function cosmosfarm_members_migration_upload_submit(form){
	jQuery('p.submit', form).html('<p><?php echo esc_html(edu_migration_label('마이그레이션 시작...')); ?></p><div class="status"></div><span class="spinner is-active" style="float: none; margin: 5px 0 0 0;"></span>');
	
	jQuery('input[name=piece]', form).val('0');
	cosmosfarm_members_migration_upload_execute(form, 0);
}
var complete = 0;
function cosmosfarm_members_migration_upload_execute(form, key){
	var form_data = new FormData();

	form_data.append('action', jQuery('input[name="action"]', form).val());
	form_data.append('cosmosfarm-members-migration-execute-nonce', jQuery('#cosmosfarm-members-migration-execute-nonce', form).val());
	form_data.append('cosmosfarm_members_migration_csv_upload_execute', jQuery('select[name="cosmosfarm_members_migration_csv_upload_execute"]', form).val());
	form_data.append('cosmosfarm_members_migration_csv_upload_file', jQuery('#cosmosfarm_members_migration_csv_upload_file', form)[0].files[0]);
	form_data.append('key', key);

	jQuery.ajax({
		type: 'POST',
		url: ajaxurl,
		data: form_data,
		contentType: false,
		processData: false,
		success: function(res){
			console.log(res);
		 	if(res.total_count > res.key){
				complete += res.insert_count;
				jQuery('p.submit .status', form).html('<p>'+res.key+'/'+res.total_count+' <?php echo esc_js(edu_migration_label('완료')); ?></p>');
				
				cosmosfarm_members_migration_upload_execute(form, res.key);
			}
			else{
				jQuery('p.submit .status', form).html('<p>'+res.key+'/'+res.total_count+' <?php echo esc_js(edu_migration_label('완료')); ?></p>');
				jQuery('p.submit .status', form).append('<p><?php echo esc_html(edu_migration_label('마이그레이션 완료!')); ?></p>');
				jQuery('p.submit .spinner', form).remove();
			}
		}
	});
// 	jQuery.post(ajaxurl, jQuery(form).serialize(), function(res){
// 		console.log(res);
// 		if(res.insert_count){
// 			complete += res.insert_count;
// 			jQuery('p.submit .status', form).html('<p>'+complete+'/'+res.total_count+' <?php echo esc_js(edu_migration_label('완료')); ?></p>');
			
// 			cosmosfarm_members_migration_upload_execute(form);
// 		}
// 		else{
// 			jQuery('p.submit .status', form).html('<p>'+complete+'/'+res.total_count+' <?php echo esc_js(edu_migration_label('완료')); ?></p>');
// 			jQuery('p.submit .status', form).append('<p><?php echo esc_html(edu_migration_label('마이그레이션 완료!')); ?></p>');
// 			jQuery('p.submit .spinner', form).remove();
// 		}
// 	});
}
</script>
