<div class="wrap">
	<div style="float:left;margin:7px 8px 0 0;width:36px;height:34px;background:url(<?php echo COSMOSFARM_MEMBERS_URL . '/images/icon-big.png'?>) left top no-repeat;"></div>
	<h1 class="wp-heading-inline"><?php echo esc_html(edu_matching_label('매칭 관리')); ?></h1>
	<a href="https://www.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_matching_label('홈페이지')); ?></a>
	<a href="https://www.cosmosfarm.com/threads" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_matching_label('커뮤니티')); ?></a>
	<a href="https://www.cosmosfarm.com/support" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_matching_label('고객지원')); ?></a>
	<a href="https://blog.cosmosfarm.com/" class="page-title-action" onclick="window.open(this.href);return false;"><?php echo esc_html(edu_matching_label('블로그')); ?></a>
	<p><?php echo esc_html(edu_matching_label('매칭 관리 데이터를 다운로드 할 수 있습니다.')); ?></p>
	
	<hr class="wp-header-end">
	
	<form id="cosmosfarm-members-migration-form" action="<?php echo admin_url('admin-post.php')?>" method="post" enctype="multipart/form-data" onsubmit="cosmosfarm_members_migration_upload_submit(this); return false;">
		<?php wp_nonce_field('pscore_matching_csv_upload', 'pscore_matching_csv_upload');?>
		<input type="hidden" name="action" value="pscore_matching_csv_upload">
		<input type="hidden" name="piece" value="0">
		
		<div class="cosmosfarm-members-migrationsetting">
			<table class="form-table">
				<tbody>
					<tr valign="top">
						<th scope="row"><?php echo esc_html(edu_matching_label('CSV 파일 다운로드')); ?></th>
						<td>
							<input type="button" class="button-primary" value="<?php echo esc_attr(edu_matching_label('다운로드')); ?>" onclick="window.location.href='<?php echo wp_nonce_url(add_query_arg(array('action'=>'pscore_matching_csv_download'), admin_url('admin-post.php')), 'pscore_matching_csv_download', 'nonce')?>'">
							<p class="description"><?php echo esc_html(edu_matching_label('매칭 관리에 학생아이디, 선생님아이디가 워드프레스 사용자로 등록되지 않은 데이터는 CSV 파일에 표시되지 않습니다.')); ?></p>
							<p class="description"><?php echo esc_html(edu_matching_label('대략')); ?> <?php echo number_format($total)?><?php echo esc_html(edu_matching_label('개의 정보를 다운로드합니다.')); ?></p>
						</td>
					</tr>
					<tr valign="top">
						<th scope="row"><?php echo esc_html(edu_matching_label('CSV 파일 업로드')); ?></th>
						<td>
							<input type="file" id="csv_upload_file" name="csv_upload_file" accept=".csv">
							<br>
							<input type="submit" class="button-primary" value="<?php echo esc_attr(edu_matching_label('업로드')); ?>">
							<p class="description"><?php echo esc_html(edu_matching_label('CSV 파일의 인코딩을 UTF-8로 변경해서 시도해보세요.')); ?><br><?php echo esc_html(edu_matching_label('너무 많은 데이터를 한 번에 업로드하게 되면 에러가 발생될 수 있으니 가급적 나눠서 여러 번 업로드해주세요.')); ?></p>
							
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
	jQuery('p.submit', form).html('<p><?php echo esc_html(edu_matching_label('업데이트 시작...')); ?></p><div class="status"></div><span class="spinner is-active" style="float: none; margin: 5px 0 0 0;"></span>');
	
	jQuery('input[name=piece]', form).val('0');
	cosmosfarm_members_migration_upload_execute(form, 0);
}
var complete = 0;
function cosmosfarm_members_migration_upload_execute(form, key){
	var form_data = new FormData();
	
	form_data.append('action', jQuery('input[name="action"]', form).val());
	form_data.append('nonce', jQuery('#pscore_matching_csv_upload', form).val());
	form_data.append('csv_upload_file', jQuery('#csv_upload_file', form)[0].files[0]);
	form_data.append('key', key);
	
	jQuery.ajax({
		type: 'POST',
		url: ajaxurl,
		data: form_data,
		contentType: false,
		processData: false,
		success: function(res){
            if(res.success === false){
                jQuery('p.submit .status', form).text(res.data.message);
                jQuery('p.submit .spinner', form).remove();
                return;
            }
			console.log(res);
		 	if(res.total_count > res.key){
				complete += res.insert_count;
				jQuery('p.submit .status', form).html('<p>'+res.key+'/'+res.total_count+' <?php echo esc_js(edu_matching_label('완료')); ?></p>');
				
				cosmosfarm_members_migration_upload_execute(form, res.key);
			}
			else{
				jQuery('p.submit .status', form).html('<p>'+res.key+'/'+res.total_count+' <?php echo esc_js(edu_matching_label('완료')); ?></p>');
				jQuery('p.submit .status', form).append('<p><?php echo esc_html(edu_matching_label('업데이트 완료!')); ?></p>');
				jQuery('p.submit .spinner', form).remove();
			}
		}
	});
}
</script>