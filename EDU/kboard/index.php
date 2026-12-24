<?php
/*
Plugin Name: KBoard Boards
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/kboard
Description: PSCORE-maintained fork of Cosmosfarm KBoard 6.7. Original source: https://www.cosmosfarm.com/products/kboard
Version: 7.0.0
Author: Priska by PSCORE (orig. Cosmosfarm)
Author URI: https://github.com/priska96
*/

if(!defined('ABSPATH')) exit;

define('KBOARD_VERSION', '7.0.0');
define('KBOARD_PAGE_TITLE', 'KBoard : 게시판');
define('KBOARD_WORDPRESS_ROOT', substr(ABSPATH, 0, -1));
define('KBOARD_WORDPRESS_APP_ID', '083d136637c09572c3039778d8667b27');
define('KBOARD_DIR_PATH', dirname(__FILE__));
define('KBOARD_URL_PATH', plugins_url('', __FILE__));
define('KBOARD_DASHBOARD_PAGE', admin_url('admin.php?page=kboard_dashboard'));
define('KBOARD_LIST_PAGE', admin_url('admin.php?page=kboard_list'));
define('KBOARD_NEW_PAGE', admin_url('admin.php?page=kboard_new'));
define('KBOARD_SETTING_PAGE', admin_url('admin.php?page=kboard_list'));
define('KBOARD_LATESTVIEW_PAGE', admin_url('admin.php?page=kboard_latestview'));
define('KBOARD_LATESTVIEW_NEW_PAGE', admin_url('admin.php?page=kboard_latestview_new'));
define('KBOARD_BACKUP_PAGE', admin_url('admin.php?page=kboard_backup'));
define('KBOARD_CATEGORY_PAGE', admin_url('admin.php?page=kboard_category_update'));
define('KBOARD_CONTENT_LIST_PAGE', admin_url('admin.php?page=kboard_content_list'));

if(!defined('KBOARD_STORE_AUTH')){
	define('KBOARD_STORE_AUTH', true);
}

if(!defined('KBOARD_CONNECT_COSMOSFARM')){
	define('KBOARD_CONNECT_COSMOSFARM', true);
}

include_once 'class/KBContent.class.php';
include_once 'class/KBContentList.class.php';
include_once 'class/KBContentMedia.class.php';
include_once 'class/KBCommentMedia.class.php';
include_once 'class/KBContentOption.class.php';
include_once 'class/KBController.class.php';
include_once 'class/KBoard.class.php';
include_once 'class/KBoardBuilder.class.php';
include_once 'class/KBoardFields.class.php';
include_once 'class/KBoardList.class.php';
include_once 'class/KBoardMeta.class.php';
include_once 'class/KBoardPreventCopy.class.php';
include_once 'class/KBoardSkin.class.php';
include_once 'class/KBoardTreeCategory.class.php';
include_once 'class/KBOrder.class.php';
include_once 'class/KBOrderHistory.class.php';
include_once 'class/KBOrderItem.class.php';
include_once 'class/KBOrderSales.class.php';
include_once 'class/KBStore.class.php';
include_once 'class/KBTemplate.class.php';
include_once 'class/KBUrl.class.php';
include_once 'class/KBUpgrader.class.php';
include_once 'class/KBRouter.class.php';
include_once 'class/KBLatestview.class.php';
include_once 'class/KBLatestviewList.class.php';
include_once 'class/KBFileHandler.class.php';
include_once 'class/KBVote.class.php';
include_once 'class/KBSearchEngine.class.php';
include_once 'class/KBSearchIndexer.class.php';
include_once 'helper/Pagination.helper.php';
include_once 'helper/Security.helper.php';
include_once 'helper/Functions.helper.php';
include_once 'helper/Search.helper.php';

/**
 * 애드온 파일 로딩
 */
foreach(glob(KBOARD_DIR_PATH . '/addons/*.php') as $filename){
	include_once $filename;
}

add_action('plugins_loaded', 'kboard_plugins_loaded');
function kboard_plugins_loaded(){
	if(!session_id() && (!is_admin() || kboard_id()) && !wp_is_json_request()){
		session_start();
	}
}

/**
 * KBoard 게시판 시작
 */
function kboard_init(){
	// 번역 파일 등록
	if(version_compare($GLOBALS['wp_version'], '6.7', '<')){
		load_plugin_textdomain('kboard', false, dirname(plugin_basename(__FILE__)) . '/languages');
	}
	else{
		$locale=is_admin()?'en_US':determine_locale();
		load_textdomain('kboard', KBOARD_DIR_PATH . '/languages/kboard-' . $locale . '.mo');
	}
	
	// 스킨의 functions.php 파일을 실행한다.
	$skin = KBoardSkin::getInstance();
	foreach($skin->getActiveList() as $skin_name){
		$skin->loadFunctions($skin_name);
	}
	
	// 게시판 페이지 이동
	$router = new KBRouter();
	$router->process();
	
	// 컨트롤러 시작
	$controller = new KBController();
	
	// 템플릿 시작
	$template = new KBTemplate();
	$template->route();
	
	$kboard_list_sort = isset($_GET['kboard_list_sort']) ? sanitize_text_field($_GET['kboard_list_sort']) : '';
	$kboard_list_sort_remember = isset($_GET['kboard_list_sort_remember']) ? intval($_GET['kboard_list_sort_remember']) : '';
	if($kboard_list_sort && $kboard_list_sort_remember){
		if(!in_array($kboard_list_sort, kboard_list_sorting_types())){
			$kboard_list_sort = '';
		}
		
		if($kboard_list_sort){
			$_COOKIE["kboard_list_sort_{$kboard_list_sort_remember}"] = $kboard_list_sort;
			setcookie("kboard_list_sort_{$kboard_list_sort_remember}", $kboard_list_sort, strtotime('+1 year'), COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true);
		}
		else{
			$_COOKIE["kboard_list_sort_{$kboard_list_sort_remember}"] = '';
			setcookie("kboard_list_sort_{$kboard_list_sort_remember}", '', strtotime('-1 year'), COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true);
		}
	}
}
add_action('init', 'kboard_init', 5);

function kboard_parse_po_catalog($path){
	$translations=[];
	$lines=is_file($path)?file($path,FILE_IGNORE_NEW_LINES):[];
	$msgid='';
	$msgstr='';
	$field='';

	$commit=function() use (&$translations,&$msgid,&$msgstr,&$field){
		if($msgid!=='' && $msgstr!=='' && preg_match('/[\x{AC00}-\x{D7AF}]/u',$msgid)){
			$translations[$msgid]=$msgstr;
		}
		$msgid='';
		$msgstr='';
		$field='';
	};

	foreach($lines as $line){
		$line=trim($line);
		if($line===''){
			$commit();
			continue;
		}
		if(preg_match('/^(msgid|msgstr)\\s+"(.*)"$/',$line,$match)){
			$field=$match[1];
			$value=stripcslashes($match[2]);
			if($field==='msgid')$msgid=$value;
			else $msgstr=$value;
			continue;
		}
		if($field && preg_match('/^"(.*)"$/',$line,$match)){
			$value=stripcslashes($match[1]);
			if($field==='msgid')$msgid.=$value;
			else $msgstr.=$value;
		}
	}
	$commit();
	uksort($translations,static function($left,$right){
		return strlen($right)<=>strlen($left);
	});
	return $translations;
}

