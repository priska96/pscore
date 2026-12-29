<?php
/**
 * KBoard Admin Notices
 * @link www.cosmosfarm.com
 * @copyright Copyright 2021 Cosmosfarm. All rights reserved.
 * @license http://www.gnu.org/licenses/gpl.html
 */
class KBAdminNotices {
	
	public static function kboard_updated_notice(){
		add_action('admin_notices', array('KBAdminNotices', 'kboard_updated_notice_message'));
	}
	
	public static function kboard_updated_notice_message(){
		echo '<div class="notice notice-success"><p>KBoard 게시판 : ' . KBOARD_VERSION . ' 버전으로 업데이트 되었습니다.</p></div>';
	}
	
	public static function get_upload_folder_not_writable_message(){
		echo '<div class="notice notice-error"><p>KBoard 게시판 : 디렉토리 '.WP_CONTENT_DIR.'/uploads'.'에 파일을 쓸 수 없습니다. 디렉토리가 존재하지 않거나 쓰기 권한이 있는지 확인해주세요.</p></div>';
	}
	
	public static function comments_updated_notice(){
		add_action('admin_notices', array('KBAdminNotices', 'comments_updated_notice_message'));
	}
	
	public static function comments_updated_notice_message(){
		echo '<div class="notice notice-success"><p>KBoard 댓글 : ' . KBOARD_COMMNETS_VERSION . ' 버전으로 업데이트 되었습니다.</p></div>';
	}
}