function kboard_translate_admin_output($buffer){
	static $translations=null;
	if($translations===null){
		$translations=kboard_parse_po_catalog(KBOARD_DIR_PATH.'/languages/kboard-en_US.po');
		$translations += [
			'SVG 정리 실행'=>'Run SVG cleanup',
			'XSS 해킹 차단'=>'XSS protection',
			'보호중'=>'Protected',
			'사용중'=>'Enabled',
			'사용안함'=>'Disabled',
			'첨부파일 깨짐 방지'=>'Attachment compatibility mode',
			'다운로드 방식'=>'Download method',
			'PC저장'=>'Save to device',
			'브라우저'=>'Browser',
			'첨부파일 용량 제한'=>'Attachment size limit',
			'서버 최대 크기'=>'Maximum server size',
			'단위변환 보기'=>'Convert units',
			'Byte 단위 입력'=>'Enter bytes',
			'용량 설정 변경'=>'Save size limit',
			'허용 확장자 제한'=>'Allowed file extensions',
			'확장자 업데이트'=>'Update extensions',
			'새글 알림(New) 시간'=>'New post badge duration',
			'비로그인 CAPTCHA'=>'Guest CAPTCHA',
			'CAPTCHA 사용하기'=>'Enable CAPTCHA',
			'CAPTCHA 중지하기'=>'Disable CAPTCHA',
			'중지됨'=>'Disabled',
			'네이버 API'=>'Naver API',
			'카카오 API'=>'Kakao API',
			'구글 API'=>'Google API',
			'공공데이터포털 API'=>'Public Data Portal API',
			'이미지 최적화'=>'Image optimization',
			'복사 방지 스크립트'=>'Copy protection',
			'드래그, 우클릭, 복사 방지'=>'Block dragging, right-click and copying',
			'드래그, 우클릭 방지'=>'Block dragging and right-click',
			'복사 방지'=>'Prevent copying',
			'전체 검색시 작성자 포함'=>'Include authors in search',
			'더 많은 게시글 검색 (OR)'=>'Broader OR search',
			'검색엔진 항상 읽기 가능'=>'Allow search engines to read',
			'검색 기능 개선 적용(베타)'=>'Search index (beta)',
			'전체 재인덱싱 실행'=>'Run full reindex',
			'설정 저장'=>'Save settings',
			'설정 변경'=>'Save settings',
			'게시판 자동설치'=>'Automatic board page',
			'게시판 이름'=>'Board name',
			'최신글 이동 페이지'=>'Latest-post destination page',
			'게시판 숏코드(Shortcode)'=>'Board shortcode',
			'최신글 숏코드(Shortcode)'=>'Latest-post shortcode',
			'관리자 페이지에서 게시판 보기'=>'Show board in admin menu',
			'게시판 스킨 선택'=>'Board skin',
			'게시글 표시 수'=>'Posts per page',
			'댓글 사용'=>'Enable comments',
			'공지사항 글에 댓글 사용'=>'Comments on notices',
			'댓글 스킨 선택'=>'Comment skin',
			'글 작성 에디터'=>'Post editor',
			'리스트 항상 보기'=>'Always show list',
			'페이지 보기'=>'View page',
			'스킨 더보기'=>'More skins',
			'선택하기'=>'Select',
			'필수'=>'Required',
			'선택'=>'Optional',
			'활성화'=>'Enabled',
			'비활성화'=>'Disabled',
			'기본'=>'Default',
			'완료'=>'Complete',
			'업데이트'=>'Update',
			'적용'=>'Apply',
			'최신글 모아보기 이름'=>'Latest posts view name',
			'최신글 스킨 선택'=>'Latest posts skin',
			'게시글 표시 수(PC)'=>'Posts on desktop',
			'게시글 표시 수(모바일)'=>'Posts on mobile',
			'정렬 순서'=>'Sort order',
			'모아볼 게시판'=>'Included boards',
			'제외된 게시판'=>'Excluded boards',
			'카테고리 변경'=>'Change categories',
			'기존 카테고리'=>'Current category',
			'변경후 카테고리'=>'Replacement category',
			'게시판 목록'=>'Board list',
			'전체 게시글'=>'All posts',
			'전체 댓글'=>'All comments',
			'코스모스팜 대시보드 입니다.'=>'KBoard dashboard',
			'최신버전 확인 및 운영관련 기능을 사용할 수 있습니다.'=>'Manage KBoard versions and operational settings.',
			'등록된 상품이 없습니다.'=>'No products available.',
			'입력 필드'=>'Input fields',
			'카테고리'=>'Categories',
			'계층형 카테고리'=>'Hierarchical categories',
			'사이드톡 AI'=>'Side Talk AI',
			'포인트설정'=>'Points',
			'대량관리'=>'Bulk management',
			'인기글 표시'=>'Popular posts',
			'알림'=>'Notifications',
			'확장설정'=>'Extensions',
			'리스트 게시글 번호 표시'=>'Post numbering in lists',
			'내림차순 (3,2,1)'=>'Descending (3,2,1)',
			'오름차순 (1,2,3)'=>'Ascending (1,2,3)',
			'리스트에서 게시글 번호를 내림차순 또는 오름차순으로 표시할 수 있습니다.'=>'Choose ascending or descending post numbering in lists.',
			'실제 게시글 정렬과는 무관하게 번호 표시만 바뀝니다.'=>'This changes only the displayed numbers, not the actual post order.',
			'번호 표시가 없는 스킨은 적용되지 않습니다.'=>'Skins without post numbering are not affected.',
			'게시글 기본 정렬 순서 설정하기'=>'Default post sort order',
			'최신순'=>'Newest first',
			'추천순'=>'Most liked',
			'조회순'=>'Most viewed',
			'업데이트순'=>'Recently updated',
			'게시글 기본 정렬 순서를 설정합니다.'=>'Set the default post sort order.',
			'게시판 첫 화면 에서만 적용됩니다.'=>'Applies only to the initial board page.',
			'공지사항 일반 리스트 노출'=>'Show notices in the regular list',
			'활성화하면 공지사항으로 작성된 게시글이 상단 고정 목록뿐만 아니라 하단 일반 리스트에도 최신 순서에 맞춰 나타납니다.'=>'When enabled, notices appear in the regular list as well as the pinned list.',
			'기간 내 게시글만 표시하기(NEW)'=>'Show posts from a specific period',
			'-- 선택하세요 --'=>'-- Select --',
			'최근 일주일'=>'Last 7 days',
			'최근 한달'=>'Last 30 days',
			'최근 1년'=>'Last year',
			'직접 설정'=>'Custom range',
			'게시판 목록에 표시할 게시글의 기간을 선택할 수 있습니다.'=>'Choose the time period for posts displayed in the board list.',
			"예: '최근 7일'을 선택하면 최근 일주일 이내에 작성된 게시글만 목록에 표시됩니다."=>"Example: 'Last 7 days' displays only posts created during the last week.",
			'기간을 설정하지 않으면 전체 게시글이 모두 표시됩니다.'=>'If no period is selected, all posts are displayed.',
			'※ 인기글 및 공지사항은 기간 설정과 관계없이 항상 상단에 표시됩니다.'=>'Popular posts and notices always remain at the top regardless of the selected period.',
			'작성자 활동 보기(NEW)'=>'Show author activity menu',
			'활성화하면 게시글 목록에서 작성자 이름을 클릭 시 해당 사용자의 글을 볼 수 있는 메뉴가 표시됩니다.'=>'When enabled, clicking an author opens a menu with links to that author’s activity.',
			'작성자 이름을 클릭하면 작은 메뉴가 열립니다.'=>'Clicking an author name opens a small menu.',
			'해당 메뉴를 통해 작성자의 다른 글이나 댓글을 빠르게 확인할 수 있습니다.'=>'Use that menu to quickly view the author’s other posts and comments.',
			'예: "작성 게시글 보기", 메뉴 표시'=>'For example, display “View posts by this author”.',
			'탈퇴했거나 존재하지 않는 사용자'=>'A deleted or nonexistent user',
			'는 메뉴를 클릭해도 동작하지 않습니다.'=>' does not have an active activity menu.',
			'일부 스킨에서는 적용되지 않습니다.'=>'This setting is not supported by some skins.',
			'활성화하신 후 적용이 되지 않는 스킨은 비활성화해주시기 바랍니다.'=>'Disable this option if the active skin does not support it.',
			'공지 사항 기간 만료 기능(NEW)'=>'Notice expiration',
			'활성화하면 글 작성 시 공지사항 체크 시 만료 날짜 입력란이 표시됩니다.'=>'When enabled, selecting Notice while writing a post displays an expiration date field.',
			'입력한 만료 날짜가 지나면 자동으로 일반 글로 변경됩니다.'=>'After the expiration date, the post automatically becomes a regular post.',
			'입력한 날짜 형식이 올바르지 않으면 만료 처리가 정상 작동하지 않을 수 있습니다.'=>'Invalid date formats may prevent expiration from being processed.',
			'만료 시간이 지나더라도 서버 작업 또는 페이지 새로고침 이후에 반영될 수 있습니다.'=>'Expiration can take effect after a server task or page refresh.',
			'(선택)'=>'(Optional)',
			'(필수)'=>'(Required)',
			'선택된 페이지에 자동으로 게시판이 설치됩니다.'=>'The board is automatically installed on the selected page.',
			'게시판 자동설치에 문제가 있을 경우 게시판 숏코드를 사용해서 페이지에 게시판을 추가해주세요.'=>'If automatic installation fails, add the board shortcode to the page manually.',
			'최신글을 클릭하면 선택된 페이지로 이동합니다.'=>'Clicking a recent post opens the selected page.',
			'최신글 숏코드를 사용하면 메인페이지 또는 사이드바에 새로 등록된 게시글을 표시할 수 있습니다.'=>'Use the latest-post shortcode to show recent posts on the homepage or in a sidebar.',
			'게시판 자동설치에 문제가 있을 경우 이 숏코드를 페이지에 입력하세요.'=>'If automatic installation fails, place this shortcode on the page.',
			'최신글 리스트를 생성합니다. url 부분에 게시판이 설치된 페이지의 전체 URL을 입력하고 이 숏코드를 메인페이지 또는 사이드바에 입력하세요.'=>'Creates a latest-post list. Replace the URL with the full board page URL, then place this shortcode on the homepage or in a sidebar.',
			'워드프레스 관리자 페이지의 KBoard 메뉴에 게시판을 추가합니다.'=>'Adds this board to the KBoard menu in the WordPress admin.',
			'게시판 스킨에 따라 모양과 기능이 변합니다.'=>'The board appearance and features depend on the selected skin.',
			'contact-form 스킨 설정 방법 알아보기'=>'Learn how to configure the contact-form skin',
			'한 페이지에 보여지는 게시글 개수를 정합니다.'=>'Sets the number of posts displayed per page.',
			'게시글에 댓글 쓰기를 활성화 합니다. (KBoard 댓글 플러그인 사용)'=>'Enables comments on posts using the KBoard Comments plugin.',
			'공지사항 글에서 댓글을 사용할지 선택합니다. (KBoard 댓글 플러그인 사용)'=>'Choose whether notices can have comments.',
			'댓글의 모양을 선택합니다. (KBoard 댓글 플러그인 사용)'=>'Select the comment layout.',
			'에디터를 사용하시면 내용에 이미지를 삽입, 링크 걸기 등 편리하게 게시글을 작성할 수 있습니다.'=>'The editor allows images, links, and other formatted post content.',
			'에디터가 제대로 동작하지 않는다면 사용하고 있는 테마를 바꾸거나 플러그인들을 비활성화한 다음 점검해보세요.'=>'If the editor does not work, test with another theme and disabled plugins.',
			'게시글 본문 자동링크 사용'=>'Automatic links in post content',
			'에디터 textarea를 사용할때 url주소에 자동으로 링크를 생성합니다.'=>'Automatically converts URLs to links when using the textarea editor.',
			'글 읽기 화면에서도 하단에 게시판 리스트를 보여줍니다.'=>'Shows the board list below the post reader.',
			'카테고리 변경'=>'Change categories',
			'업데이트 후 기존 업로드 경로의 SVG 파일을 한 번 점검해서 위험 파일은 격리하고, 정제 가능한 파일은 sanitize 합니다.'=>'After an update, scans existing uploaded SVG files once, quarantines unsafe files, and sanitizes supported files.',
			'실행 시 의심되는 SVG 파일이 사용불가가 됩니다.'=>'Suspicious SVG files become unavailable when cleanup runs.',
			'현재 버전에서는 한 번 실행이 필요합니다. 관리자 최초 진입 후 이 카드에서 직접 실행해주세요.'=>'This version requires one cleanup run. Run it from this card after the first admin visit.',
			'현재 다른 관리자 요청에서 SVG 정리 작업이 실행 중입니다. 잠시 후 새로고침 해주세요.'=>'Another administrator is currently running SVG cleanup. Refresh this page shortly.',
			'필요할 때 수동으로 다시 실행할 수 있습니다.'=>'You can run it again manually when needed.',
			'해킹 차단 옵션이 비활성화 되어 있습니다. 서버에 ModSecurity등의 방화벽이 있다면 이 옵션을 끌 수 있습니다.'=>'Attack protection is disabled. Disable this option if the server already uses ModSecurity or another firewall.',
			'해킹으로 부터 보호되고 있습니다.'=>'The site is protected against attacks.',
			'서버와 네트워크에 방화벽 사용을 권장합니다. 옵션을 비활성화 하면 시스템 속도가 빨라집니다.'=>'A server or network firewall is recommended. Disabling this option can improve performance.',
			'XSS공격 차단 활성화'=>'Enable XSS protection',
			'XSS공격 차단 비활성화'=>'Disable XSS protection',
			'KBoard의 게시판 스킨에 사용되는 오픈소스 아이콘 폰트입니다.'=>'Open-source icon font used by KBoard board skins.',
			'테마의 레이아웃이 깨지거나 타 플러그인과 충돌 발생 시 이 옵션을 비활성화하세요.'=>'Disable this option if it breaks the theme layout or conflicts with another plugin.',
			'Font Awesome 활성화'=>'Enable Font Awesome',
			'Font Awesome 비활성화'=>'Disable Font Awesome',
			'다운로드 받은 첨부파일이 깨져 보인다면 활성화하세요.'=>'Enable this if downloaded attachments appear corrupted.',
			'시스템 성능이 저하될 수 있으니 서버에 첨부파일 MIME Type 설정을 추가하는 것을 권장합니다.'=>'This may reduce performance; configuring attachment MIME types on the server is recommended.',
			'깨짐 방지 비활성화'=>'Disable attachment compatibility mode',
			'깨짐 방지 활성화'=>'Enable attachment compatibility mode',
			'기본적으로는 파일을 PC에 저장합니다.'=>'By default, files are saved to the device.',
			'이 옵션을 켜면 가능한 경우 브라우저에서 즉시 내용을 읽을 수 있습니다.'=>'When enabled, supported files open directly in the browser.',
			'방식 변경 ('=>'Change method (',
			'브라우저 읽기'=>'Open in browser',
			'최신글 리스트를 생성합니다.'=>'Creates a latest-post list.',
			'여러 게시판의 최신글을 모아서 하나의 최신글에 보여주려면'=>'To combine recent posts from multiple boards, use',
			'기능을 사용하세요.'=>'.',
			'최신글 숏코드 사용 예제 알아보기'=>'View latest-post shortcode examples',
			'에디터가 깨질 때 고급설정 »'=>'If the editor breaks, try Advanced »',
			'글쓰기 아이프레임으로 보기'=>'View the editor in an iframe',
			'기능을 사용해보세요.'=>' .',
			'게시글에 댓글 쓰기를 활성화 합니다. (KBoard 댓글 플러그인 사용)'=>'Enables comments on posts using the KBoard Comments plugin.',
			'공지사항 글에서 댓글을 사용할지 선택합니다. (KBoard 댓글 플러그인 사용)'=>'Choose whether notices can have comments.',
			'댓글의 모양을 선택합니다. (KBoard 댓글 플러그인 사용)'=>'Select the comment layout.',
			'에디터가 제대로 동작하지 않는다면 사용하고 있는 테마를 바꾸거나 플러그인들을 비활성화한 다음 점검해보세요.'=>'If the editor does not work, test with another theme and disabled plugins.',
			'글쓰기 화면 또는 워드프레스 내장 에디터가 깨질 때 사용해주세요.'=>'Use this if the post editor or the WordPress editor breaks.',
			'보안을 위해 허용할 파일의 확장자를 콤마(,)로 구분해서 입력해주세요.'=>'Enter allowed file extensions separated by commas.',
			'리스트에서 지정된 시간 이내 등록된 글에 [New] 표시를 합니다.'=>'Marks posts created within the selected time as [New].',
			'(일부 스킨 제외)'=>'(Some skins do not support this.)',
			'1시간'=>'1 hour',
			'3시간'=>'3 hours',
			'6시간'=>'6 hours',
			'12시간'=>'12 hours',
			'하루'=>'1 day',
			'2일'=>'2 days',
			'3일'=>'3 days',
			'4일'=>'4 days',
			'5일'=>'5 days',
			'6일'=>'6 days',
			'1주일'=>'1 week',
			'CAPTCHA는 스팸을 차단하는 기능입니다.'=>'CAPTCHA helps block spam.',
			'기능을 중지하면 스팸이 등록될 확률이 높아집니다.'=>'Disabling it increases the risk of spam.',
			'구글 reCAPTCHA 설정'=>'Google reCAPTCHA settings',
			'v2/v3 타입을 선택하고 해당 타입의 Site key/Secret key를 입력하면 내장 CAPTCHA 대신 구글 reCAPTCHA를 사용합니다.'=>'Select v2 or v3 and enter its Site key and Secret key to replace the built-in CAPTCHA.',
			'v3 사용 시에는 반드시 v3 키를 입력해 주세요.'=>'When using v3, enter v3-specific keys.',
			'키 발급받기'=>'Get keys',
			'reCAPTCHA 정보 업데이트'=>'Update reCAPTCHA settings',
			'커스텀 CSS'=>'Custom CSS',
			'스킨 파일 수정 없이 디자인을 추가할 수 있습니다.'=>'Add design overrides without editing skin files.',
			'CSS 업데이트'=>'Update CSS',
			'아이프레임 화이트리스트'=>'Iframe whitelist',
			'게시글 작성 시 허용할 아이프레임 도메인을 한 줄씩 입력하세요.'=>'Enter one permitted iframe domain per line.',
			'리스트 업데이트'=>'Update list',
			'작성자 금지단어'=>'Blocked author words',
			'작성자 이름으로 사용할 수 없는 단어를 콤마(,)로 구분해 입력하세요.'=>'Enter words that cannot be used in author names, separated by commas.',
			'본문/제목/댓글 금지단어'=>'Blocked content words',
			'사용할 수 없는 단어를 콤마(,)로 구분해 입력하세요.'=>'Enter prohibited words separated by commas.',
			'게시글 삭제 방식'=>'Post deletion method',
			'바로삭제'=>'Delete permanently',
			'휴지통'=>'Trash',
			'기본적으로 삭제 시 휴지통으로 이동합니다.'=>'Posts are moved to Trash by default.',
			'바로 삭제 기능을 켜면 복구할 수 없습니다.'=>'Posts cannot be restored when permanent deletion is enabled.',
			'바로 삭제 비활성화 (휴지통 사용)'=>'Disable permanent deletion (use Trash)',
			'바로 삭제 활성화'=>'Enable permanent deletion',
			'REST API 키'=>'REST API key',
			'JavaScript 키'=>'JavaScript key',
			'API 키'=>'API key',
			'공공데이터포털'=>'Public Data Portal',
			'에서 발급받은 서비스 키를 입력하세요.'=>'Enter the issued service key.',
			'서비스 키'=>'Service key',
			'PG 가입하기'=>'Register payment gateway',
			'Key 조회방법'=>'How to find the key',
			'상점아이디(MID)'=>'Merchant ID (MID)',
			'PG: 포트원(아임포트)'=>'PG: PortOne (Iamport)',
			'기술지원은 KG이니시스/나이스페이 권장.'=>'KG Inicis or NICE payments are recommended for technical support.',
			'시스템설정 정보 확인'=>'View system settings',
			'가맹점 식별코드'=>'Merchant identifier',
			'업로드되는 이미지를 최적화하여 서버 용량을 절약합니다. (jpg, png)'=>'Optimizes uploaded JPG and PNG images to save server storage.',
			'퀄리티'=>'quality',
			'KBoard가 있는 페이지에서 우클릭/드래그를 방지합니다.'=>'Blocks right-clicking and dragging on pages containing KBoard.',
			'활성화 시: 제목+내용+작성자 검색'=>'Enabled: search title, content, and author',
			'비활성화 시: 제목+내용 검색'=>'Disabled: search title and content',
			'키워드 공백 기준 OR 검색을 시도합니다.'=>'Uses OR matching for space-separated keywords.',
			'(속도가 느려질 수 있습니다)'=>'(May be slower.)',
			'검색엔진은 권한 체크 없이 내용을 읽을 수 있습니다.'=>'Search engines can read content without permission checks.',
			'보안상 비활성화를 권장합니다.'=>'Disabling this is recommended for security.',
			'게시글 검색 속도를 높이기 위해 FULLTEXT 검색 인덱스를 사용합니다.'=>'Uses a FULLTEXT index to improve post-search performance.',
			'활성화하면 별도의 검색용 테이블을 생성하여 검색 성능을 개선합니다.'=>'Creates a dedicated search table and improves search performance.',
			'옵션은 크롤러 접근 설정이며, 이 인덱스 활성화와는 별개입니다.'=>'This option controls crawler access and is separate from the search index.',
			'서버 리소스 안내'=>'Server resource note',
			'게시글이 많을수록(수만 건 이상) 검색 인덱스 테이블의 크기가 커지며, 서버 디스크 공간과 메모리(RAM)를 추가로 사용합니다.'=>'For very large boards, the search-index table grows and uses additional disk space and memory.',
			'게시글 작성/수정 시 인덱스를 갱신하므로 쓰기 성능에 약간의 부하가 발생할 수 있습니다.'=>'Updating the index during post creation or editing can slightly affect write performance.',
			'서버 사양이 낮거나 공유 호스팅 환경에서는 비활성화를 권장합니다.'=>'Disable this on low-resource or shared hosting.',
			'검색 인덱스를 활성화하면 전체 재인덱싱을 실행할 수 있습니다.'=>'Enable the search index before running a full reindex.',
			'전체 재인덱싱 실행'=>'Run full reindex',
			'게시판 플러그인:'=>'Board plugin:',
			'댓글 플러그인:'=>'Comments plugin:',
			'검색 인덱스를 먼저 활성화해주세요.'=>'Enable the search index first.',
			'전체 게시글 검색 인덱스를 다시 생성할까요?'=>'Rebuild the full post search index?',
			'재인덱싱 실행 중...'=>'Reindexing...',
			'인덱싱'=>'Indexing',
			'처리를 시작합니다...'=>'Starting...',
			'재인덱싱에 실패했습니다.'=>'Reindexing failed.',
			'재인덱싱 중 오류가 발생했습니다.'=>'An error occurred during reindexing.',
			'전체 재인덱싱 다시 실행'=>'Run full reindex again',
			'전체 재인덱싱이 완료되었습니다.'=>'Full reindexing completed.',
			'재인덱싱 중 통신 오류가 발생했습니다.'=>'A communication error occurred during reindexing.',
			'검색 인덱스가 비활성화되어 작업이 중단되었습니다.'=>'The search index is disabled, so the operation was stopped.',
			'게시판 설정을 완료하면 이곳에 게시판 미리보기가 표시됩니다.'=>'Complete the board settings to show a preview here.',
			'게시판 이름을 입력해주세요.'=>'Enter a board name.',
			'워드프레스 페이지에 게시판 삽입하기 방법'=>'How to insert a board into a WordPress page',
			'게시판 생성을 완료하면 추가 설정이 표시됩니다.'=>'Additional settings appear after the board is created.',
			'무명게시판'=>'Untitled board',
			'textarea 사용'=>'Use textarea',
			'워드프레스 내장 에디터 사용'=>'Use WordPress editor',
			'썸머노트 에디터 사용'=>'Use Summernote editor',
			'TipTap 에디터 사용'=>'Use TipTap editor',
			'Editor.js 에디터 사용'=>'Use Editor.js editor',
			'최대 첨부파일 개수'=>'Maximum attachments',
			'없음'=>'None',
			'게시글당 최대 첨부파일 개수를 정합니다.'=>'Set the maximum number of attachments per post.',
			'비활성'=>'Inactive',
			'REST API 키'=>'REST API key',
			'JavaScript 키'=>'JavaScript key',
			'API 키'=>'API key',
			'서비스 키'=>'Service key',
			'상점아이디(MID)'=>'Merchant ID (MID)',
			'가맹점 식별코드'=>'Merchant identifier',
			'PG: KG이니시스'=>'PG: KG Inicis',
			'PG: 나이스페이'=>'PG: NICE Pay',
			'PG: 포트원(아임포트)'=>'PG: PortOne (Iamport)',
			'퀄리티'=>'quality',
			'코스모스팜 회원관리'=>'Cosmosfarm Members',
			'KBoard 인사이드 상담 스킨'=>'KBoard Inside Consultation Skin',
			'코스모스팜 바로구매 for 우커머스'=>'Cosmosfarm Buy Now for WooCommerce',
			'코스모스팜 페이 for 우커머스 (PG 가입비 무료 이벤트)'=>'Cosmosfarm Pay for WooCommerce',
			'코스모스팜 포인트 결제 for 우커머스'=>'Cosmosfarm Points for WooCommerce',
			'코스모스팜 심플 팝업'=>'Cosmosfarm Simple Popup',
			'코스모스팜 플로팅 메뉴'=>'Cosmosfarm Floating Menu',
		];
		uksort($translations,static function($left,$right){
			return strlen($right)<=>strlen($left);
		});
	}
	$output=preg_replace_callback('/(?<=>)([^<]+)(?=<)/u',static function($match) use ($translations){
		$fragment=$match[1];
		$leading=strspn($fragment," \t\r\n");
		$trailing=strspn(strrev($fragment)," \t\r\n");
		$core=trim($fragment);
		if($core!=='' && isset($translations[$core])){
			return substr($fragment,0,$leading).$translations[$core].($trailing?substr($fragment,-$trailing):'');
		}
		$long=[];
		foreach($translations as $source=>$translated){
			if(mb_strlen($source)>=4)$long[$source]=$translated;
		}
		return strtr($fragment,$long);
	},$buffer);
	$output=preg_replace_callback('/\b(title|alt|placeholder)="([^"]+)"/u',static function($match) use ($translations){
		$value=trim($match[2]);
		return $match[1].'="'.($translations[$value]??$match[2]).'"';
	},$output);
	$output=preg_replace_callback('/>(\d+)개(?=<)/u',static function($match){
		return '>'.$match[1].' '.($match[1]==='1'?'item':'items');
	},$output);
	$output=preg_replace_callback('/% \\(퀄리티\\)/u',static function(){
		return '% (quality)';
	},$output);
	return preg_replace_callback('/value="무명게시판 ([0-9-]+)"/u',static function($match){
		return 'value="Untitled board '.$match[1].'"';
	},$output);
}

function kboard_start_admin_translation(){
	$page=isset($_GET['page'])?sanitize_key(wp_unslash($_GET['page'])):'';
	if(is_admin() && str_starts_with($page,'kboard') && str_starts_with(determine_locale(),'en')){
		ob_start('kboard_translate_admin_output');
	}
}
add_action('admin_init','kboard_start_admin_translation',1);

/**
 * 테마 헤더에 정보 출력
 */
function kboard_get_header(){
	// SEO 시작
	include_once 'class/KBSeo.class.php';
	$seo = new KBSeo();
}
add_action('get_header', 'kboard_get_header', 999);

/**
 * KBoard 관리자 페이지 기능 실행
 */
function kboard_admin_init(){
	$page = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '';
	
	// 게시판 관리
	if($page == 'kboard_list' && (!isset($_GET['board_id']) || !$_GET['board_id'])){
		$wp_list_table = _get_list_table('WP_Posts_List_Table');
		if(isset($_POST['board_id']) && $wp_list_table->current_action() == 'reset_total'){
			set_time_limit(0);
			ini_set('memory_limit', '-1');
			foreach($_POST['board_id'] as $key=>$board_id){
				$board = new KBoard($board_id);
				$board->resetTotal();
			}
		}
		else if(isset($_POST['board_id']) && $wp_list_table->current_action() == 'truncate'){
			set_time_limit(0);
			ini_set('memory_limit', '-1');
			foreach($_POST['board_id'] as $key=>$board_id){
				$board = new KBoard($board_id);
				$board->truncate();
			}
		}
		else if(isset($_POST['board_id']) && $wp_list_table->current_action() == 'delete'){
			set_time_limit(0);
			ini_set('memory_limit', '-1');
			foreach($_POST['board_id'] as $key=>$board_id){
				$board = new KBoard($board_id);
				$board->delete();
			}
		}
	}
	
	// 관리자 컨트롤러 시작
	include_once KBOARD_DIR_PATH . '/class/KBAdminController.class.php';
	new KBAdminController();
	
	// 사용자 프로필 필드 추가
	include_once KBOARD_DIR_PATH . '/class/KBUserProfileFields.class.php';
	new KBUserProfileFields();
	
	// 스토어 연동 액세스 토큰 설정
	if($page == 'kboard_store' && isset($_GET['access_token']) && $_GET['access_token']){
		$_COOKIE['kboard_access_token'] = sanitize_text_field($_GET['access_token']);
		setcookie('kboard_access_token', $_COOKIE['kboard_access_token'], 0, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true);
	}
}
add_action('admin_init', 'kboard_admin_init');

/**
 * 글쓰기 에디터에 미디어 추가하기 버튼을 추가한다.
 * @param string $editor_id
 */
function kboard_editor_button($editor_id){
	echo ' <button type="button" class="button" onclick="kboard_editor_open_media()">'.__('KBoard Add Media', 'kboard').'</button> ';
}

/**
 * 글쓰기 에디터에 미디어 버튼을 등록한다.
 * @param array $buttons
 * @return string
 */
function kboard_register_media_button($buttons){
	array_push($buttons, 'kboard_media');
	return $buttons;
}

/**
 * 글쓰기 에디터에 미디어 버튼을 추가한다.
 * @param array $plugin_array
 * @return array
 */
function kboard_add_media_button($plugin_array){
	if(!is_admin() || kboard_view_iframe()){
		$plugin_array['kboard_media_button_script'] = plugins_url('/template/js/editor_media_button.js', __FILE__);
	}
	return $plugin_array;
}

/**
 * 플러그인 페이지에 링크 추가
 * @param array $links
 * @return array
 */
function kboard_settings_link($links){
	return array_merge($links, array('kboard-new'=>'<a href="'.admin_url('admin.php?page=kboard_new').'">'.__('New Forum', 'kboard').'</a>'));
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'kboard_settings_link');

/**
 * 워드프레스 관리자 웰컴 패널에 KBoard 패널을 추가한다.
 */
function kboard_welcome_panel(){
	echo '<script>jQuery(document).ready(function(){jQuery("div.welcome-panel-content").eq(0).hide();});</script>';
	include_once 'pages/welcome.php';
}
add_action('welcome_panel', 'kboard_welcome_panel');

/**
 * 워드프레스 관리자 메뉴에 KBoard 추가
 */
function kboard_settings_menu(){
	global $wpdb, $_wp_last_object_menu;
	
	// KBoard 메뉴 등록
	$_wp_last_object_menu++;
	add_menu_page(__(KBOARD_PAGE_TITLE, 'kboard'), 'KBoard', 'manage_kboard', 'kboard_dashboard', 'kboard_dashboard', plugins_url('kboard/images/icon.png'), $_wp_last_object_menu);
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('대시보드', 'kboard'), 'manage_kboard', 'kboard_dashboard');
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('게시판 목록 및 관리', 'kboard'), 'manage_kboard', 'kboard_list', 'kboard_list');
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('게시판 생성', 'kboard'), 'manage_kboard', 'kboard_new', 'kboard_new');
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('최신글 모아보기', 'kboard'), 'manage_kboard', 'kboard_latestview', 'kboard_latestview');
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('최신글 모아보기 생성', 'kboard'), 'manage_kboard', 'kboard_latestview_new', 'kboard_latestview_new');
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('백업 및 복구', 'kboard'), 'manage_kboard', 'kboard_backup', 'kboard_backup');
	$category_update_label=str_starts_with(determine_locale(),'en')?'Change categories':__('카테고리 변경', 'kboard');
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), $category_update_label, 'manage_kboard', 'kboard_category_update', 'kboard_category_update');

	if(KBOARD_CONNECT_COSMOSFARM){
		add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('업데이트', 'kboard'), 'manage_kboard', 'kboard_updates', 'kboard_updates');
		
		// 스토어 메뉴 등록
		$_wp_last_object_menu++;
		add_menu_page(__('스토어', 'kboard'), __('스토어', 'kboard'), 'manage_kboard', 'kboard_store', 'kboard_store', plugins_url('kboard/images/icon.png'), $_wp_last_object_menu);
		add_submenu_page('kboard_store', __('스토어', 'kboard'), __('스토어', 'kboard'), 'manage_kboard', 'kboard_store');
		add_submenu_page('kboard_store', __('Partners', 'kboard'), __('Partners', 'kboard'), 'manage_kboard', 'kboard_store_partners', 'kboard_store_partners');
	}
	
	add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), __('전체 게시글', 'kboard'), 'manage_kboard', 'kboard_content_list', 'kboard_content_list');
	
	// 댓글 플러그인 활성화면 댓글 리스트 페이지를 보여준다.
	if(defined('KBOARD_COMMNETS_VERSION') && version_compare(KBOARD_COMMNETS_VERSION, '1.3', '>=') && version_compare(KBOARD_COMMNETS_VERSION, '3.3', '<')){
		add_submenu_page('kboard_dashboard', __(KBOARD_COMMENTS_PAGE_TITLE, 'kboard-comments'), __('전체 댓글', 'kboard'), 'administrator', 'kboard_comments_list', 'kboard_comments_list');
	}
	else if(defined('KBOARD_COMMNETS_VERSION') && version_compare(KBOARD_COMMNETS_VERSION, '3.3', '>=')){
		kboard_comments_settings_menu();
	}
	
	// 메뉴 액션 실행
	do_action('kboard_admin_menu');
	
	$result = $wpdb->get_results("SELECT `meta`.`board_id`, `setting`.`board_name` FROM `{$wpdb->prefix}kboard_board_meta` AS `meta` LEFT JOIN `{$wpdb->prefix}kboard_board_setting` AS `setting` ON `meta`.`board_id`=`setting`.`uid` WHERE `meta`.`key`='add_menu_page'");
	foreach($result as $row){
		add_submenu_page('kboard_dashboard', __(KBOARD_PAGE_TITLE, 'kboard'), $row->board_name, 'manage_kboard', "kboard_admin_view_{$row->board_id}", 'kboard_admin_view');
	}
}
add_action('admin_menu', 'kboard_settings_menu');

/**
 * 스토어 상품 리스트 페이지
 */
function kboard_store(){
	KBStore::productsList();
}

/**
 * 파트너 페이지
 */
function kboard_store_partners(){
	$store_partners_list = get_transient('kboard_store_partners_list');
	
	if(!$store_partners_list){
		$response = wp_remote_get('http://updates.wp-kboard.com/v1/AUTH_3529e134-c9d7-4172-8338-f64309faa5e5/kboard/partners.json');
		
		if(!is_wp_error($response) && isset($response['body']) && $response['body']){
			$store_partners_list = json_decode($response['body']);
		}
		else{
			$store_partners_list = array();
		}
		
		set_transient('kboard_store_partners_list', $store_partners_list, 60*60);
	}
	
	include_once 'pages/kboard_store_partners.php';
}

/**
 * 게시판 대시보드 페이지
 */
function kboard_dashboard(){
	include_once 'pages/kboard_dashboard.php';
}

/**
 * 게시판 목록 페이지
 */
function kboard_list(){
	if(isset($_GET['board_id']) && $_GET['board_id']){
		kboard_setting();
	}
	else{
		include_once 'class/KBoardListTable.class.php';
		$table = new KBoardListTable();
		/*
		 if(isset($_POST['board_id']) && $table->current_action() == 'delete'){
		 foreach($_POST['board_id'] as $key=>$value){
		 $table->board->delete($value);
		 }
		 }
		 */
		$table->prepare_items();
		include_once 'pages/kboard_list.php';
	}
}

/**
 * 새로운 게시판 생성
 */
function kboard_new(){
	$board = new KBoard();
	$meta = $board->meta;
	$skin = KBoardSkin::getInstance();
	if(defined('KBOARD_COMMNETS_VERSION')){
		include_once WP_CONTENT_DIR.'/plugins/kboard-comments/class/KBCommentSkin.class.php';
		$comment_skin = KBCommentSkin::getInstance();
	}
	wp_enqueue_script('jquery-ui-datepicker');
	wp_enqueue_script('jquery-timepicker');
	wp_enqueue_style('jquery-flick-style');
	wp_enqueue_style('jquery-timepicker');
	wp_enqueue_script('nested-sortable');
	wp_enqueue_script('kboard-setting-script');
	include_once 'pages/kboard_setting.php';
}

/**
 * 게시판 목록 페이지
 */
function kboard_setting(){
	$board_id = isset($_GET['board_id'])?$_GET['board_id']:'';
	$board = new KBoard($board_id);
	$meta = $board->meta;
	$skin = KBoardSkin::getInstance();
	if(defined('KBOARD_COMMNETS_VERSION')){
		include_once WP_CONTENT_DIR.'/plugins/kboard-comments/class/KBCommentSkin.class.php';
		$comment_skin = KBCommentSkin::getInstance();
	}
	wp_enqueue_script('jquery-ui-datepicker');
	wp_enqueue_script('jquery-timepicker');
	wp_enqueue_style('jquery-flick-style');
	wp_enqueue_style('jquery-timepicker');
	wp_enqueue_script('nested-sortable');
	wp_enqueue_script('kboard-setting-script');
	include_once 'pages/kboard_setting.php';
}

/**
 * 최신글 모아보기
 */
function kboard_latestview(){
	if(isset($_GET['latestview_uid']) && $_GET['latestview_uid']){
		$skin = KBoardSkin::getInstance();
		$latestview = new KBLatestview();
		$latestview->initWithUID($_GET['latestview_uid']);
		$linked_board = $latestview->getLinkedBoard();
		$board_list = new KBoardList();
		include_once 'pages/kboard_latestview_setting.php';
	}
	else{
		include_once 'class/KBLatestviewListTable.class.php';
		$table = new KBLatestviewListTable();
		if(isset($_POST['latestview_uid']) && $table->current_action() == 'delete'){
			$latestview = new KBLatestview();
			foreach($_POST['latestview_uid'] as $key=>$latestview_uid){
				$latestview->initWithUID($latestview_uid);
				$latestview->delete();
			}
		}
		$table->prepare_items();
		include_once 'pages/kboard_latestview.php';
	}
}

/**
 * 최신글 모아보기 생성
 */
function kboard_latestview_new(){
	$skin = KBoardSkin::getInstance();
	$latestview = new KBLatestview();
	$linked_board = $latestview->getLinkedBoard();
	$board_list = new KBoardList();
	include_once 'pages/kboard_latestview_setting.php';
}

/**
 * 게시판 백업 및 복구 페이지
 */
function kboard_backup(){
	include_once 'pages/kboard_backup.php';
}

/**
 * 카테고리 변경 페이지
 */
function kboard_category_update(){
	$list = new KBoardList();
	$list->initWithKeyword();
	$board_list = $list->resource;
	include_once 'pages/kboard_category_update.php';
}

/**
 * 플러그인 업데이트 페이지
 */
function kboard_updates(){
	$action = isset($_GET['action'])?kboard_htmlclear($_GET['action']):'';
	$download_url = isset($_GET['download_url'])?kboard_htmlclear($_GET['download_url']):'';
	$download_version = isset($_GET['download_version'])?kboard_htmlclear($_GET['download_version']):'';
	$form_url = add_query_arg(array(
		'page'             => 'kboard_updates',
		'action'           => $action,
		'download_url'     => $download_url,
		'download_version' => $download_version
	), admin_url('admin.php'));
	$form_url = wp_nonce_url($form_url, 'kboard_updates');
	
	$upgrader = KBUpgrader::getInstance();
	
	if($action == 'kboard'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_PLUGINS)) exit;
		
		echo "<h1>KBoard 게시판 플러그인 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->getKBoard();
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_PLUGINS);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>KBoard 게시판 플러그인 설치가 완료 되었습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('admin.php?page=kboard_updates') . "\" class=\"button\">업데이트 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	else if($action == 'kboard-noskins'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_PLUGINS)) exit;
		
		echo "<h1>KBoard 게시판 플러그인 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->getKBoardNoSkins();
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_PLUGINS);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>KBoard 게시판 플러그인 설치가 완료 되었습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('admin.php?page=kboard_updates') . "\" class=\"button\">업데이트 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	else if($action == 'comments'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_PLUGINS)) exit;
		
		echo "<h1>KBoard 댓글 플러그인 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->getComments();
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_PLUGINS);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>KBoard 댓글 플러그인 설치가 완료 되었습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('admin.php?page=kboard_updates') . "\" class=\"button\">업데이트 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	else if($action == 'comments-noskins'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_PLUGINS)) exit;
		
		echo "<h1>KBoard 댓글 플러그인 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->getCommentsNoSkins();
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_PLUGINS);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>KBoard 댓글 플러그인 설치가 완료 되었습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('admin.php?page=kboard_updates') . "\" class=\"button\">업데이트 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	else if($action == 'plugin'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_PLUGINS)) exit;
		
		echo "<h1>플러그인 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->download($download_url, $download_version, KBStore::getAccessToken());
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_PLUGINS);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>플러그인 설치가 완료 되었습니다. 플러그인을 활성화해주세요.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('plugins.php') . "\" class=\"button\">플러그인 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	else if($action == 'theme'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_THEMES)) exit;
		
		echo "<h1>테마 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->download($download_url, $download_version, KBStore::getAccessToken());
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_THEMES);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>테마 설치가 완료 되었습니다. 테마를 선택해주세요.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('themes.php') . "\" class=\"button\">테마 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	else if($action == 'kboard-skin'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_KBOARD_SKIN)) exit;
		
		echo "<h1>KBoard 게시판 스킨 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->download($download_url, $download_version, KBStore::getAccessToken());
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_KBOARD_SKIN);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>게시판 스킨 설치가 완료 되었습니다. <code>KBoard -&gt; 게시판 목록 -&gt; 게시판 선택 -&gt; 게시판 관리</code> 페이지에서 스킨을 선택해주세요.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('admin.php?page=kboard_store') . "\" class=\"button\">스토어 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	else if($action == 'comments-skin'){
		if(!$upgrader->credentials($form_url, WP_CONTENT_DIR . KBUpgrader::$TYPE_COMMENTS_SKIN)) exit;
		
		echo "<h1>KBoard 댓글 스킨 설치</h1>";
		@ob_flush();
		@flush();
		
		echo "<p>다운로드 중입니다. 기다려주세요.</p>";
		@ob_flush();
		@flush();
		
		$download_file = $upgrader->download($download_url, $download_version, KBStore::getAccessToken());
		echo "<p>다운로드를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		$install_result = $upgrader->install($download_file, KBUpgrader::$TYPE_COMMENTS_SKIN);
		echo "<p>설치를 완료했습니다.</p>";
		@ob_flush();
		@flush();
		
		echo "<p>댓글 스킨 설치가 완료 되었습니다. <code>KBoard -&gt; 게시판 목록 -&gt; 게시판 선택 -&gt; 게시판 관리</code> 페이지에서 스킨을 선택해주세요.</p>";
		@ob_flush();
		@flush();
		
		echo "<p><a href=\"" . admin_url('admin.php?page=kboard_store') . "\" class=\"button\">스토어 메뉴로 이동</a></p>";
		@ob_flush();
		@flush();
	}
	
	if(!$action){
		$upgrader->flush();
		$version = $upgrader->getLatestVersion();
		include_once 'pages/kboard_updates.php';
	}
}

/**
 * 전체 게시글 리스트
 */
function kboard_content_list(){
	include_once 'class/KBContentListTable.class.php';
	$table = new KBContentListTable();
	if(isset($_POST['uid'])){
		$action = $table->current_action();
		$content = new KBContent();
		if($action == 'delete'){
			foreach($_POST['uid'] as $key=>$value){
				$content->initWithUID($value);
				$content->remove();
			}
		}
		else if($action == 'trash'){
			foreach($_POST['uid'] as $key=>$value){
				$content->initWithUID($value);
				$content->status = 'trash';
				$content->updateContent();
			}
		}
		else if($action == 'published'){
			foreach($_POST['uid'] as $key=>$value){
				$content->initWithUID($value);
				$content->status = '';
				$content->updateContent();
			}
		}
	}
	$table->prepare_items();
	wp_enqueue_style('jquery-flick-style', KBOARD_URL_PATH.'/template/css/jquery-ui.css', array(), '1.12.1');
	wp_enqueue_style('jquery-timepicker', KBOARD_URL_PATH.'/template/css/jquery.timepicker.css', array(), KBOARD_VERSION);
	include_once 'pages/kboard_content_list.php';
}

/**
 * 관리자 페이지에서 게시판 보기
 */
function kboard_admin_view(){
	$screen = get_current_screen();
	$board_id = intval(str_replace('kboard_page_kboard_admin_view_', '', $screen->id));
	$board = new KBoard($board_id);
	include_once 'pages/kboard_admin_view.php';
}

/**
 * 멀티사이트 게시판 DB 테이블 변경
 */
function kboard_switch_to_blog($args=array()){
	if(isset($args['blog']) && $args['blog']){
		switch_to_blog($args['blog']);
	}
	else if(isset($_SESSION['kboard_switch_to_blog']) && $_SESSION['kboard_switch_to_blog']){
		switch_to_blog($_SESSION['kboard_switch_to_blog']);
	}
}
add_action('kboard_switch_to_blog', 'kboard_switch_to_blog', 0, 1);

/**
 * 멀티사이트 게시판 DB 테이블 복구
 */
function kboard_restore_current_blog($args=array()){
	if(isset($args['blog']) && $args['blog']){
		restore_current_blog();
	}
	else if(isset($_SESSION['kboard_switch_to_blog']) && $_SESSION['kboard_switch_to_blog']){
		restore_current_blog();
	}
}
add_action('kboard_restore_current_blog', 'kboard_restore_current_blog', 9999, 1);

/**
 * 게시판 생성 숏코드 [kboard]
 * @param array $args
 * @return string
 */
function kboard_builder($args){
	if(!isset($args['id']) || !$args['id']) return 'KBoard 알림 :: id=null, 아이디값은 필수입니다.';
	
	if(isset($args['blog']) && $args['blog']){
		$_SESSION['kboard_switch_to_blog'] = $args['blog'];
		do_action('kboard_switch_to_blog', $args);
	}
	else{
		$_SESSION['kboard_switch_to_blog'] = '';
	}
	
	$board = new KBoard();
	$board->setID($args['id']);
	
	if($board->id){
		$builder = new KBoardBuilder($board->id);
		$builder->board = $board;
		$builder->setSkin($board->skin);
		if(wp_is_mobile() && $board->meta->mobile_page_rpp){
			$builder->setRpp($board->meta->mobile_page_rpp);
		}
		else{
			$builder->setRpp($board->page_rpp);
		}
		
		if(isset($args['mod']) && $args['mod']){
			if(!kboard_mod()){
				$builder->setMOD($args['mod']);
			}
		}
		
		if(isset($args['category1']) && $args['category1']){
			$builder->category1 = $args['category1'];
		}
		if(isset($args['category2']) && $args['category2']){
			$builder->category2 = $args['category2'];
		}
		if(isset($args['category3']) && $args['category3']){
			$builder->category3 = $args['category3'];
		}
		if(isset($args['category4']) && $args['category4']){
			$builder->category4 = $args['category4'];
		}
		if(isset($args['category5']) && $args['category5']){
			$builder->category5 = $args['category5'];
		}
		
		$kboard = $builder->create();
		
		if(isset($args['blog']) && $args['blog']){
			do_action('kboard_restore_current_blog', $args);
		}
		
		return $kboard;
	}
	else{
		if(isset($args['blog']) && $args['blog']){
			do_action('kboard_restore_current_blog', $args);
		}
		
		return 'KBoard 알림 :: id='.$args['id'].', 생성되지 않은 게시판입니다.';
	}
}
add_shortcode('kboard', 'kboard_builder');

/**
 * 선택된 페이지에 자동으로 게시판 생성
 * @param string $content
 * @return string
 */
function kboard_auto_builder($content){
	global $post, $wpdb;
	if(isset($post->ID) && is_page($post->ID) && !post_password_required()){
		$board_id = $wpdb->get_var("SELECT `board_id` FROM `{$wpdb->prefix}kboard_board_meta` WHERE `key`='auto_page' AND `value`='$post->ID'");
		if($board_id) return $content . kboard_builder(array('id'=>$board_id));
	}
	return $content;
}
add_filter('the_content', 'kboard_auto_builder');

/**
 * 최신글 생성 숏코드 [kboard_latest]
 * @param array $args
 * @return string
 */
function kboard_latest_shortcode($args){
	if(!isset($args['id']) || !$args['id']) return 'KBoard 알림 :: id=null, 아이디값은 필수입니다.';
	if(!isset($args['url']) || !$args['url']) return 'KBoard 알림 :: url=null, 페이지 주소는 필수입니다.';
	if(!isset($args['rpp']) || !$args['rpp']) $args['rpp'] = 5;
	if(!isset($args['mobile_rpp']) || !$args['mobile_rpp']) $args['mobile_rpp'] = $args['rpp'];
	
	if(isset($args['blog']) && $args['blog']){
		do_action('kboard_switch_to_blog', $args);
	}
	
	$board = new KBoard();
	$board->setID($args['id']);
	
	if(isset($args['private']) && $args['private'] == 'true'){
		$board->setPrivate();
	}
	
	if($board->id){
		$empty_list_message = isset($args['empty_list_message']) ? trim($args['empty_list_message']) : '';
		if(!$board->getListTotal() && $empty_list_message){
			return sprintf('<div class="kboard-latest-empty-list-message">%s</div>', $empty_list_message);
		}
		
		$builder = new KBoardBuilder($board->id, true);
		$builder->board = $board;
		$builder->setSkin($board->skin);
		
		if(wp_is_mobile()){
			$builder->setRpp($args['mobile_rpp']);
		}
		else{
			$builder->setRpp($args['rpp']);
		}
		$builder->setURL($args['url']);
		
		if(isset($args['sort']) && $args['sort']){
			if(strpos($args['sort'], '|') !== false){
				$sort = explode('|', $args['sort']);
				$args['sort'] = reset($sort);
			}
			$builder->setSorting($args['sort']);
		}
		
		if(isset($args['category1']) && $args['category1']){
			$builder->category1 = $args['category1'];
		}
		else{
			$builder->category1 = '';
		}
		
		if(isset($args['category2']) && $args['category2']){
			$builder->category2 = $args['category2'];
		}
		else{
			$builder->category2 = '';
		}
		
		if(isset($args['category3']) && $args['category3']){
			$builder->category3 = $args['category3'];
		}
		else{
			$builder->category3 = '';
		}
		
		if(isset($args['category4']) && $args['category4']){
			$builder->category4 = $args['category4'];
		}
		else{
			$builder->category4 = '';
		}
		
		if(isset($args['category5']) && $args['category5']){
			$builder->category5 = $args['category5'];
		}
		else{
			$builder->category5 = '';
		}
		
		$with_notice = true;
		if(isset($args['with_notice']) && $args['with_notice'] == 'false'){
			$with_notice = false;
		}
		
		if(isset($args['dayofweek']) && $args['dayofweek']){
			if(strpos($args['dayofweek'], '|') !== false){
				$dayofweek = explode('|', $args['dayofweek']);
				$args['dayofweek'] = reset($dayofweek);
			}
			$builder->setDayOfWeek($args['dayofweek']);
		}
		
		if(isset($args['within_days']) && $args['within_days']){
			$within_days = intval($args['within_days']);
			$builder->setWithinDays($within_days);
		}
		
		if(isset($args['random']) && $args['random'] == 'true'){
			$builder->setRandom(true);
		}
		
		if(isset($args['sort_random']) && $args['sort_random'] == 'true'){
			$builder->setSortRandom(true);
		}
		
		$args['type'] = 'latest';
		$latest = $builder->createLatest($with_notice, $args);
		
		if(isset($args['blog']) && $args['blog']){
			do_action('kboard_restore_current_blog', $args);
		}
		
		return $latest;
	}
	else{
		if(isset($args['blog']) && $args['blog']){
			do_action('kboard_restore_current_blog', $args);
		}
		
		return 'KBoard 알림 :: id='.$args['id'].', 생성되지 않은 게시판입니다.';
	}
}
add_shortcode('kboard_latest', 'kboard_latest_shortcode');

/**
 * 최신글 모아보기 생성 숏코드 [kboard_latestview]
 * @param array $args
 * @return string
 */
function kboard_latestview_shortcode($args){
	if(!isset($args['id']) || !$args['id']) return 'KBoard 알림 :: id=null, 아이디값은 필수입니다.';
	
	if(isset($args['blog']) && $args['blog']){
		do_action('kboard_switch_to_blog', $args);
	}
	
	$latestview = new KBLatestview($args['id']);
	
	if($latestview->uid){
		$count = 0;
		foreach($latestview->getLinkedBoard() as $board_id){
			$board = new Kboard($board_id);
			$count += $board->getListTotal();
		}
		
		$empty_list_message = isset($args['empty_list_message']) ? trim($args['empty_list_message']) : '';
		if(!$count && $empty_list_message){
			return sprintf('<div class="kboard-latest-empty-list-message">%s</div>', $empty_list_message);
		}
		
		$builder = new KBoardBuilder($latestview->getLinkedBoard(), true);
		$builder->board = new KBoard();
		$builder->setSkin($latestview->skin);
		
		if(wp_is_mobile()){
			$builder->setRpp($latestview->mobile_rpp);
		}
		else{
			$builder->setRpp($latestview->rpp);
		}
		$builder->setSorting($latestview->sort);
		
		if(isset($args['category1']) && $args['category1']){
			$builder->category1 = $args['category1'];
		}
		else{
			$builder->category1 = '';
		}
		
		if(isset($args['category2']) && $args['category2']){
			$builder->category2 = $args['category2'];
		}
		else{
			$builder->category2 = '';
		}
		
		if(isset($args['category3']) && $args['category3']){
			$builder->category3 = $args['category3'];
		}
		else{
			$builder->category3 = '';
		}
		
		if(isset($args['category4']) && $args['category4']){
			$builder->category4 = $args['category4'];
		}
		else{
			$builder->category4 = '';
		}
		
		if(isset($args['category5']) && $args['category5']){
			$builder->category5 = $args['category5'];
		}
		else{
			$builder->category5 = '';
		}
		
		$with_notice = true;
		if(isset($args['with_notice']) && $args['with_notice'] == 'false'){
			$with_notice = false;
		}
		
		if(isset($args['dayofweek']) && $args['dayofweek']){
			if(strpos($args['dayofweek'], '|') !== false){
				$dayofweek = explode('|', $args['dayofweek']);
				$args['dayofweek'] = reset($dayofweek);
			}
			$builder->setDayOfWeek($args['dayofweek']);
		}
		
		if(isset($args['within_days']) && $args['within_days']){
			$within_days = intval($args['within_days']);
			$builder->setWithinDays($within_days);
		}
		
		if(isset($args['random']) && $args['random'] == 'true'){
			$builder->setRandom(true);
		}
		
		$args['type'] = 'latestview';
		$latest = $builder->createLatest($with_notice, $args);
		
		if(isset($args['blog']) && $args['blog']){
			do_action('kboard_restore_current_blog', $args);
		}
		
		return $latest;
	}
	else{
		if(isset($args['blog']) && $args['blog']){
			do_action('kboard_restore_current_blog', $args);
		}
		
		return 'KBoard 알림 :: id='.$args['id'].', 생성되지 않은 최신글 뷰 입니다.';
	}
}
add_shortcode('kboard_latestview', 'kboard_latestview_shortcode');

/**
 * 회원 본인의 글만 표시하는 숏코드 [kboard_my_list]
 * @param array $args
 * @return string
 */
function kboard_my_list_shortcode($args){
	global $wpdb;
	
	$user_id = get_current_user_id();
	
	if(!$user_id){
		return sprintf('<div class="kboard-my-list-login-message" style="margin: 20px 0; font-size: 16px;"><p>화면을 보시려면 <a href="%s" title="로그인">로그인</a> 해주세요.</p></div>', esc_url(wp_login_url($_SERVER['REQUEST_URI'])));
	}
	
	if(isset($args['blog']) && $args['blog']){
		do_action('kboard_switch_to_blog', $args);
	}
	
	$where = array();
	$where[] = "`member_uid`='{$user_id}'";
	
	$where = implode(' AND ', $where);
	
	$results = $wpdb->get_results("SELECT * FROM `{$wpdb->prefix}kboard_board_content` WHERE {$where} ORDER BY `date` DESC LIMIT 100");
	
	$empty_list_message = isset($args['empty_list_message']) ? trim($args['empty_list_message']) : '';
	if(!$results && $empty_list_message){
		return sprintf('<div class="kboard-my-list-empty-message" style="margin: 20px 0; font-size: 16px;">%s</div>', $empty_list_message);
	}
	
	$url = new KBUrl();
	$url->is_latest = true;
	
	?>
	<div class="kboard-my-list" style="margin: 20px 0; font-size: 16px;">
		<ul>
			<?php
			foreach($results as $item):
				$content = new KBContent();
				$content->initWithUID($item->uid);
				?>
				<li><span class="board-name">[<?php echo esc_html($content->getBoard()->getTitle())?>]</span> <a class="content-title" href="<?php echo esc_url($url->getDocumentRedirect($content->uid))?>"><?php echo esc_html($content->getTitle())?></a> <span class="content-date" style="color:gray">(<?php echo $content->getDate()?>)</span></li>
			<?php endforeach?>
		</ul>
	</div>
	<?php
	
	if(isset($args['blog']) && $args['blog']){
		do_action('kboard_restore_current_blog', $args);
	}
}
add_shortcode('kboard_my_list', 'kboard_my_list_shortcode');

/**
 * 비동기 게시판 빌더 실행
 */
function kboard_ajax_builder(){
	check_ajax_referer('kboard_ajax_security', 'security');
	
	if(isset($_SESSION['kboard_board_id']) && $_SESSION['kboard_board_id']){
		$board_id = intval($_SESSION['kboard_board_id']);
	}
	
	if(isset($_REQUEST['board_id']) && $_REQUEST['board_id']){
		$board_id = intval($_REQUEST['board_id']);
	}
	
	$board = new KBoard();
	$board->setID($board_id);
	
	if($board->id){
		$builder = new KBoardBuilder($board->id);
		$builder->mod = 'list';
		$builder->board = $board;
		$builder->is_ajax = true;
		$builder->view_iframe = $board->meta->view_iframe;
		
		if(isset($_REQUEST['view_iframe'])){
			$builder->view_iframe = $_REQUEST['view_iframe'] ? '1' : '';
		}
		
		if(isset($_REQUEST['rpp']) && $_REQUEST['rpp']){
			$builder->setRpp($_REQUEST['rpp']);
		}
		else if(wp_is_mobile() && $board->meta->mobile_page_rpp){
			$builder->setRpp($board->meta->mobile_page_rpp);
		}
		else{
			$builder->setRpp($board->page_rpp);
		}
		
		if(isset($_REQUEST['sort']) && $_REQUEST['sort']){
			$sort = sanitize_key($_REQUEST['sort']);
			$builder->setSorting($sort);
		}
		
		if(isset($_REQUEST['base_url']) && $_REQUEST['base_url']){
			$builder->setURL($_REQUEST['base_url']);
		}
		else{
			$builder->setURL(wp_get_referer());
		}
		
		if(isset($_REQUEST['skin']) && $_REQUEST['skin']){
			$skin = sanitize_key($_REQUEST['skin']);
			$builder->setSkin($skin);
		}
		else{
			$builder->setSkin($board->skin);
		}
		
		$ajax_builder_type = 'array';
		if(isset($_REQUEST['ajax_builder_type']) && in_array($_REQUEST['ajax_builder_type'], array('array', 'html'))){
			$ajax_builder_type = $_REQUEST['ajax_builder_type'];
		}
		
		if($ajax_builder_type == 'array'){
			wp_send_json(array('result'=>'success', 'data'=>$builder->getListArray()));
		}
		else if($ajax_builder_type == 'html'){
			wp_send_json(array('result'=>'success', 'data'=>$builder->getListHTML()));
		}
	}
	
	wp_send_json(array('result'=>'error', 'message'=>__('You do not have permission.', 'kboard')));
}
add_action('wp_ajax_kboard_ajax_builder', 'kboard_ajax_builder');
add_action('wp_ajax_nopriv_kboard_ajax_builder', 'kboard_ajax_builder');

/**
 * 에디터 이미지 AJAX 업로드 (Editor.js 등에서 사용)
 */
function kboard_media_ajax_upload(){
	check_ajax_referer('kboard_ajax_security', 'security');

	global $wpdb;

	$board_id = intval(isset($_POST['board_id']) ? $_POST['board_id'] : 0);
	$media_group = kboard_htmlclear(isset($_POST['media_group']) ? $_POST['media_group'] : '');
	$content_uid = intval(isset($_POST['content_uid']) ? $_POST['content_uid'] : 0);

	$media = new KBContentMedia();
	$media->board_id = $board_id;
	$media->media_group = $media_group;
	$media->content_uid = $content_uid;

	if(!$media->hasPermission()){
		wp_send_json(array('success' => 0, 'message' => __('You do not have permission.', 'kboard')));
	}

	if(empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK){
		wp_send_json(array('success' => 0, 'message' => __('File upload failed.', 'kboard')));
	}

	$_FILES['kboard_media_file'] = $_FILES['image'];
	$media->upload();

	$row = $wpdb->get_row("SELECT `file_path` FROM `{$wpdb->prefix}kboard_meida` WHERE `media_group`='" . esc_sql($media_group) . "' ORDER BY `uid` DESC LIMIT 1");

	if($row && $row->file_path){
		wp_send_json(array('success' => 1, 'file' => array('url' => site_url($row->file_path))));
	}

	wp_send_json(array('success' => 0, 'message' => __('File upload failed.', 'kboard')));
}
add_action('wp_ajax_kboard_media_ajax_upload', 'kboard_media_ajax_upload');
add_action('wp_ajax_nopriv_kboard_media_ajax_upload', 'kboard_media_ajax_upload');

/**
 * 관리자 알림 출력
 */
function kboard_admin_notices(){
	if(KBOARD_CONNECT_COSMOSFARM && current_user_can('manage_kboard')){
		
		// 관리자 알림 시작
		include_once KBOARD_DIR_PATH . '/class/KBAdminNotices.class.php';
		
		if(!is_writable(WP_CONTENT_DIR . '/uploads')){
			echo KBAdminNotices::get_upload_folder_not_writable_message();
		}
		
		if(!get_option('kboard_updates_notify_disabled')){
			$upgrader = KBUpgrader::getInstance();
			$vsersion = $upgrader->getLatestVersion()->kboard;
			
			if(version_compare(KBOARD_VERSION, $vsersion, '<')){
				echo KBAdminNotices::get_kboard_update_notice_message_message($vsersion);
			}
		}
		
		$svg_scan_pending = get_option('kboard_svg_batch_scan_pending');
		if($svg_scan_pending == KBOARD_VERSION){
			echo '<div class="notice notice-warning"><p>';
			echo sprintf(
				__('KBoard SVG cleanup is required after this update. %s and run the SVG cleanup card once.', 'kboard'),
				'<a href="' . esc_url(KBOARD_DASHBOARD_PAGE) . '">' . esc_html__('Open the dashboard', 'kboard') . '</a>'
			);
			echo '</p></div>';
		}
	}
}

/**
 * 게시글 검색 인덱스를 동기화한다.
 */
function kboard_search_indexer_sync_content_list($content){
	if(isset($content->uid) && $content->uid){
		KBSearchIndexer::sync($content->uid);
	}
}
add_action('kboard_document_insert', array('KBSearchIndexer', 'sync'), 10, 1);
add_action('kboard_document_update', array('KBSearchIndexer', 'sync'), 10, 1);
add_action('kboard_document_delete', array('KBSearchIndexer', 'delete'), 10, 1);
add_action('kboard_content_list_update', 'kboard_search_indexer_sync_content_list', 10, 1);
add_action('admin_notices', 'kboard_admin_notices');

/**
 * 업데이트 후 1회 SVG 파일 정리 작업을 실행한다.
 */


/**
 * 스크립트와 스타일 파일 등록
 */
function kboard_style(){
	// KBoard 미디어 추가 스타일 속성 등록
	wp_enqueue_style('kboard-editor-media', KBOARD_URL_PATH . '/template/css/editor_media.css', array(), KBOARD_VERSION);
	
	// 활성화된 스킨의 style.css 등록
	$skin = KBoardSkin::getInstance();
	foreach($skin->getActiveList() as $skin_name){
		$style_path=$skin->dir($skin_name, 'style.css');
		$style_version=file_exists($style_path)?(string)filemtime($style_path):KBOARD_VERSION;
		wp_enqueue_style("kboard-skin-{$skin_name}", $skin->url($skin_name, 'style.css'), array(), $style_version);
	}
	
	wp_register_style('kboard-jquery-flick-style', KBOARD_URL_PATH . '/template/css/jquery-ui.css', array(), '1.12.1');
}
add_action('wp_enqueue_scripts', 'kboard_style', 999);
add_action('kboard_switch_to_blog', 'kboard_style');

/**
 * 스크립트와 스타일 파일 등록
 */
function kboard_scripts(){
	wp_enqueue_script('jquery');
	wp_enqueue_script('kboard-script', KBOARD_URL_PATH . '/template/js/script.js', array(), KBOARD_VERSION, true);
	
	// Tags Input 등록
	wp_register_style('tagsinput', KBOARD_URL_PATH . '/assets/tagsinput/jquery.tagsinput.css', array(), '1.3.3');
	wp_register_script('tagsinput', KBOARD_URL_PATH . '/assets/tagsinput/jquery.tagsinput.js', array('jquery'), '1.3.3');
	
	// Moment.js 등록
	wp_register_script('moment', KBOARD_URL_PATH . '/assets/moment/moment.js', array('jquery'), '2.17.1');
	
	// jQuery Date Range Picker Plugin 등록
	wp_register_style('daterangepicker', KBOARD_URL_PATH . '/assets/daterangepicker/daterangepicker.css', array(), '0.0.8');
	wp_register_script('daterangepicker', KBOARD_URL_PATH . '/assets/daterangepicker/jquery.daterangepicker.js', array('jquery', 'moment'), '0.0.8');
	
	// jQuery lightSlider 등록
	wp_register_style('lightslider', KBOARD_URL_PATH . '/assets/lightslider/css/lightslider.css', array(), '1.1.6');
	wp_register_script('lightslider', KBOARD_URL_PATH . '/assets/lightslider/js/lightslider.js', array('jquery'), '1.1.6');
	
	// 아임포트 등록
	wp_register_script('iamport-payment', 'https://cdn.iamport.kr/js/iamport.payment-1.1.7.js', array('jquery'), '1.1.7');
	
	// 구글 리캡차 등록
	wp_register_script('recaptcha', 'https://www.google.com/recaptcha/api.js');
	
	// Summernot 등록
	wp_register_style('summernote', KBOARD_URL_PATH . '/assets/summernote/summernote-lite.css', array(), '0.8.18');
	wp_register_script('summernote', KBOARD_URL_PATH . '/assets/summernote/summernote-lite.js', array('jquery'), '0.8.18', true);
	wp_register_script('summernote-ko-KR', KBOARD_URL_PATH . '/assets/summernote/lang/summernote-ko-KR.js', array('summernote'), '0.8.18', true);
	wp_register_script('summernote-ja-JP', KBOARD_URL_PATH . '/assets/summernote/lang/summernote-ja-JP.js', array('summernote'), '0.8.18', true);

	// 신규 에디터 스캐폴드 런타임 등록
	wp_register_script('kboard-editor-registry', KBOARD_URL_PATH . '/assets/editor-scaffold/kboard-editor-registry.js', array(), KBOARD_VERSION, true);
	wp_register_script('kboard-editor-tiptap-runtime', KBOARD_URL_PATH . '/assets/editor-scaffold/kboard-editor-tiptap-runtime.js', array(), KBOARD_VERSION, true);
	wp_register_script('kboard-editor-tiptap-adapter', KBOARD_URL_PATH . '/assets/editor-scaffold/adapters/tiptap-adapter.js', array('kboard-editor-registry', 'kboard-editor-tiptap-runtime'), KBOARD_VERSION, true);
	wp_register_script('kboard-editor-editorjs-adapter', KBOARD_URL_PATH . '/assets/editor-scaffold/adapters/editorjs-adapter.js', array('kboard-editor-registry', 'kboard-editorjs-core', 'kboard-editorjs-header', 'kboard-editorjs-list', 'kboard-editorjs-quote', 'kboard-editorjs-image', 'kboard-editorjs-delimiter', 'kboard-editorjs-code', 'kboard-editorjs-table', 'kboard-editorjs-warning'), KBOARD_VERSION, true);
	wp_register_script('kboard-editor-bootstrap', KBOARD_URL_PATH . '/assets/editor-scaffold/kboard-editor-bootstrap.js', array('kboard-editor-registry'), KBOARD_VERSION, true);
	wp_register_script('kboard-editorjs-core', 'https://cdn.jsdelivr.net/npm/@editorjs/editorjs@latest', array(), 'latest', true);
	wp_register_script('kboard-editorjs-header', 'https://cdn.jsdelivr.net/npm/@editorjs/header@latest', array('kboard-editorjs-core'), 'latest', true);
	wp_register_script('kboard-editorjs-list', 'https://cdn.jsdelivr.net/npm/@editorjs/list@latest', array('kboard-editorjs-core'), 'latest', true);
	wp_register_script('kboard-editorjs-quote', 'https://cdn.jsdelivr.net/npm/@editorjs/quote@latest', array('kboard-editorjs-core'), 'latest', true);
	wp_register_script('kboard-editorjs-image', 'https://cdn.jsdelivr.net/npm/@editorjs/image@latest', array('kboard-editorjs-core'), 'latest', true);
	wp_register_script('kboard-editorjs-delimiter', 'https://cdn.jsdelivr.net/npm/@editorjs/delimiter@latest', array('kboard-editorjs-core'), 'latest', true);
	wp_register_script('kboard-editorjs-code', 'https://cdn.jsdelivr.net/npm/@editorjs/code@latest', array('kboard-editorjs-core'), 'latest', true);
	wp_register_script('kboard-editorjs-table', 'https://cdn.jsdelivr.net/npm/@editorjs/table@latest', array('kboard-editorjs-core'), 'latest', true);
	wp_register_script('kboard-editorjs-warning', 'https://cdn.jsdelivr.net/npm/@editorjs/warning@latest', array('kboard-editorjs-core'), 'latest', true);
	
	// jQuery Timepicker 등록
	wp_register_style('jquery-timepicker', KBOARD_URL_PATH . '/template/css/jquery.timepicker.css', array(), '1.3.5');
	wp_register_script('jquery-timepicker', KBOARD_URL_PATH . '/template/js/jquery.timepicker.js', array('jquery'), '1.3.5');
	
	// PG 등록
	wp_register_script('kboard-builtin-pg', KBOARD_URL_PATH . '/template/js/pg.js', array(), KBOARD_VERSION, true);
	
	// 우편번호 주소 검색
	wp_enqueue_script('daum-postcode', '//t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js', array(), NULL, true);
	
	// 필드 관련 스크립트 등록
	wp_register_script('kboard-field-date', KBOARD_URL_PATH . '/template/js/field-date.js', array('jquery'), KBOARD_VERSION, true);
	wp_register_script('kboard-field-time', KBOARD_URL_PATH . '/template/js/field-time.js', array('jquery'), KBOARD_VERSION, true);
	wp_register_script('kboard-field-address', KBOARD_URL_PATH . '/template/js/field-address.js', array('jquery', 'daum-postcode'), KBOARD_VERSION, true);
	
	// 설정 등록
	$localize = array(
		'version' => KBOARD_VERSION,
		'home_url' => home_url('/', 'relative'),
		'site_url' => site_url('/', 'relative'),
		'post_url' => admin_url('admin-post.php'),
		'ajax_url' => admin_url('admin-ajax.php'),
		'plugin_url' => KBOARD_URL_PATH,
		'media_group' => kboard_media_group(),
		'view_iframe' => kboard_view_iframe(),
		'locale' => get_locale(),
		'ajax_security' => wp_create_nonce('kboard_ajax_security'),
	);
	$kboard_iamport_id = get_option('kboard_iamport_id');
	if($kboard_iamport_id){
		$localize['iamport_id'] = $kboard_iamport_id;
	}
	wp_localize_script('kboard-script', 'kboard_settings', apply_filters('kboard_settings', $localize));
	
	// 번역 등록
	$localize = array(
		'kboard_add_media' => __('KBoard Add Media', 'kboard'),
		'next' => __('Next', 'kboard'),
		'prev' => __('Prev', 'kboard'),
		'required' => __('%s is required.', 'kboard'),
		'please_enter_the_title' => __('Please enter the title.', 'kboard'),
		'please_enter_the_author' => __('Please enter the author.', 'kboard'),
		'please_enter_the_password' => __('Please enter the password.', 'kboard'),
		'please_enter_the_CAPTCHA' => __('Please enter the CAPTCHA.', 'kboard'),
		'please_enter_the_name' => __('Please enter the name.', 'kboard'),
		'please_enter_the_email' => __('Please enter the email.', 'kboard'),
		'you_have_already_voted' => __('You have already voted.', 'kboard'),
		'please_wait' => __('Please wait.', 'kboard'),
		'newest' => __('Newest', 'kboard'),
		'best' => __('Best', 'kboard'),
		'updated' => __('Updated', 'kboard'),
		'viewed' => __('Viewed', 'kboard'),
		'yes' => __('Yes', 'kboard'),
		'no' => __('No', 'kboard'),
		'did_it_help' => __('Did it help?', 'kboard'),
		'hashtag' => __('Hashtag', 'kboard'),
		'tag' => __('Tag', 'kboard'),
		'add_a_tag' => __('Add a Tag', 'kboard'),
		'removing_tag' => __('Removing tag', 'kboard'),
		'changes_you_made_may_not_be_saved' => __('Changes you made may not be saved.', 'kboard'),
		'name' => __('Name', 'kboard'),
		'email' => __('Email', 'kboard'),
		'address' => __('Address', 'kboard'),
		'address_2' => __('Address 2', 'kboard'),
		'postcode' => __('Postcode', 'kboard'),
		'phone_number' => __('Phone number', 'kboard'),
		'mobile_phone' => __('Mobile phone', 'kboard'),
		'phone' => __('Phone', 'kboard'),
		'company_name' => __('Company name', 'kboard'),
		'vat_number' => __('VAT number', 'kboard'),
		'bank_account' => __('Bank account', 'kboard'),
		'name_of_deposit' => __('Name of deposit', 'kboard'),
		'find' => __('Find', 'kboard'),
		'rate' => __('Rate', 'kboard'),
		'ratings' => __('Ratings', 'kboard'),
		'waiting' => __('Waiting', 'kboard'),
		'complete' => __('Complete', 'kboard'),
		'question' => __('Question', 'kboard'),
		'answer' => __('Answer', 'kboard'),
		'notify_me_of_new_comments_via_email' => __('Notify me of new comments via email', 'kboard'),
		'ask_question' => __('Ask Question', 'kboard'),
		'categories' => __('Categories', 'kboard'),
		'pages' => __('Pages', 'kboard'),
		'all_products' => __('All Products', 'kboard'),
		'your_orders' => __('Your Orders', 'kboard'),
		'your_sales' => __('Your Sales', 'kboard'),
		'my_orders' => __('My Orders', 'kboard'),
		'my_sales' => __('My Sales', 'kboard'),
		'new_product' => __('New Product', 'kboard'),
		'edit_product' => __('Edit Product', 'kboard'),
		'delete_product' => __('Delete Product', 'kboard'),
		'seller' => __('Seller', 'kboard'),
		'period' => __('Period', 'kboard'),
		'period_of_use' => __('Period of use', 'kboard'),
		'last_updated' => __('Last updated', 'kboard'),
		'list_price' => __('List price', 'kboard'),
		'price' => __('Price', 'kboard'),
		'total_price' => __('Total price', 'kboard'),
		'amount' => __('Amount', 'kboard'),
		'quantity' => __('Quantity', 'kboard'),
		'use_points' => __('Use points', 'kboard'),
		'my_points' => __('My points', 'kboard'),
		'available_points' => __('Available points', 'kboard'),
		'apply_points' => __('Apply points', 'kboard'),
		'buy_it_now' => __('Buy It Now', 'kboard'),
		'sold_out' => __('Sold Out', 'kboard'),
		'for_free' => __('For free', 'kboard'),
		'pay_s' => __('Pay %s', 'kboard'),
		'payment_method' => __('Payment method', 'kboard'),
		'credit_card' => __('Credit card', 'kboard'),
		'make_a_deposit' => __('Make a deposit', 'kboard'),
		'reward_point' => __('Reward point', 'kboard'),
		'download_expiry' => __('Download expiry', 'kboard'),
		'checkout' => __('Checkout', 'kboard'),
		'buyer_information' => __('Buyer information', 'kboard'),
		'applying_cash_receipts' => __('Applying cash receipts', 'kboard'),
		'applying_cash_receipt' => __('Applying cash receipt', 'kboard'),
		'cash_receipt' => __('Cash receipt', 'kboard'),
		'privacy_policy' => __('Privacy policy', 'kboard'),
		'i_agree_to_the_privacy_policy' => __('I agree to the privacy policy.', 'kboard'),
		'i_confirm_the_terms_of_the_transaction_and_agree_to_the_payment_process' => __('I confirm the terms of the transaction and agree to the payment process.', 'kboard'),
		'today' => __('Today', 'kboard'),
		'yesterday' => __('Yesterday', 'kboard'),
		'this_month' => __('This month', 'kboard'),
		'last_month' => __('Last month', 'kboard'),
		'last_30_days' => __('Last 30 days', 'kboard'),
		'agree' => __('Agree', 'kboard'),
		'disagree' => __('Disagree', 'kboard'),
		'opinion' => __('Opinion', 'kboard'),
		'comment' => __('Comment', 'kboard'),
		'comments' => __('Comments', 'kboard'),
		'your_order_has_been_cancelled' => __('Your order has been cancelled.', 'kboard'),
		'order_information_has_been_changed' => __('Order information has been changed.', 'kboard'),
		'order_date' => __('Order date', 'kboard'),
		'point_payment' => __('Point payment', 'kboard'),
		'cancel_point_payment' => __('Cancel point payment', 'kboard'),
		'paypal' => __('PayPal', 'kboard'),
		'point' => __('Point', 'kboard'),
		'zipcode' => __('Zip Code', 'kboard'),
		'this_year' => __('This year', 'kboard'),
		'last_year' => __('Last year', 'kboard'),
		'period_total' => __('Period total', 'kboard'),
		'total_revenue' => __('Total revenue', 'kboard'),
		'terms_of_service' => __('Terms of service', 'kboard'),
		'i_agree_to_the_terms_of_service' => __('I agree to the terms of service.', 'kboard'),
		'your_shopping_cart_is_empty' => __('Your Shopping Cart Is Empty!', 'kboard'),
		'category' => __('Category', 'kboard'),
		'select' => __('Select', 'kboard'),
		'category_select' => __('Category select', 'kboard'),
		'information' => __('Information', 'kboard'),
		'telephone' => __('Telephone', 'kboard'),
		'items' => __('Items', 'kboard'),
		'total_amount' => __('Total amount', 'kboard'),
		'total_quantity' => __('Total quantity', 'kboard'),
		'make_payment' => __('Make Payment', 'kboard'),
		'add' => __('Add', 'kboard'),
		'close' => __('Close', 'kboard'),
	);
	wp_localize_script('kboard-script', 'kboard_localize_strings', apply_filters('kboard_localize_strings', $localize));
}
add_action('wp_enqueue_scripts', 'kboard_scripts', 999);
add_action('kboard_switch_to_blog', 'kboard_scripts');

function kboard_editor_tiptap_runtime_script_loader_tag($tag, $handle, $src){
	if($handle !== 'kboard-editor-tiptap-runtime'){
		return $tag;
	}

	if(stripos($tag, 'type=') !== false){
		return preg_replace('/type=("|\')([^"\']*)("|\')/i', 'type="module"', $tag, 1);
	}

	return str_replace('<script', '<script type="module"', $tag);
}
add_filter('script_loader_tag', 'kboard_editor_tiptap_runtime_script_loader_tag', 10, 3);

/**
 * 관리자 페이지 스타일 파일을 출력한다.
 */
function kboard_admin_style($hook_suffix){
	if($hook_suffix == 'kboard_page_kboard_content_list'){
		wp_enqueue_script('jquery-ui-datepicker');
		wp_enqueue_script('jquery-timepicker', KBOARD_URL_PATH . '/template/js/jquery.timepicker.js', array(), KBOARD_VERSION);
	}
	wp_enqueue_script('kboard-cosmosfarm-apis', KBOARD_URL_PATH . '/pages/cosmosfarm-apis.js', array(), KBOARD_VERSION);
	wp_enqueue_style('kboard-admin', KBOARD_URL_PATH . '/pages/kboard-admin.css', array(), KBOARD_VERSION);
	
	wp_register_script('jquery-timepicker', KBOARD_URL_PATH . '/template/js/jquery.timepicker.js', array(), KBOARD_VERSION);
	wp_register_style('jquery-flick-style', KBOARD_URL_PATH.'/template/css/jquery-ui.css', array(), '1.12.1');
	wp_register_style('jquery-timepicker', KBOARD_URL_PATH.'/template/css/jquery.timepicker.css', array(), KBOARD_VERSION);
	wp_register_script('nested-sortable', KBOARD_URL_PATH . '/assets/nested-sortable/jquery.mjs.nestedSortable.js', array('jquery', 'jquery-ui-sortable'), '2.1a');
	wp_register_script('kboard-setting-script', KBOARD_URL_PATH . '/pages/kboard-setting-script.js', array(), KBOARD_VERSION, false);
}
add_action('admin_enqueue_scripts', 'kboard_admin_style', 999, 1);

/**
 * 읽기권한이 없어서 로그인 페이지로 이동한다.
 */
function kboard_cannot_read_document_go_login($action, $url, $content, $board, $builder){
	if($action == 'go_login'){
		echo '<script>alert("'.__('Please Log in to continue.', 'kboard').'");</script>';
		echo '<script>top.window.location.href="' . esc_url_raw($url) . '";</script>';
	}
}
add_action('kboard_cannot_read_document', 'kboard_cannot_read_document_go_login', 10, 5);

/**
 * 읽기권한이 없어서 게시판 리스트로 돌아간다.
 */
function kboard_cannot_read_document_go_back($action, $url, $content, $board, $builder){
	if($action == 'go_back'){
		echo '<script>alert("'.__('You do not have permission.', 'kboard').'");</script>';
		echo '<script>window.location.href="' . esc_url_raw($url) . '";</script>';
	}
}
add_action('kboard_cannot_read_document', 'kboard_cannot_read_document_go_back', 10, 5);

/**
 * 포인트 부족으로 게시판 리스트로 돌아간다.
 */
function kboard_not_enough_points_read_document_go_back($action, $url, $content, $board, $builder){
	if($action == 'not_enough_points'){
		echo '<script>alert("'.__('You have not enough points.', 'kboard').'");</script>';
		echo '<script>window.location.href="' . esc_url_raw($url) . '";</script>';
	}
}
add_action('kboard_cannot_read_document', 'kboard_not_enough_points_read_document_go_back', 10, 5);

/**
 * 첨부파일 다운로드 권한이 없어서 로그인 페이지로 이동한다.
 */
function kboard_cannot_download_file_go_login($action, $url, $content, $board, $comment){
	if($action == 'go_login'){
		echo '<script>alert("'.__('Please Log in to continue.', 'kboard').'");</script>';
		echo '<script>top.window.location.href="' . esc_url_raw($url) . '";</script>';
	}
}
add_action('kboard_cannot_download_file', 'kboard_cannot_download_file_go_login', 10, 5);

/**
 * 첨부파일 다운로드 권한이 없어서 이전 페이지로 돌아간다.
 */
function kboard_cannot_download_file_go_back($action, $url, $content, $board, $comment){
	if($action == 'go_back'){
		echo '<script>alert("'.__('You do not have permission.', 'kboard').'");</script>';
		echo '<script>history.go(-1);</script>';
	}
}
add_action('kboard_cannot_download_file', 'kboard_cannot_download_file_go_back', 10, 5);

/**
 * 첨부파일 다운로드 포인트 부족으로 이전 페이지로 돌아간다.
 */
function kboard_not_enough_points_download_file_go_back($action, $url, $content, $board, $comment){
	if($action == 'not_enough_points'){
		echo '<script>alert("'.__('You have not enough points.', 'kboard').'");</script>';
		echo '<script>history.go(-1);</script>';
	}
}
add_action('kboard_cannot_download_file', 'kboard_not_enough_points_download_file_go_back', 10, 5);

/**
 * 어드민바에 게시판 설정 페이지 링크를 추가한다.
 */
function kboard_add_toolbar_link($wp_admin_bar){
	global $post, $wpdb;
	if(!is_admin() && current_user_can('manage_kboard') && $post && $post->ID){
		$board_id = $wpdb->get_var("SELECT `board_id` FROM `{$wpdb->prefix}kboard_board_meta` WHERE `key`='auto_page' AND `value`='{$post->ID}'");
		
		if(!$board_id){
			$board_id = $wpdb->get_var("SELECT `board_id` FROM `{$wpdb->prefix}kboard_board_meta` WHERE `key`='latest_target_page' AND `value`='{$post->ID}'");
		}
		
		if($board_id){
			$args = array(
				'id'    => 'kboard-setting-page',
				'title' => __('KBoard Forum Settings', 'kboard'),
				'href'  => admin_url("admin.php?page=kboard_list&board_id={$board_id}"),
				'meta'  => array('class' => 'kboard-setting-page')
			);
			$wp_admin_bar->add_node($args);
		}
	}
}
add_action('admin_bar_menu', 'kboard_add_toolbar_link', 999);

/**
 * head 태그 사이에 커스텀 CSS 내용을 출력한다.
 */
function kboard_head(){
	wp_print_head_scripts();
	print_late_styles();
	
	$custom_css = get_option('kboard_custom_css');
	if($custom_css){
		echo "<style type=\"text/css\">{$custom_css}</style>";
	}
}
add_action('wp_head', 'kboard_head', 999);
add_action('kboard_iframe_head', 'kboard_head');

/**
 * 게시글 내용의 문단을 나눈다.
 */
function kboard_content_paragraph_breaks($content, $builder=''){
	$content = nl2br($content);
	$content = preg_replace("/(<(|\/)(table|thead|tfoot|tbody|th|tr|td|ul|ol|li|h1|h2|h3|h4|h5|h6|hr|p).*>)(<br \/>)/", "\$1", $content);
	return $content;
}
add_filter('kboard_content_paragraph_breaks', 'kboard_content_paragraph_breaks', 10, 2);

/**
 * 우커머스 상품 탭에 게시판을 표시한다.
 */
function kboard_woocommerce_product_tabs_add($tabs){
	$board_list = new KBoardList();
	foreach($board_list->getWoocommerceProductTabsAdd() as $list){
		$tabs['kboard_woocommerce_product_tabs_' . $list->board_id]['title'] = $list->board_name;
		$tabs['kboard_woocommerce_product_tabs_' . $list->board_id]['priority'] = $list->priority;
		$tabs['kboard_woocommerce_product_tabs_' . $list->board_id]['callback'] = function() use ($list){
			global $product;
			
			echo '<h2>' . esc_html($list->board_name) . '</h2>';
			
			$board_id = $list->board_id;
			$iframe_id = uniqid();
			$product_id = $product->get_id();
			
			$url = new KBUrl();
			$_SESSION['kboard_board_id'] = $board_id;
			
			echo '<iframe id="kboard-iframe-' . $iframe_id . '" class="kboard-iframe kboard-iframe-' . $board_id . '" src="' . $url->set('kboard_id', $board_id)->set('category1', $product_id)->set('iframe_id', $iframe_id)->set('woocommerce_product_tabs_inside', $product_id)->toString() . '" style="width:100%" scrolling="no" frameborder="0"></iframe>';
		};
	}
	return $tabs;
}
add_filter('woocommerce_product_tabs', 'kboard_woocommerce_product_tabs_add');

/**
 * KBoad 시스템 업데이트
 */
function kboard_update_check(){
	// 시스템 업데이트를 이미 진행 했다면 중단한다.
	if(version_compare(KBOARD_VERSION, get_option('kboard_version'), '<=')) return;
	
	// 시스템 업데이트를 확인하기 위해서 버전 등록
	if(get_option('kboard_version') !== false){
		update_option('kboard_version', KBOARD_VERSION);
		update_option('kboard_svg_batch_scan_pending', KBOARD_VERSION, 'no');
		delete_option('kboard_svg_batch_scan_result');
		delete_option('kboard_svg_batch_scan_running');
		delete_option('kboard_svg_batch_restore_manifest');
		delete_option('kboard_svg_batch_restore_result');
		
		// 관리자 알림 시작
		include_once KBOARD_DIR_PATH . '/class/KBAdminNotices.class.php';
		KBAdminNotices::kboard_updated_notice();
	}
	else{
		add_option('kboard_version', KBOARD_VERSION, null, 'no');
	}
	
	kboard_activation_execute();
}
add_action('plugins_loaded', 'kboard_update_check');

/**
 * KBoad 활성화
 */
function kboard_activation($networkwide){
	global $wpdb;
	if(function_exists('is_multisite') && is_multisite()){
		if($networkwide){
			$old_blog = $wpdb->blogid;
			$blogids = $wpdb->get_col("SELECT `blog_id` FROM {$wpdb->blogs}");
			foreach($blogids as $blog_id){
				switch_to_blog($blog_id);
				kboard_activation_execute();
			}
			switch_to_blog($old_blog);
			return;
		}
	}
	kboard_activation_execute();
}
register_activation_hook(__FILE__, 'kboard_activation');

/**
 * KBoard 활성화 실행
 */
function kboard_activation_execute(){
	global $wpdb;
	
	/*
	 * KBoard 2.5
	 * table 이름에 prefix 추가
	 */
	$tables = $wpdb->get_results('SHOW TABLES', ARRAY_N);
	foreach($tables as $table){
		$table = $table[0];
		$prefix = substr($table, 0, 7);
		if($prefix == 'kboard_') $wpdb->query("RENAME TABLE `{$table}` TO `{$wpdb->prefix}{$table}`");
	}
	unset($tables, $table, $prefix);
	
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset_collate = $wpdb->get_charset_collate();
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_board_setting` (
	`uid` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`board_name` varchar(127) NOT NULL,
	`skin` varchar(127) NOT NULL,
	`use_comment` varchar(5) NOT NULL,
	`use_editor` varchar(16) NOT NULL,
	`permission_read` varchar(127) NOT NULL,
	`permission_write` varchar(127) NOT NULL,
	`admin_user` text NOT NULL,
	`use_category` varchar(5) NOT NULL,
	`category1_list` text NOT NULL,
	`category2_list` text NOT NULL,
	`category3_list` text NOT NULL,
	`category4_list` text NOT NULL,
	`category5_list` text NOT NULL,
	`page_rpp` int(10) unsigned NOT NULL,
	`created` char(14) NOT NULL,
	PRIMARY KEY (`uid`),
	KEY `skin` (`skin`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_board_attached` (
	`uid` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`content_uid` bigint(20) unsigned NOT NULL,
	`comment_uid` bigint(20) unsigned NOT NULL,
	`file_key` varchar(127) NOT NULL,
	`date` char(14) NOT NULL,
	`file_path` varchar(255) NOT NULL,
	`file_name` varchar(127) NOT NULL,
	`file_size` bigint(20) unsigned NOT NULL,
	`download_count` int(10) unsigned NOT NULL,
	`metadata` longtext NOT NULL,
	PRIMARY KEY (`uid`),
	KEY `content_uid` (`content_uid`),
	KEY `comment_uid` (`comment_uid`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_board_content` (
	`uid` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`board_id` bigint(20) unsigned NOT NULL,
	`parent_uid` bigint(20) unsigned NOT NULL,
	`member_uid` bigint(20) unsigned NOT NULL,
	`member_display` varchar(127) NOT NULL,
	`title` varchar(127) NOT NULL,
	`content` longtext NOT NULL,
	`date` char(14) NOT NULL,
	`update` char(14) NOT NULL,
	`view` int(10) unsigned NOT NULL,
	`comment` int(10) unsigned NOT NULL,
	`like` int(10) unsigned NOT NULL,
	`unlike` int(10) unsigned NOT NULL,
	`vote` int(11) NOT NULL,
	`thumbnail_file` varchar(127) NOT NULL,
	`thumbnail_name` varchar(127) NOT NULL,
	`category1` varchar(127) NOT NULL,
	`category2` varchar(127) NOT NULL,
	`category3` varchar(127) NOT NULL,
	`category4` varchar(127) NOT NULL,
	`category5` varchar(127) NOT NULL,
	`secret` varchar(5) NOT NULL,
	`notice` varchar(5) NOT NULL,
	`notice_expired_date` char(14) NULL,
	`search` char(1) NOT NULL,
	`status` varchar(20) NOT NULL,
	`password` varchar(127) NOT NULL,
	PRIMARY KEY (`uid`),
	KEY `board_id` (`board_id`),
	KEY `parent_uid` (`parent_uid`),
	KEY `member_uid` (`member_uid`),
	KEY `date` (`date`),
	KEY `update` (`update`),
	KEY `view` (`view`),
	KEY `vote` (`vote`),
	KEY `category1` (`category1`),
	KEY `category2` (`category2`),
	KEY `category3` (`category3`),
	KEY `category4` (`category4`),
	KEY `category5` (`category5`),
	KEY `notice` (`notice`),
	KEY `status` (`status`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_board_option` (
	`uid` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`content_uid` bigint(20) unsigned NOT NULL,
	`option_key` varchar(127) NOT NULL,
	`option_value` longtext NOT NULL,
	PRIMARY KEY (`uid`),
	KEY `content_uid` (`content_uid`),
	KEY `option_key` (`option_key`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_board_meta` (
	`board_id` bigint(20) unsigned NOT NULL,
	`key` varchar(127) NOT NULL,
	`value` longtext NOT NULL,
	UNIQUE KEY `meta_index` (`board_id`,`key`),
	KEY `key` (`key`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_board_latestview` (
	`uid` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`name` varchar(127) NOT NULL,
	`skin` varchar(127) NOT NULL,
	`rpp` int(10) unsigned NOT NULL,
	`mobile_rpp` int(10) unsigned NOT NULL,
	`sort` varchar(20) NOT NULL,
	`created` char(14) NOT NULL,
	PRIMARY KEY (`uid`),
	KEY `skin` (`skin`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_board_latestview_link` (
	`latestview_uid` bigint(20) unsigned NOT NULL,
	`board_id` bigint(20) unsigned NOT NULL,
	UNIQUE KEY `latestview_uid` (`latestview_uid`,`board_id`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_meida` (
	`uid` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`media_group` varchar(127) DEFAULT NULL,
	`date` char(14) DEFAULT NULL,
	`file_path` varchar(127) DEFAULT NULL,
	`file_name` varchar(127) DEFAULT NULL,
	`file_size` bigint(20) unsigned NOT NULL,
	`download_count` int(10) unsigned NOT NULL,
	`metadata` longtext NOT NULL,
	PRIMARY KEY (`uid`),
	KEY `media_group` (`media_group`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_meida_relationships` (
	`content_uid` bigint(20) unsigned NOT NULL,
	`comment_uid` bigint(20) unsigned NOT NULL,
	`media_uid` bigint(20) unsigned NOT NULL,
	KEY `content_uid_2` (`content_uid`),
	KEY `comment_uid` (`comment_uid`),
	KEY `media_uid` (`media_uid`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_order_item` (
	`order_item_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`order_id` bigint(20) unsigned NOT NULL,
	PRIMARY KEY (`order_item_id`),
	KEY `order_id` (`order_id`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_order_item_meta` (
	`order_item_meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`order_item_id` bigint(20) unsigned NOT NULL,
	`meta_key` varchar(127) DEFAULT NULL,
	`meta_value` longtext,
	PRIMARY KEY (`order_item_meta_id`),
	UNIQUE KEY `order_item_id` (`order_item_id`,`meta_key`),
	KEY `meta_key` (`meta_key`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}kboard_vote` (
	`vote_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`target_uid` bigint(20) unsigned NOT NULL,
	`target_type` varchar(20) NOT NULL,
	`target_vote` varchar(20) NOT NULL,
	`user_id` bigint(20) unsigned NOT NULL,
	`ip_address` varchar(127) NOT NULL,
	`created` char(14) NOT NULL,
	PRIMARY KEY (`vote_id`),
	KEY `target_uid` (`target_uid`),
	KEY `user_id` (`user_id`)
	) {$charset_collate};");

	// kboard_search_document 테이블 생성 (FULLTEXT 검색용 그림자 테이블)
	$search_doc_table = "{$wpdb->prefix}kboard_search_document";
	$search_doc_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $search_doc_table));
	$ngram_clause = '';
	$ngram_check = $wpdb->get_var("SELECT @@ngram_token_size");
	$ngram_supported = ($ngram_check !== null && $ngram_check !== false);
	if($ngram_supported){
		$ngram_clause = ' WITH PARSER ngram';
	}

	if(!$search_doc_exists){
		$wpdb->query("CREATE TABLE `{$search_doc_table}` (
		`content_uid` bigint(20) unsigned NOT NULL,
		`board_id` bigint(20) unsigned NOT NULL,
		`member_display` varchar(127) NOT NULL,
		`title_plain` text NOT NULL,
		`content_plain` longtext NOT NULL,
		`option_plain` text NOT NULL,
		PRIMARY KEY (`content_uid`),
		KEY `board_id` (`board_id`),
		FULLTEXT INDEX `ft_search` (`title_plain`, `content_plain`, `option_plain`){$ngram_clause},
		FULLTEXT INDEX `ft_member` (`member_display`){$ngram_clause}
		) ENGINE=InnoDB {$charset_collate}");
	}
	else if($ngram_supported){
		// 기존 테이블의 FULLTEXT 인덱스에 ngram 파서가 없으면 재생성
		$create_sql = $wpdb->get_var("SHOW CREATE TABLE `{$search_doc_table}`", 1);
		if($create_sql && strpos($create_sql, 'ngram') === false){
			$wpdb->query("ALTER TABLE `{$search_doc_table}` DROP INDEX `ft_search`, ADD FULLTEXT INDEX `ft_search` (`title_plain`, `content_plain`, `option_plain`) WITH PARSER ngram");
			$wpdb->query("ALTER TABLE `{$search_doc_table}` DROP INDEX `ft_member`, ADD FULLTEXT INDEX `ft_member` (`member_display`) WITH PARSER ngram");
		}
	}
	
	/*
	 * KBoard 2.9
	 * kboard_board_meta 테이블의 value 컬럼 데이터형 text로 변경
	 */
	list($name, $type) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_meta` `value`", ARRAY_N);
	if(stristr($type, 'varchar')){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_meta` CHANGE `value` `value` TEXT NOT NULL");
	}
	unset($name, $type);
	
	/*
	 * KBoard 3.5
	 * kboard_board_content 테이블에 search 컬럼 생성 확인
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `search`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `search` char(1) DEFAULT NULL AFTER `notice`");
	}
	unset($name);
	
	/*
	 * KBoard 4.1
	 * kboard_board_content 테이블에 comment 컬럼 생성 확인
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `comment`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `comment` int(10) unsigned DEFAULT NULL AFTER `view`");
	}
	if(defined('KBOARD_COMMNETS_VERSION')){
		// comment 컬럼에 댓글 입력 숫자를 등록한다.
		$contents = $wpdb->get_results("SELECT `uid` FROM `{$wpdb->prefix}kboard_board_content` WHERE 1");
		foreach($contents as $content){
			$count = $wpdb->get_var("SELECT COUNT(*) FROM `{$wpdb->prefix}kboard_comments` WHERE `content_uid`='".intval($content->uid)."'");
			$wpdb->query("UPDATE `{$wpdb->prefix}kboard_board_content` SET `comment`='$count' WHERE `uid`='".intval($content->uid)."'");
		}
	}
	unset($name, $count);
	
	/*
	 * KBoard 4.2
	 * kboard_board_content 테이블에 parent_uid 컬럼 생성 확인
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `parent_uid`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `parent_uid` BIGINT UNSIGNED NOT NULL AFTER `board_id`");
	}
	unset($name);
	
	/*
	 * KBoard 4.5
	 * kboard_board_meta 테이블의 content 컬럼 데이터형 longtext로 변경
	 */
	list($name, $type) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `content`", ARRAY_N);
	if(stristr($type, 'text')){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` CHANGE `content` `content` LONGTEXT NOT NULL");
	}
	unset($name, $type);
	
	/*
	 * KBoard 4.5
	 * kboard_board_content 테이블에 like 컬럼 추가
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `like`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `like` int(10) unsigned DEFAULT NULL AFTER `comment`");
	}
	unset($name);
	
	/*
	 * KBoard 5.1
	 * kboard_board_option 테이블에 content_uid 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_option` WHERE `Key_name`='content_uid'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_option` ADD UNIQUE (`content_uid`, `option_key`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.1
	 * kboard_board_content 테이블에 unlike 컬럼 추가
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `unlike`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `unlike` int(10) UNSIGNED NULL AFTER `like`");
	}
	unset($name);
	
	/*
	 * KBoard 5.1
	 * kboard_board_content 테이블에 vote 컬럼 추가
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `vote`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `vote` int(11) NULL AFTER `unlike`");
	}
	unset($name);
	
	/*
	 * KBoard 5.1
	 * kboard_board_content 테이블에 parent_uid 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='parent_uid'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`parent_uid`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.1
	 * kboard_board_attached 테이블에 content_uid 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_attached` WHERE `Key_name`='content_uid'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_attached` ADD INDEX (`content_uid`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.2
	 * kboard_board_content 테이블에 update 컬럼 추가
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `update`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `update` char(14) NULL AFTER `date`");
		$wpdb->query("UPDATE `{$wpdb->prefix}kboard_board_content` SET `update`=`date` WHERE 1");
	}
	unset($name);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 status 컬럼 추가
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `status`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `status` varchar(20) DEFAULT NULL AFTER `search`");
	}
	unset($name);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 member_uid 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='member_uid'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`member_uid`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 date 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='date'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`date`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 update 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='update'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`update`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 view 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='view'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`view`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 vote 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='vote'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`vote`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 category1 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='category1'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`category1`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 category2 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='category2'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`category2`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 notice 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='notice'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`notice`)");
	}
	unset($index);
	
	/*
	 * KBoard 5.3
	 * kboard_board_content 테이블에 status 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_content` WHERE `Key_name`='status'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD INDEX (`status`)");
	}
	unset($index);
	
	/*
	 * KBoard 6.9
	 * kboard_board_content 테이블에 notice_expired_date 컬럼 추가
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_content` `notice_expired_date`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_content` ADD `notice_expired_date` char(14) NULL AFTER `notice`");
	}
	unset($name);
	
	/*
	 * KBoard 5.3
	 * kboard_board_latestview 테이블에 sort 컬럼 추가
	 */
	list($name) = $wpdb->get_row("DESCRIBE `{$wpdb->prefix}kboard_board_latestview` `sort`", ARRAY_N);
	if(!$name){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_latestview` ADD `sort` varchar(20) NOT NULL AFTER `rpp`");
	}
	unset($name);
	
	/*
	 * KBoard 5.3
	 * kboard_board_meta 테이블에서 게시판의 total, list_total 데이터를 지움으로써 초기화한다.
	 */
	$wpdb->query("DELETE FROM `{$wpdb->prefix}kboard_board_meta` WHERE `key`='total' OR `key`='list_total'");
	
	/*
	 * KBoard 5.3.11
	 * kboard_meida_relationships 테이블에 content_uid 인덱스 삭제
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_meida_relationships` WHERE `Key_name`='content_uid'");
	if(count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_meida_relationships` DROP INDEX `content_uid`");
	}
	unset($index);
	
	/*
	 * KBoard 6.5
	 * kboard_board_meta 테이블에 key 컬럼 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_meta` WHERE `Key_name`='key'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_meta` ADD INDEX `key` (`key`)");
	}
	unset($index);
	
	/*
	 * KBoard 6.5
	 * kboard_board_latestview 테이블에 skin 컬럼 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_latestview` WHERE `Key_name`='skin'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_latestview` ADD INDEX `skin` (`skin`)");
	}
	unset($index);
	
	/*
	 * KBoard 6.5
	 * kboard_board_setting 테이블에 skin 컬럼 인덱스 추가
	 */
	$index = $wpdb->get_results("SHOW INDEX FROM `{$wpdb->prefix}kboard_board_setting` WHERE `Key_name`='skin'");
	if(!count($index)){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_setting` ADD INDEX `skin` (`skin`)");
	}
	unset($index);

	/*
	 * KBoard 6.6
	 * kboard_board_setting 테이블의 use_editor 컬럼 길이 확장
	 */
	$column = $wpdb->get_row("SHOW COLUMNS FROM `{$wpdb->prefix}kboard_board_setting` LIKE 'use_editor'");
	if(isset($column->Type) && preg_match('/varchar\((\d+)\)/i', $column->Type, $matches) && intval($matches[1]) < 16){
		$wpdb->query("ALTER TABLE `{$wpdb->prefix}kboard_board_setting` MODIFY `use_editor` varchar(16) NOT NULL");
	}
	unset($column, $matches);



	if(get_option('kboard_use_search_index') === false){
		add_option('kboard_use_search_index', '0', null, 'no');
	}
	
	// 관리자에게 manage_kboard 권한 추가
	$admin_role = get_role('administrator');
	if(!$admin_role->has_cap('manage_kboard')){
		$admin_role->add_cap('manage_kboard', true);
	}
}

/**
 * KBoard 비활성화
 */
function kboard_deactivation($networkwide){
	
}
register_deactivation_hook(__FILE__, 'kboard_deactivation');

/**
 * KBoard 언인스톨
 */
function kboard_uninstall(){
	global $wpdb;
	if(function_exists('is_multisite') && is_multisite()){
		$old_blog = $wpdb->blogid;
		$blogids = $wpdb->get_col("SELECT `blog_id` FROM {$wpdb->blogs}");
		foreach($blogids as $blog_id){
			switch_to_blog($blog_id);
			kboard_uninstall_execute();
		}
		switch_to_blog($old_blog);
		return;
	}
	kboard_uninstall_execute();
}
register_uninstall_hook(__FILE__, 'kboard_uninstall');

/**
 * KBoard 언인스톨 실행
 */
function kboard_uninstall_execute(){
	global $wpdb;
	$wpdb->query("DROP TABLE
	`{$wpdb->prefix}kboard_board_attached`,
	`{$wpdb->prefix}kboard_board_content`,
	`{$wpdb->prefix}kboard_board_option`,
	`{$wpdb->prefix}kboard_board_setting`,
	`{$wpdb->prefix}kboard_board_meta`,
	`{$wpdb->prefix}kboard_board_latestview`,
	`{$wpdb->prefix}kboard_board_latestview_link`,
	`{$wpdb->prefix}kboard_meida`,
	`{$wpdb->prefix}kboard_meida_relationships`,
	`{$wpdb->prefix}kboard_order_item`,
	`{$wpdb->prefix}kboard_order_item_meta`,
	`{$wpdb->prefix}kboard_vote`,
	`{$wpdb->prefix}kboard_search_document`
	");
}
