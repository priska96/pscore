<?php
/*
Plugin Name: Cosmosfarm Members
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/cosmosfarm-members
Description: PSCORE-maintained fork of Cosmosfarm Members 2.9. Original source: https://www.cosmosfarm.com/wpstore/product/cosmosfarm-members
Version: 3.0.0
Author: Priska by PSCORE (orig. Cosmosfarm)
Author URI: https://github.com/priska96
*/

if(!defined('ABSPATH')) exit;

define('COSMOSFARM_MEMBERS_VERSION', '3.0.0');
define('COSMOSFARM_MEMBERS_DIR_PATH', dirname(__FILE__));
define('COSMOSFARM_MEMBERS_URL', plugins_url('', __FILE__));

if(!defined('COSMOSFARM_MEMBERS_CERTIFIED_PHONE')){
	define('COSMOSFARM_MEMBERS_CERTIFIED_PHONE', false);
}

if(!defined('COSMOSFARM_MEMBERS_USE_SUBSCRIPTION_ITEM')){
	define('COSMOSFARM_MEMBERS_USE_SUBSCRIPTION_ITEM', false);
}

include_once 'class/Cosmosfarm_Members_Comments_Reviews.class.php';
include_once 'class/Cosmosfarm_Members_Controller.class.php';
include_once 'class/Cosmosfarm_Members_KBoard.class.php';
include_once 'class/Cosmosfarm_Members_Mail.class.php';
include_once 'class/Cosmosfarm_Members_MailChimp.class.php';
include_once 'class/Cosmosfarm_Members_Message.class.php';
include_once 'class/Cosmosfarm_Members_Mycred.class.php';
include_once 'class/Cosmosfarm_Members_Notification.class.php';
include_once 'class/Cosmosfarm_Members_Option.class.php';
include_once 'class/Cosmosfarm_Members_Page_Builder.class.php';
include_once 'class/Cosmosfarm_Members_Security.class.php';
include_once 'class/Cosmosfarm_Members_Skin.class.php';
include_once 'class/Cosmosfarm_Members_Sms.class.php';
include_once 'class/Cosmosfarm_Members_Subscription_Coupon.class.php';
include_once 'class/Cosmosfarm_Members_Subscription_Item_Controller.class.php';
include_once 'class/Cosmosfarm_Members_Subscription_Item_Table_Columns.class.php';
include_once 'class/Cosmosfarm_Members_Subscription_Item.class.php';
include_once 'class/Cosmosfarm_Members_Subscription_Order.class.php';
include_once 'class/Cosmosfarm_Members_Subscription_Product.class.php';
include_once 'class/Cosmosfarm_Members.class.php';

add_action('plugins_loaded', 'cosmosfarm_members_plugins_loaded');
function cosmosfarm_members_plugins_loaded(){
	global $sosmosfarm_members_security;
	$sosmosfarm_members_security = new Cosmosfarm_Members_Security();
	
	if(!session_id() && !is_admin()){
		session_start();
	}
}

add_action('init', 'cosmosfarm_members_init');
function cosmosfarm_members_init(){
	global $cosmosfarm_members, $cosmosfarm_members_skin, $cosmosfarm_members_sms, $cosmosfarm_members_page_builder, $cosmosfarm_members_kboard, $cosmosfarm_members_subscription_item_controller, $cosmosfarm_members_subscription_item_table_columns, $cosmosfarm_members_controller;
	
	load_plugin_textdomain('cosmosfarm-members', false, dirname(plugin_basename(__FILE__)) . '/languages');
	
	if(defined('WPMEM_VERSION')){
		cosmosfarm_members_rewrite_rule();
		cosmosfarm_members_register_post_type_product();
		
		$cosmosfarm_members = new Cosmosfarm_Members();
		$cosmosfarm_members_skin = new Cosmosfarm_Members_Skin();
		$cosmosfarm_members_sms = get_cosmosfarm_members_sms();
		$sosmosfarm_members_mailchimp = new Cosmosfarm_Members_MailChimp();
		$cosmosfarm_members_page_builder = new Cosmosfarm_Members_Page_Builder();
		$cosmosfarm_members_kboard = new Cosmosfarm_Members_KBoard();
		
		if(COSMOSFARM_MEMBERS_USE_SUBSCRIPTION_ITEM){
			$cosmosfarm_members_subscription_item_controller = new Cosmosfarm_Members_Subscription_Item_Controller();
			$cosmosfarm_members_subscription_item_table_columns = new Cosmosfarm_Members_Subscription_Item_Table_Columns();
		}
		
		$cosmosfarm_members_controller = new Cosmosfarm_Members_Controller();
		
		add_action('admin_menu', array($cosmosfarm_members, 'add_admin_menu'));
	}
}

function cosmosfarm_members_admin_translations(){
	static $translations=null;
	if($translations!==null)return $translations;

	$translations=[];
	$lines=file(COSMOSFARM_MEMBERS_DIR_PATH.'/languages/cosmosfarm-members-ko_KR.po',FILE_IGNORE_NEW_LINES);
	$msgid='';
	$msgstr='';
	$field='';
	$commit=function() use (&$translations,&$msgid,&$msgstr,&$field){
		if($msgid!=='' && $msgstr!=='' && preg_match('/[\x{AC00}-\x{D7AF}]/u',$msgstr)){
			$translations[$msgstr]=$msgid;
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
		if(preg_match('/^(msgid|msgstr)\s+"(.*)"$/',$line,$match)){
			$field=$match[1];
			$value=stripcslashes($match[2]);
			if($field==='msgid')$msgid=$value;
			else $msgstr=$value;
		}elseif($field && preg_match('/^"(.*)"$/',$line,$match)){
			$value=stripcslashes($match[1]);
			if($field==='msgid')$msgid.=$value;
			else $msgstr.=$value;
		}
	}
	$commit();

	$translations += [
		'코스모스팜 회원관리'=>'Cosmosfarm Members',
		'회원가입관리'=>'Member Registration',
		'설정'=>'Settings',
		'이용약관'=>'Terms of Service',
		'개인정보'=>'Privacy Policy',
		'이메일 인증 가입'=>'Email Verification',
		'자동 등업 관리'=>'Automatic Role Upgrade',
		'본인인증'=>'Identity Verification',
		'보안설정'=>'Security',
		'개인정보 활동 기록'=>'Privacy Activity Log',
		'중복확인 설정'=>'Duplicate Checks',
		'SMS/알림톡 설정'=>'SMS / AlimTalk',
		'알림톡 템플릿 설정'=>'AlimTalk Templates',
		'커뮤니케이션'=>'Communication',
		'알림 목록'=>'Notifications',
		'쪽지 목록'=>'Messages',
		'정기결제 설정'=>'Subscription Settings',
		'메일침프 설정'=>'Mailchimp',
		'홈페이지'=>'Homepage',
		'커뮤니티'=>'Community',
		'고객지원'=>'Support',
		'블로그'=>'Blog',
		'스킨 선택'=>'Select skin',
		'크게보기'=>'Open preview',
		'스킨'=>'skin',
		'default'=>'Default',
		'two'=>'Two',
		'로그인, 회원가입, 회원정보 페이지의 레이아웃을 선택할 수 있습니다.'=>'Choose the layout used for login, registration, and account pages.',
		'메뉴에 로그인 링크 추가'=>'Add login links to menus',
		'사용중지'=>'Disabled',
		'사용'=>'Enabled',
		'메뉴 관리'=>'Manage menus',
		'이메일로 로그인하기'=>'Log in with email',
		'아이디 대신 이메일로 로그인 합니다. 회원가입시 아이디를 받지 않고 자동으로 생성합니다.'=>'Use email instead of a username. Usernames are generated automatically during registration.',
		'로그인 완료후 이동'=>'Redirect after login',
		'로그인전 페이지로 되돌아가기 (기본설정)'=>'Return to the previous page (default)',
		'메인페이지'=>'Homepage',
		'주소 직접입력'=>'Enter URL manually',
		'로그인후 이동될 페이지를 선택하거나 주소를 입력하세요.'=>'Choose the destination page or enter a URL.',
		'로그인 페이지'=>'Login page',
		'회원가입 페이지'=>'Registration page',
		'회원정보 페이지'=>'Account page',
		'숏코드가 삽입된 로그인 페이지를 선택해주세요. 혹은 직접 페이지 주소를 입력할 수 있습니다.'=>'Select the login page containing the shortcode, or enter the page URL directly.',
		'숏코드가 삽입된 회원가입 페이지를 선택해주세요. 혹은 직접 페이지 주소를 입력할 수 있습니다.'=>'Select the registration page containing the shortcode, or enter the page URL directly.',
		'숏코드가 삽입된 회원정보 페이지를 선택해주세요. 혹은 직접 페이지 주소를 입력할 수 있습니다.'=>'Select the account page containing the shortcode, or enter the page URL directly.',
		'필수정보 반드시 입력'=>'Require required profile fields',
		'페이지 제한 로그인 화면'=>'Restricted-page login screen',
		'[1] 제한된 페이지에 로그인 화면 표시'=>'[1] Show login form on restricted page',
		'[2] 알림 후 로그인 페이지로 이동'=>'[2] Notify, then redirect to login page',
		'[3] 알림 없이 로그인 페이지로 이동'=>'[3] Redirect to login page without notice',
		'[4] 알림 후 회원가입 페이지로 이동'=>'[4] Notify, then redirect to registration page',
		'[5] 알림 없이 회원가입 페이지로 이동'=>'[5] Redirect to registration page without notice',
		'페이지 제한 알림 메시지 [1]'=>'Restricted-page message [1]',
		'페이지 제한 알림 메시지 [2],[4]'=>'Restricted-page alert [2],[4]',
		'페이지 권한 없음 메시지'=>'Permission denied message',
		'우편번호/주소 검색 서비스'=>'Postcode / address search',
		'우커머스에도 적용되며 사이트 언어가 한국어일 경우 사용 가능합니다.'=>'Also applies to WooCommerce and is available when the site language is Korean.',
		'우편번호/주소 검색 방식'=>'Address search display mode',
		'새창으로 띄우기'=>'Open in a new window',
		'레이어로 띄우기'=>'Open as an overlay',
		'소셜 로그인 숏코드 표시'=>'Display social-login shortcode',
		'항상 표시'=>'Always show',
		'로그인 사용자에겐 숨기기'=>'Hide for logged-in users',
		'계정 삭제 (탈퇴 기능)'=>'Delete account',
		'비활성화'=>'Disabled',
		'활성화'=>'Enabled',
		'변경 사항 저장'=>'Save changes',
		'소셜로그인'=>'Social login',
		'앱 ID'=>'App ID',
		'앱 시크릿 코드'=>'App secret',
		'REST API 키'=>'REST API key',
		'로그인 Redirect URI'=>'Login redirect URI',
		'OAuth 리디렉션 URI'=>'OAuth redirect URI',
		'클라이언트 ID'=>'Client ID',
		'클라이언트 보안 비밀'=>'Client secret',
		'승인된 리디렉션 URI'=>'Authorized redirect URI',
		'소셜로그인 사용할 서비스를 체크하고 순서를 마우스로 드래그 하세요.'=>'Enable social-login providers and drag them to change their order.',
		'코스모스팜 회원관리는 한국형 회원가입 레이아웃과 기능을 제공합니다.'=>'Cosmosfarm Members provides membership forms and member-management features for PSCORE.',
		'레이아웃 깨짐 또는 색상변경 등 문의는'=>'For broken layouts or color changes, ask in the',
		'워드프레스 커뮤니티'=>'WordPress community',
		'에 올려주시면 도움 받으실 수 있습니다.'=>'for assistance.',
		'스킨 디자인을 기증해주시면 코스모스팜 회원관리 플러그인에 추가해서 업데이트하겠습니다.'=>'Contributed skin designs can be added to a future plugin update.',
		'문의하기'=>'Contact us',
		'로그인 폼의 레이아웃은'=>'Edit the login-form layout in',
		'파일을 편집해주세요.'=>' .',
		'또는 테마에'=>'Alternatively, add it to the active theme at',
		'파일을 추가해서 편집해주세요.'=>' and customize it there.',
		'사용중인스킨'=>'active-skin',
		'사용중인테마'=>'active-theme',
		'메뉴에 로그인, 로그아웃, 회원가입, 회원정보 링크를 추가합니다. 메뉴가 없다면 먼저 생성해주세요.'=>'Add login, logout, registration, and account links to a menu. Create a menu first if none exists.',
		'메뉴를 추가할 수 없는 테마에서는'=>'For themes without editable menus, use',
		'숏코드를 사용해서 링크를 출력할 수 있습니다.'=>'to display the account links.',
		'워드프레스 메뉴에 로그인 로그아웃 추가하기'=>'How to add login and logout links to menus',
		'WP-Members 플러그인에서 필수로 선택된 필드 정보가 비어있다면 회원정보 페이지로 이동합니다.'=>'Redirects to the account page when a required WP-Members profile field is empty.',
		'소셜 로그인시 이메일 정보, 이용약관동의 등의 정보를 받을 땐 반드시 사용해주세요.'=>'Enable this when email information or terms acceptance is required after social login.',
		'페이지가 자동으로 이동하기 때문에 필요하지 않다면 사용을 중지해주세요.'=>'Disable this if automatic redirection is not required.',
		'비회원에게 로그인/회원가입 화면을 보여줍니다. 페이지 제한 설정은 각 페이지, 포스트, 카테고리 편집 화면에서 할 수 있습니다.'=>'Shows login or registration controls to visitors. Page restrictions can be configured while editing pages, posts, or categories.',
		'제한된 페이지에서 띄울 메시지를 짧게 입력해주세요. 빈칸이라면 기본 메시지가 보입니다.'=>'Enter a short message for restricted pages. The default message is shown when this is empty.',
		'제한된 페이지를 볼 권한이 없을 경우 표시될 메시지를 짧게 입력해주세요. 빈칸이라면 기본 메시지가 보입니다.'=>'Enter a short message for users without permission. The default message is shown when this is empty.',
		'우편번호/주소 검색 서비스를 사용합니다.'=>'Enables postcode and address search.',
		'우편번호/주소 검색창을 표시할 방법을 선택합니다.'=>'Choose how the postcode and address search window is displayed.',
		'숏코드로 만들어진 소셜 로그인 버튼의 표시 여부를 결정합니다.'=>'Controls whether buttons generated by the social-login shortcode are displayed.',
		'사용자가 직접 회원정보 페이지에서 계정을 삭제할 수 있도록 합니다.'=>'Allows users to delete their own account from the account page.',
		'페이스북의 정책으로 인해서 인스타그램 소셜 로그인은 중단 되었습니다.'=>'Instagram social login is discontinued due to Facebook policy.',
		'페이지에서 애플리케이션을 등록해주세요.'=>'Register the application on that page.',
		'네이버 소셜 로그인 설정 방법'=>'How to configure Naver social login',
		'페이스북 소셜 로그인 설정 방법'=>'How to configure Facebook social login',
		'카카오 소셜 로그인 설정 방법'=>'How to configure Kakao social login',
		'페이지에서 프로젝트를 만들어주세요.'=>'Create a project on that page.',
		'페이지에서 프로젝트를 만들고 Google API를 사용 설정해주세요.'=>'Create a project on that page and enable the Google API.',
		'구글 소셜 로그인 설정 방법'=>'How to configure Google social login',
		'트위터 소셜 로그인 설정 방법'=>'How to configure X/Twitter social login',
		'페이지에서 Client를 등록해주세요.'=>'Register a client on that page.',
		'인스타그램 소셜 로그인 설정 방법'=>'How to configure Instagram social login',
		'페이지에서 Channel을 등록해주세요.'=>'Register a channel on that page.',
		'라인 소셜 로그인 설정 방법'=>'How to configure LINE social login',
		'default 스킨'=>'Default skin',
		'two 스킨'=>'Two skin',
		'플러그인에서 필수로 선택된 필드 정보가 비어있다면'=>'When a required field in the plugin is empty,',
		'회원정보 페이지로 이동합니다.'=>'redirect to the account page.',
		'이용약관 내용을 입력해주세요.'=>'Enter the terms-of-service content.',
		'개인정보 내용을 입력해주세요.'=>'Enter the privacy-policy content.',
		'필드 추가 예제'=>'Field setup example',
		'플러그인에서'=>'In the WP-Members plugin,',
		'필드를 추가하세요.'=>'add the field.',
		'Meta Key, 필드 타입은 반드시 동일해야만 동작됩니다.'=>'The Meta Key and field type must match exactly.',
		'필수'=>'Required',
		'선택'=>'Optional',
		'알림톡'=>'AlimTalk',
		'현재 서버 IP 주소'=>'Current server IP address',
		'SMS 서비스'=>'SMS service',
		'SMS 보내기 서비스 제공업체를 선택하세요'=>'Select an SMS provider.',
		'서비스 제공업체를 변경한 다음 저장하면 추가 설정이 표시됩니다.'=>'Additional settings appear after changing and saving the provider.',
		'사용 가능한 템플릿이 없습니다'=>'No templates available',
		'알림톡 템플릿 설정'=>'AlimTalk template settings',
		'페이지에서 템플릿을 등록할 수 있습니다.'=>'Templates can be registered on that page.',
		'SMS 보내기 테스트'=>'Test SMS sending',
		'템플릿은 토스트 클라우드 콘솔(Console)에서 등록할 수 있으며 승인된 템플릿만 표시됩니다.'=>'Templates can be registered in the Toast Cloud console; only approved templates are shown.',
		'템플릿 등록 방법'=>'How to register a template',
		'템플릿 코드'=>'Template code',
		'템플릿 내용'=>'Template content',
		'템플릿 추가하기'=>'Add template',
		'사용 가능한 템플릿 목록'=>'Available templates',
		'템플릿명'=>'Template name',
		'템플릿 정보'=>'Template information',
		'동작'=>'Actions',
		'템플릿 삭제하기'=>'Delete template',
		'정말 삭제하시겠습니까?'=>'Are you sure you want to delete this?',
		'알림톡 템플릿 추가하기'=>'Add AlimTalk template',
		'템플릿명은 중복되지 않게 입력해주세요'=>'Enter a unique template name.',
		'템플릿 치환 정보'=>'Template replacement values',
		'각 요소를 누르면 템플릿 치환값을 설정할 수 있습니다.'=>'Click an item to set its replacement value.',
		'정기결제 상품'=>'Subscription product',
		'우커머스 상품'=>'WooCommerce product',
		'상품 이름'=>'Product name',
		'첫 결제 가격'=>'First payment price',
		'이용기간'=>'Duration',
		'수량'=>'Quantity',
		'선택완료'=>'Done',
		'휴대폰 본인인증 사용'=>'Use mobile identity verification',
		'나이제한'=>'Age restriction',
		'모두허용'=>'Allow everyone',
		'만세 이상 인증'=>'years or older',
		'실명 저장 필드'=>'Verified name field',
		'성별 저장 필드'=>'Verified gender field',
		'생년월일 저장 필드'=>'Verified birthdate field',
		'통신사 저장 필드'=>'Mobile carrier field',
		'휴대폰번호 저장 필드'=>'Mobile number field',
		'사용안함'=>'Disabled',
		'필요한 경우'=>'When required,',
		'자동 등업'=>'Automatic role upgrade',
		'조건 설정'=>'Conditions',
		'총 합계 포인트'=>'Total points',
		'KBoard 게시글로 쌓은 포인트'=>'Points from KBoard posts',
		'KBoard 댓글로 쌓은 포인트'=>'Points from KBoard comments',
		'휴대폰 번호 설정'=>'Mobile number settings',
		'휴대폰 번호 필드'=>'Mobile number field',
		'알림 설정'=>'Notification settings',
		'알림 페이지'=>'Notification page',
		'KBoard 게시판 알림'=>'KBoard post notifications',
		'KBoard 댓글 알림'=>'KBoard comment notifications',
		'이메일 알림 받기 허용'=>'Allow email notifications',
		'SMS(알림톡) 알림 받기 허용'=>'Allow SMS/AlimTalk notifications',
		'이메일 알림 제목'=>'Email notification subject',
		'이메일 알림 내용'=>'Email notification content',
		'SMS 알림 내용'=>'SMS notification content',
		'중복확인 설정'=>'Duplicate checks',
		'아이디와 이메일의 경우 체크되어 있지 않아도 항상 중복확인을 사용합니다.'=>'Username and email always use duplicate checks.',
		'메일침프 API 키'=>'Mailchimp API key',
		'메일침프 List ID'=>'Mailchimp list ID',
		'메일침프 체크박스 필드'=>'Mailchimp checkbox field',
		'필수로 입력해주세요'=>'Required.',
		'메일침프 웹훅 주소'=>'Mailchimp webhook URL',
		'쪽지 등록하기'=>'Create message',
		'쪽지 내용'=>'Message',
		'쪽지 제목'=>'Message subject',
		'보낸 사용자'=>'Sender',
		'받는 사용자'=>'Recipient',
		'알림 등록하기'=>'Create notification',
		'알림 내용'=>'Notification',
		'알림 제목'=>'Notification subject',
		'강력한 비밀번호 사용'=>'Require strong passwords',
		'로그인 기록 저장'=>'Save login history',
		'사용자 리스트'=>'User list',
		'로그인 공격 보안'=>'Login brute-force protection',
		'복잡한 비밀번호를 반드시 사용하도록 합니다.'=>'Requires users to choose a strong password.',
		'이메일 인증 가입'=>'Email verification registration',
		'회원가입 시 입력한 이메일로 확인 메일을 전송해서 실제 사용하는 이메일인지 확인합니다.'=>'Sends a verification email to confirm the registered email address.',
		'※ 이메일 확인 전에는 로그인이 불가능합니다.'=>'Login is unavailable until the email is verified.',
		'※ 소셜 로그인에는 동작하지 않습니다.'=>'Does not apply to social login.',
		'인증 이메일 제목'=>'Verification email subject',
		'인증 이메일 내용'=>'Verification email content',
		'이메일 인증 완료 메일'=>'Verification completion email',
		'완료 이메일 제목'=>'Completion email subject',
		'완료 이메일 내용'=>'Completion email content',
		'SMS 보내기'=>'Send SMS',
		'받는사람'=>'Recipients',
		'등록된 번호 선택'=>'Select saved number',
		'대량 발송'=>'Bulk send',
		'SMS 발송 전 잔여건수를 반드시 확인해주세요.'=>'Check the remaining SMS balance before sending.',
		'전송'=>'Send',
		'쿠폰 내용'=>'Coupon',
		'쿠폰 이름'=>'Coupon name',
		'쿠폰 코드'=>'Coupon code',
		'쿠폰 코드 생성'=>'Generate coupon code',
		'사용 가능 상태'=>'Availability',
		'사용 가능'=>'Available',
		'만료됨'=>'Expired',
		'최대 사용 횟수'=>'Maximum uses',
		'현재까지의 사용 횟수'=>'Current use count',
		'사용 기간'=>'Validity period',
		'무제한'=>'Unlimited',
		'기간선택'=>'Select period',
		'적용 기준'=>'Discount type',
		'할인금액'=>'Discount amount',
		'할인율'=>'Discount rate',
		'적용 주기'=>'Application cycle',
		'모든 정기결제 적용'=>'Apply to all payments',
		'첫 결제만 적용'=>'First payment only',
		'적용 상품'=>'Applicable products',
		'상품이 없습니다'=>'No products',
		'주문 추가하기'=>'Add order',
		'상품 선택'=>'Select product',
		'가격'=>'Price',
		'시작일'=>'Start date',
		'만료일'=>'Expiration date',
		'사용자 아이디'=>'User ID',
		'사용자 역할(Role)'=>'User role',
		'역할 변경 없음'=>'No role change',
		'날짜'=>'Date',
		'사용자 편집'=>'Edit user',
		'주문자명'=>'Buyer name',
		'전화번호'=>'Phone number',
		'결제 상태'=>'Payment status',
		'결제됨'=>'Paid',
		'취소됨'=>'Cancelled',
		'전액 환불하기'=>'Refund in full',
		'계속사용'=>'Continue access',
		'1일'=>'1 day',
		'1주일'=>'1 week',
		'1개월'=>'1 month',
		'정기결제'=>'Subscription',
		'자동 결제 없음'=>'No automatic payment',
		'이용기간 만료 후 자동 결제'=>'Automatic payment after expiration',
		'정기결제 상태'=>'Subscription status',
		'진행중'=>'Active',
		'상품 내용'=>'Product content',
		'결제 정보'=>'Payment information',
		'결제 필드'=>'Payment fields',
		'고급 기능'=>'Advanced',
		'상품의 이름을 입력해주세요'=>'Enter the product name.',
		'상세 설명'=>'Detailed description',
		'요약 설명'=>'Summary',
		'썸네일'=>'Thumbnail',
		'이미지 선택'=>'Select image',
		'이미지 삭제'=>'Delete image',
		'이미지 갤러리'=>'Image gallery',
		'이미지 추가'=>'Add image',
		'상품 태그'=>'Product tags',
		'PG사 선택'=>'Select payment gateway',
		'선택하세요'=>'Select',
		'정기결제 기능을 사용하기 위해서는 빌링결제를 선택해주세요'=>'Select a billing payment gateway to enable subscriptions.',
		'가맹점 식별코드'=>'Merchant ID',
		'결제방식(Beta)'=>'Payment method (beta)',
		'빌링결제'=>'Billing payment',
		'일반결제 (실험적인 기능)'=>'Regular payment (experimental)',
		'빌링결제 PG사'=>'Billing payment gateway',
		'이니시스'=>'Inicis',
		'상점아이디(MID)'=>'Merchant ID (MID)',
		'PG 가입시 일반결제와 빌링결제 차이 알아보기'=>'Learn the difference between regular and billing payments',
		'코스모스팜은 아임포트 서비스와 연동해 쉽고 편리하게 정기결제 기능을 제공합니다.'=>'Cosmosfarm Members integrates with Iamport to provide subscription payments.',
		'실제 정기결제 기능을 사용하기 위해서 아임포트와 PG사 가입이 필요합니다.'=>'Register with Iamport and a payment gateway before enabling subscriptions.',
		'PG상점아이디'=>'Payment gateway merchant ID',
		'나이스정보통신'=>'NICE Information & Telecommunication',
		'KG이니시스(웹표준결제창)'=>'KG Inicis (web-standard window)',
		'NHN KCP 빌링결제(엔에이치엔한국사이버결제)'=>'NHN KCP billing payment',
		'[간편결제] 카카오페이'=>'[Easy payment] Kakao Pay',
		'[간편결제] 카카오페이(삭제예정)'=>'[Easy payment] Kakao Pay (deprecated)',
		'다날-신용카드/계좌이체/가상계좌'=>'Danal - Card / Bank transfer / Virtual account',
		'다날-휴대폰소액결제'=>'Danal - Mobile billing',
		'페이팔-Express Checkout'=>'PayPal - Express Checkout',
		'사전에 가입된 PG사를 선택해주세요.'=>'Select a payment gateway that has already been registered.',
		'나이스정보통신을 선택하면 보안 프로그램 설치 없이 PC, 맥, 모바일에서 결제 진행이 가능합니다.'=>'With NICE, payments work on desktop, Mac, and mobile without installing a security program.',
		'정기결제 테스트모드 설정 방법'=>'How to configure subscription test mode',
		'일반결제 PG사'=>'Regular payment gateway',
		'※ 반드시 서버에 SSL인증서가 설치되어 있고 항상 https로 접속되어야 합니다. 홈페이지를 https로 접속할 수 없다면 정기결제 기능을 사용해선 안됩니다.'=>'An SSL certificate and HTTPS access are required. Do not enable subscriptions if the site is not accessible over HTTPS.',
		'웹호스팅 무료 SSL 인증서 설치하기 방법'=>'How to install a free SSL certificate',
		'을 참고해서 웹호스팅에 SSL 인증서를 설치해주세요.'=>'and install an SSL certificate on the web host.',
		'정기결제 주문 페이지'=>'Subscription checkout page',
		'사용자가 상품을 결제하기 위해 표시되는 결제 페이지입니다.'=>'Page displayed when a user purchases a product.',
		'숏코드가 삽입된 페이지를 선택해주세요.'=>'Select the page containing the shortcode.',
		'다른 페이지와 겹치지 않게 새로운 페이지를 만들어주세요.'=>'Create a dedicated page that does not overlap with another page.',
		'파일을 편집해주세요.'=>' and edit it.',
		'비회원 주문시 동작'=>'Guest checkout behavior',
		'회원가입 및 로그인 사용자만 결제 가능'=>'Require registration and login for checkout',
		'결제 페이지에 회원가입 폼 표시'=>'Show registration form on checkout page',
		'비회원이 주문 페이지에 접근하면 어떻게 동작할지 선택합니다.'=>'Choose what happens when a visitor opens the checkout page.',
		'회원가입 폼을 표시하면 결제를 빠르게 진행할 수 있지만 회원가입 시 필수 정보를 받지 못할 수 있습니다.'=>'Showing the form speeds up checkout but may omit required registration fields.',
		'장단점을 비교해보고 선택하세요.'=>'Choose after considering the trade-offs.',
		'주문 목록 페이지'=>'Order history page',
		'사용자 본인이 결제한 내역을 확인할 수 있는 페이지입니다.'=>'Page where users can view their own payments.',
		'상품 목록 페이지'=>'Product list page',
		'등록된 상품의 전체 목록이 표시되는 상점 페이지입니다.'=>'Store page displaying all published products.',
		'상품 각각의 숏코드를 사용할 경우 상품 목록 페이지는 사용하지 않을 수 있습니다.'=>'If individual product shortcodes are used, the product-list page may be unnecessary.',
		'취소 및 환불 규정 페이지'=>'Cancellation and refund policy page',
		'상품 상세 페이지, 결제 페이지 등에 내용이 표시됩니다.'=>'The content is displayed on product and checkout pages.',
		'필요한 경우 메뉴에도 해당 페이지를 추가해주세요.'=>'Add this page to a menu if needed.',
		'결제 완료 페이지'=>'Payment completion page',
		'이전 페이지로 되돌아가기'=>'Return to previous page',
		'결제 완료 후 이동할 페이지를 선택합니다.'=>'Select the page shown after successful payment.',
		'구글과 페이스북의 결제 전환 전환추적 코드가 자동으로 삽입됩니다.'=>'Google and Facebook conversion tracking code is inserted automatically.',
		'레이아웃은'=>'Edit the layout at',
		'과 장단점을 비교해보고 선택하세요.'=>'Choose after considering the trade-offs.',
		'언제 어디서 로그인을 시도했는지 IP주소와 성공 여부 등 정보를 저장합니다.'=>'Records the IP address, time, and result of login attempts.',
		'에 Last login 시간을 표시합니다.'=>'Show the last login time in the user list.',
		'※ 로그인 기록 저장을 사용해주세요.'=>'Please enable login history.',
		'무차별 대입 공격(Brute Force Attack)을 차단하기 위해서 비밀번호를 연속해서 잘못 입력하면 잠시동안 로그인을 차단합니다.'=>'Temporarily blocks login after repeated incorrect passwords to prevent brute-force attacks.',
		'관리자 계정도 예외 없이 차단됩니다.'=>'Administrator accounts are also blocked.',
		'자동 로그아웃'=>'Automatic logout',
		'자동 로그아웃 후 로그인 페이지로 이동'=>'Log out automatically and redirect to login',
		'자동 로그아웃 후 원래 있던 페이지로 되돌아오기'=>'Log out automatically and return to the previous page',
		'동안 페이지 이동이 없으면 자동으로 로그아웃을 합니다.'=>'Automatically logs out after the selected period of inactivity.',
		'사용자의 활동이 없을 경우 개인정보 보호를 위해서 자동으로 로그아웃을 합니다.'=>'Logs users out automatically after inactivity to protect their privacy.',
		'너무 긴 시간을 설정하면 사용자의 브라우저에 따라서 제대로 동작하지 않을 수 있습니다.'=>'Very long periods may not work consistently in all browsers.',
		'1분'=>'1 minute',
		'2분'=>'2 minutes',
		'3분'=>'3 minutes',
		'4분'=>'4 minutes',
		'5분'=>'5 minutes',
		'6분'=>'6 minutes',
		'7분'=>'7 minutes',
		'8분'=>'8 minutes',
		'9분'=>'9 minutes',
		'10분'=>'10 minutes',
		'15분'=>'15 minutes',
		'20분'=>'20 minutes',
		'30분'=>'30 minutes',
		'40분'=>'40 minutes',
		'50분'=>'50 minutes',
		'1시간'=>'1 hour',
		'2시간'=>'2 hours',
		'3시간'=>'3 hours',
		'4시간'=>'4 hours',
		'5시간'=>'5 hours',
		'6시간'=>'6 hours',
		'개인정보 활동 기록 저장'=>'Privacy activity log',
		'본인 또는 관리자가 계정을 조회하거나 업데이트한 시간, IP주소 등 정보를 저장합니다.'=>'Records the time and IP address when a user or administrator views or updates an account.',
		'폐쇄형 홈페이지'=>'Members-only website',
		'메인 페이지를 포함해서 모든 페이지를 로그인한 사용자만 접근할 수 있도록 합니다.'=>'Restricts every page, including the homepage, to logged-in users.',
		'모든 페이지에서 로그인하지 않은 사용자는 자동으로 로그인 페이지로 이동합니다.'=>'Visitors are redirected to the login page from all pages.',
		'설정에서 로그인 페이지가 선택되어 있어야 실제로 동작합니다.'=>'A login page must be selected in Settings for this to work.',
		'필터를 사용해서 접근가능한 페이지를 편집할 수 있습니다.'=>'Use this filter to edit pages that remain accessible.',
		'에 마지막 로그인 시간을 표시합니다.'=>' — shows the last login time.',
		'본인 또는 관리자가 계정을 조회하거나 업데이트한 시간, IP주소 등 정보를 저장합니다.'=>'Records the time and IP address when a user or administrator views or updates an account.',
		'본인 또는 관리자가 Account를 조회하거나 업데이트한 시간, IP주소 등 정보를 저장합니다.'=>'Records the time and IP address when a user or administrator views or updates an account.',
		'Account를 조회하거나 업데이트한 시간, IP주소 등 정보를 저장합니다.'=>'views or updates an account, including the time and IP address.',
		'본인 또는 관리자가'=>'Records when a user or administrator',
		'를 조회하거나 업데이트한 시간, IP주소 등 정보를 저장합니다.'=>' views or updates an account, including the time and IP address.',
		'아임포트'=>'Iamport',
		'아임포트는 국내외 주요 PG사와의 연동을 지원합니다.'=>'Iamport supports major domestic and international payment gateways.',
		'코스모스팜은 아임포트 서비스와 연동해 쉽고 편리하게 본인인증 기능을 제공합니다.'=>'Cosmosfarm Members integrates with Iamport to provide identity verification.',
		'실제 본인인증 기능을 사용하기 위해서 아임포트와 PG사 가입이 필요합니다.'=>'Register with Iamport and a payment gateway before using identity verification.',
		'PG사 가입은 아임포트에 문의해주세요.'=>'Contact Iamport for payment-gateway registration.',
		'아임포트에 로그인 후'=>'After signing in to Iamport,',
		'시스템설정'=>'System settings',
		'에 있는 정보를 입력해주세요.'=>'and enter the required information.',
		'본인인증 사용'=>'Enable identity verification',
		'선택된 나이 이상만 인증을 허용합니다. 미성년자의 본인인증을 제한할 수 있습니다.'=>'Allow verification only for users above the selected age.',
		'후 확인된 실명을 선택된 필드에 저장합니다. 원하는 필드가 없다면 새로 추가해주세요.'=>' stores the verified real name in the selected field. Add a field if needed.',
		'후 확인된 성별을 선택된 필드에 저장합니다. 원하는 필드가 없다면 새로 추가해주세요.'=>' stores the verified gender in the selected field. Add a field if needed.',
		'후 확인된 생년월일을 선택된 필드에 저장합니다. 원하는 필드가 없다면 새로 추가해주세요.'=>' stores the verified birth date in the selected field. Add a field if needed.',
		'후 확인된 통신사를 선택된 필드에 저장합니다. 원하는 필드가 없다면 새로 추가해주세요.'=>' stores the verified mobile carrier in the selected field. Add a field if needed.',
		'후 확인된 휴대폰번호를 선택된 필드에 저장합니다. 원하는 필드가 없다면 새로 추가해주세요.'=>' stores the verified mobile number in the selected field. Add a field if needed.',
		'이름'=>'First name',
		'별명'=>'Nickname',
		'휴대전화'=>'Mobile phone',
		'학교'=>'School',
		'전공'=>'Major',
		'희망과외지역'=>'Preferred tutoring area',
		'그외 지역'=>'Other region',
		'희망하는 과외장소'=>'Preferred tutoring location',
	];
	uksort($translations,static function($left,$right){
		return strlen($right)<=>strlen($left);
	});
	return $translations;
}

function cosmosfarm_members_translate_admin_output($buffer){
	$translations=cosmosfarm_members_admin_translations();
	$translated=preg_replace_callback('/(?<=>)([^<]+)(?=<)/u',static function($match) use ($translations){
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

	$translated=preg_replace_callback('/\b(title|alt|placeholder|value)="([^"]+)"/u',static function($match) use ($translations){
		return $match[1].'="'.($translations[trim($match[2])]??$match[2]).'"';
	},$translated);
	$translated=preg_replace_callback('/만(\\d+)세 이상 인증/u',static function($match){
		return $match[1].' year'.($match[1]==='1'?'':'s').' or older';
	},$translated);
	$title_translations=[
		'설정 ‹'=>'Settings ‹',
		'회원가입관리 ‹'=>'Member Registration ‹',
	];
	return strtr($translated,$title_translations);
}

function cosmosfarm_members_start_admin_translation(){
	$page=isset($_GET['page'])?sanitize_key(wp_unslash($_GET['page'])):'';
	$locale=determine_locale();
	if(is_admin() && str_starts_with($page,'cosmosfarm') && str_starts_with($locale,'en')){
		ob_start('cosmosfarm_members_translate_admin_output');
	}
}
add_action('admin_init','cosmosfarm_members_start_admin_translation',1);

add_filter('admin_title',function($title){
	$page=isset($_GET['page'])?sanitize_key(wp_unslash($_GET['page'])):'';
	if(str_starts_with($page,'cosmosfarm') && str_starts_with(determine_locale(),'en')){
		$names=[
			'cosmosfarm_members_setting'=>'Settings',
			'cosmosfarm_members_policy_service'=>'Terms of Service',
			'cosmosfarm_members_policy_privacy'=>'Privacy Policy',
			'cosmosfarm_members_verify_email'=>'Email Verification',
			'cosmosfarm_members_change_role'=>'Automatic Role Upgrade',
			'cosmosfarm_members_certification'=>'Identity Verification',
			'cosmosfarm_members_security'=>'Security',
			'cosmosfarm_members_exists_check'=>'Duplicate Checks',
			'cosmosfarm_members_sms_setting'=>'SMS / AlimTalk',
			'cosmosfarm_members_communication'=>'Communication',
			'cosmosfarm_members_notification'=>'Notifications',
			'cosmosfarm_members_message'=>'Messages',
		];
		if(isset($names[$page])){
			$title=preg_replace('/^[^‹]+‹/u',$names[$page].' ‹',$title,1);
		}
	}
	return $title;
},20);

add_action('admin_head',function(){
	$page=isset($_GET['page'])?sanitize_key(wp_unslash($_GET['page'])):'';
	if(!str_starts_with($page,'cosmosfarm') || !str_starts_with(determine_locale(),'en'))return;
	?>
	<script>
	(function(){
		var titles={
			cosmosfarm_members_setting:'Settings',
			cosmosfarm_members_policy_service:'Terms of Service',
			cosmosfarm_members_policy_privacy:'Privacy Policy',
			cosmosfarm_members_verify_email:'Email Verification',
			cosmosfarm_members_change_role:'Automatic Role Upgrade',
			cosmosfarm_members_certification:'Identity Verification',
			cosmosfarm_members_security:'Security',
			cosmosfarm_members_exists_check:'Duplicate Checks',
			cosmosfarm_members_sms_setting:'SMS / AlimTalk',
			cosmosfarm_members_communication:'Communication',
			cosmosfarm_members_notification:'Notifications',
			cosmosfarm_members_message:'Messages'
		};
		var page=<?php echo wp_json_encode($page)?>;
		if(titles[page]) document.title=document.title.replace(/^[^‹]+‹/u,titles[page]+' ‹');
	})();
	</script>
	<?php
},99);

add_action('wp_login', 'cosmosfarm_members_subscription_again');
add_action('cosmosfarm_members_subscription_again', 'cosmosfarm_members_subscription_again');
function cosmosfarm_members_subscription_again($user_login='', $user=''){
	global $cosmosfarm_members_controller;
	
	$option = get_cosmosfarm_members_option();
	if($option->subscription_checkout_page_id){
		$subscription_order = new Cosmosfarm_Members_Subscription_Order();
		$args = array(
			'post_type'      => $subscription_order->post_type,
			'order'          => 'DESC',
			'orderby'        => 'ID',
			'posts_per_page' => '-1',
			'meta_query'     => array(
				array(
					'key'     => 'end_datetime',
					'value'   => date('YmdHis', current_time('timestamp')),
					'compare' => '<='
				),
				array(
					'key'     => 'subscription_next',
					'value'   => 'wait',
					'compare' => '='
				)
			)
		);
		$query = new WP_Query($args);
		foreach($query->posts as $post){
			$cosmosfarm_members_controller->subscription_again($post->ID);
		}
	}
}

add_action('admin_init', 'cosmosfarm_members_admin_init');
function cosmosfarm_members_admin_init(){
	global $pagenow;
	
	include_once 'class/Cosmosfarm_Members_Meta_Box.class.php';
	$cosmosfarm_members_meta_box = new Cosmosfarm_Members_Meta_Box();
	
	// 정기결제 상품이라면 포스트 편집 화면이 아니라 상품 편집 화면으로 이동한다.
	if($pagenow == 'post.php' && isset($_GET['post'])){
		$post = intval($_GET['post']);
		
		if(get_post_type($post) == 'cosmosfarm_product'){
			$action = isset($_GET['action']) ? $_GET['action'] : '';
			
			if($action != 'elementor'){
				wp_redirect(admin_url("admin.php?page=cosmosfarm_subscription_product&product_id={$post}"));
				exit;
			}
		}
	}
}

add_action('wp_enqueue_scripts', 'cosmosfarm_members_scripts', 999);
function cosmosfarm_members_scripts(){
	$option = get_cosmosfarm_members_option();
	
	wp_enqueue_script('cosmosfarm-members-script', COSMOSFARM_MEMBERS_URL . '/assets/js/script.js', array('jquery'), COSMOSFARM_MEMBERS_VERSION, true);
	wp_enqueue_script("cosmosfarm-members-{$option->skin}", COSMOSFARM_MEMBERS_URL . "/skin/{$option->skin}/script.js", array('jquery'), COSMOSFARM_MEMBERS_VERSION, true);
	wp_enqueue_style("cosmosfarm-members-{$option->skin}", COSMOSFARM_MEMBERS_URL . "/skin/{$option->skin}/style.css", array(), COSMOSFARM_MEMBERS_VERSION);
	
	// jQuery lightSlider 등록
	wp_register_style('lightslider', COSMOSFARM_MEMBERS_URL . '/assets/lightslider/css/lightslider.css', array(), '1.1.6');
	wp_register_script('lightslider', COSMOSFARM_MEMBERS_URL . '/assets/lightslider/js/lightslider.js', array('jquery'), '1.1.6', true);
	
	// jQuery lightGallery 등록
	wp_register_style('lightgallery', COSMOSFARM_MEMBERS_URL . "/assets/lightgallery/css/lightgallery.min.css", array(), '1.6.12');
	wp_register_script('lightgallery', COSMOSFARM_MEMBERS_URL . "/assets/lightgallery/js/lightgallery.min.js", array('jquery'), '1.6.12', true);
	wp_register_script('lg-zoom', COSMOSFARM_MEMBERS_URL . "/assets/lightgallery/js/lg-zoom.min.js", array(), '1.1.0', true);
	
	// 스크립트 등록
	wp_register_script('daum-postcode', 'https://t1.kakaocdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js', array('jquery'), null, true);
	wp_register_script('iamport-payment', 'https://cdn.iamport.kr/js/iamport.payment-1.1.7.js', array('jquery'), '1.1.7');
	wp_register_script('cosmosfarm-members-subscription', COSMOSFARM_MEMBERS_URL . '/assets/js/subscription.js', array('iamport-payment'), COSMOSFARM_MEMBERS_VERSION, true);
	
	// 스타일 등록
	wp_register_style('jquery-flick-style', COSMOSFARM_MEMBERS_URL . "/assets/css/jquery-ui.css", array(), '1.12.1');
	
	// 설정 등록
	$localize = array(
		'ajax_nonce' => wp_create_nonce('cosmosfarm-members-check-ajax-referer'),
		'home_url' => home_url('/', 'relative'),
		'site_url' => site_url('/', 'relative'),
		'post_url' => admin_url('/admin-post.php', 'relative'),
		'ajax_url' => admin_url('/admin-ajax.php', 'relative'),
		'locale' => get_cosmosfarm_members_locale(),
		'postcode_service_disabled' => $option->postcode_service_disabled,
		'use_postcode_service_iframe' => $option->use_postcode_service_iframe,
		'use_strong_password' => $option->use_strong_password,
		'use_certification' => $option->use_certification,
		'certified_phone' => COSMOSFARM_MEMBERS_CERTIFIED_PHONE,
		'certification_min_age' => $option->certification_min_age,
		'certification_name_field' => $option->certification_name_field,
		'certification_gender_field' => $option->certification_gender_field,
		'certification_birth_field' => $option->certification_birth_field,
		'certification_carrier_field' => $option->certification_carrier_field,
		'certification_phone_field' => $option->certification_phone_field,
		'iamport_id' => $option->iamport_id,
	);
	wp_localize_script("cosmosfarm-members-{$option->skin}", 'cosmosfarm_members_settings', $localize);
	
	// 번역 등록
	$localize = array(
		'please_enter_the_postcode' => __('Please enter the postcode.', 'cosmosfarm-members'),
		'please_wait' => __('Please wait.', 'cosmosfarm-members'),
		'yes' => __('Yes', 'cosmosfarm-members'),
		'no' => __('No', 'cosmosfarm-members'),
		'password_must_consist_of_8_digits' => __('Password must consist of 8 digits, including English, numbers and special characters.', 'cosmosfarm-members'),
		'your_password_is_different' => __('Your password is different.', 'cosmosfarm-members'),
		'please_enter_your_password_without_spaces' => __('Please enter your password without spaces.', 'cosmosfarm-members'),
		'it_is_a_safe_password' => __('It is a safe password.', 'cosmosfarm-members'),
		'male' => __('Male', 'cosmosfarm-members'),
		'female' => __('Female', 'cosmosfarm-members'),
		'certificate_completed' => __('Certificate Completed', 'cosmosfarm-members'),
		'please_fill_out_this_field' => __('Please fill out this field.', 'cosmosfarm-members'),
		'available' => __('Available.', 'cosmosfarm-members'),
		'not_available' => __('Not available.', 'cosmosfarm-members'),
		'already_in_use' => __('Already in use.', 'cosmosfarm-members'),
		'are_you_sure_you_want_to_delete' => __('Are you sure you want to delete?', 'cosmosfarm-members'),
		'no_notifications_found' => __('No notifications found.', 'cosmosfarm-members'),
		'no_messages_found' => __('No messages found.', 'cosmosfarm-members'),
		'no_orders_found' => __('No orders found.', 'cosmosfarm-members'),
		'no_users_found' => __('No users found.', 'cosmosfarm-members'),
		'please_agree' => __('Please agree.', 'cosmosfarm-members'),
		'place_order' => __('Place order', 'cosmosfarm-members'),
		'required' => __('%s is required.', 'cosmosfarm-members'),
		'this_page_will_refresh_do_you_want_to_continue' => __('This page will refresh. Do you want to continue?', 'cosmosfarm-members'),
	);
	wp_localize_script("cosmosfarm-members-{$option->skin}", 'cosmosfarm_members_localize_strings', $localize);
}

add_action('admin_enqueue_scripts', 'cosmosfarm_members_admin_scripts', 999);
function cosmosfarm_members_admin_scripts(){
	$option = get_cosmosfarm_members_option();
	
	wp_enqueue_script('cosmosfarm-members-admin-script', COSMOSFARM_MEMBERS_URL . '/assets/js/admin.js', array('jquery'), COSMOSFARM_MEMBERS_VERSION, true);
	wp_enqueue_style('cosmosfarm-members-admin', COSMOSFARM_MEMBERS_URL . '/admin/admin.css', array(), COSMOSFARM_MEMBERS_VERSION);
	
	$localize = array(
			'ajax_nonce' => wp_create_nonce('cosmosfarm-members-check-ajax-referer'),
			'home_url' => home_url('/', 'relative'),
			'site_url' => site_url('/', 'relative'),
			'post_url' => admin_url('admin-post.php'),
			'ajax_url' => admin_url('admin-ajax.php'),
			'locale' => get_cosmosfarm_members_locale()
	);
	wp_localize_script('cosmosfarm-members-admin-script', 'cosmosfarm_members_admin_settings', $localize);
}

add_action('admin_notices', 'cosmosfarm_members_admin_notices');
function cosmosfarm_members_admin_notices(){
	$screen = get_current_screen();
	if(!defined('WPMEM_VERSION') && $screen->id != 'update'){
		$action = 'install-plugin';
		$plugin = 'wp-members';
		$install_url = wp_nonce_url(add_query_arg(array('action'=>$action, 'plugin'=>$plugin), admin_url('update.php')), $action.'_'.$plugin);
		$message = sprintf('코스모스팜 회원관리 사용을 위해서는 먼저 <a href="%s">WP-Members</a> 플러그인을 설치하고 활성화해주세요.', $install_url);
		
		$class = 'notice notice-error';
		printf('<div class="%1$s"><p>%2$s</p></div>', $class, $message);
	}
}

/**
 * 정기결제 상품 상세페이지에서 사용될 이미지 사이즈를 설정한다.
 */
add_action('after_setup_theme', 'cosmosfarm_members_after_setup_theme');
function cosmosfarm_members_after_setup_theme(){
	add_image_size('cosmosfarm-product-thumbnail', 200, 200, true);
	add_image_size('cosmosfarm-product-large', 800, 533, true);
}

function cosmosfarm_members_menu_item($args){
	$item = new stdClass();
	$item->ID = 10000000 + (isset($args['order']) ? $args['order'] : 0);
	$item->db_id = $item->ID;
	$item->title = isset($args['title']) ? $args['title'] : '';
	$item->url = isset($args['url']) ? $args['url'] : '';
	$item->menu_order = $item->ID;
	$item->menu_item_parent = 0;
	$item->post_parent = 0;
	$item->type = 'custom';
	$item->object = 'custom';
	$item->object_id = '';
	$item->classes = isset($args['classes']) ? $args['classes'] : array();
	$item->target = '';
	$item->attr_title = '';
	$item->description = '';
	$item->xfn = '';
	$item->status = '';
	return $item;
}

/**
 * 주소 규칙을 추가한다.
 */
function cosmosfarm_members_rewrite_rule($page=''){
	$option = get_cosmosfarm_members_option();
	
	if($option->user_profile_page_id && get_option('permalink_structure')){
		$post = get_post($option->user_profile_page_id);

		add_rewrite_tag("%profile_id%", '([^&]+)');
		
		add_rewrite_rule(sprintf('^%s/([0-9]+)/?', $post->post_name), sprintf('index.php?page_id=%s&profile_id=$matches[1]', $post->ID), 'top');
	}
}

/**
 * 상품 포스트 타입을 등록한다.
 */
function cosmosfarm_members_register_post_type_product(){
	global $wp_post_types;
	
	$post_type = cosmosfarm_members_subscription_product()->post_type;
	
	$args = array(
		'labels'       => array('name'=>'정기결제 상품'),
		'public'       => true,
		'rewrite'      => array('slug'=>'cosmosfarm-product'),
		'supports'     => array('comments'),
		'show_in_menu' => false,
		'has_archive'  => true
	);
	
	$cosmosfarm_product = new WP_Post_Type($post_type, $args);
	$cosmosfarm_product->add_supports();
	$cosmosfarm_product->add_rewrite_rules();
	
	$wp_post_types[$post_type] = $cosmosfarm_product;
	
	/*
	register_post_type($post_type, array(
		
		'show_ui'      => false,
		'public'       => true,
		'rewrite'      => array('slug'=>'cosmosfarm-product'),
		'supports'     => array('comments'),
		'show_in_menu' => false,
		'has_archive'  => true
	));
	*/
	
	register_taxonomy('cosmosfarm_product_tag', $post_type, array(
		'public'       => true,
		'rewrite'      => array('slug'=>'cosmosfarm-product-tag'),
		'hierarchical' => true
	));
}

/**
 * 별점을 반환한다.
 */
function cosmosfarm_members_star_rating_display($rating, $format='<span class="cosmosfarm-members-star-rating">%s</span>'){
	wp_enqueue_style('dashicons');
	
	$rating = round($rating);
	$display = '';
	
	switch($rating){
		case 5: $display = '<span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span>'; break;
		case 4: $display = '<span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-empty"></span>'; break;
		case 3: $display = '<span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span>'; break;
		case 2: $display = '<span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span>'; break;
		case 1: $display = '<span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span>'; break;
		default: $display = '<span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span><span class="dashicons dashicons-star-empty"></span>'; break;
	}
	return sprintf($format, $display);
}

function get_cosmosfarm_menu_add_login(){
	$menu_add_login = get_option('cosmosfarm_menu_add_login', '');
	return stripslashes($menu_add_login);
}

function get_cosmosfarm_login_menus(){
	$login_menus = get_option('cosmosfarm_login_menus', array());
	return $login_menus;
}

function get_cosmosfarm_policy_service_content(){
	$policy_service = get_option('cosmosfarm_members_policy_service', '');
	return stripslashes($policy_service);
}

function get_cosmosfarm_policy_privacy_content(){
	$policy_privacy = get_option('cosmosfarm_members_policy_privacy', '');
	return stripslashes($policy_privacy);
}

function get_cosmosfarm_members_option(){
	global $cosmosfarm_members_option;
	if($cosmosfarm_members_option === null){
		$cosmosfarm_members_option = new Cosmosfarm_Members_Option();
	}
	return $cosmosfarm_members_option;
}

function get_cosmosfarm_members_sms(){
	global $cosmosfarm_members_sms;
	if($cosmosfarm_members_sms === null){
		$cosmosfarm_members_sms = new Cosmosfarm_Members_Sms();
	}
	return $cosmosfarm_members_sms;
}

function get_cosmosfarm_members_profile_url(){
	$option = get_cosmosfarm_members_option();
	
	$profile_url = '';
	if($option->account_page_id || $option->account_page_url){
		if($option->account_page_id){
			$profile_url = get_permalink($option->account_page_id);
		}
		else if($option->account_page_url){
			$profile_url = $option->account_page_url;
		}
	}
	else if(wpmem_profile_url()){
		$profile_url = wpmem_profile_url();
	}
	return esc_url_raw($profile_url);
}

function get_cosmosfarm_members_notifications_url($args=array()){
	$option = get_cosmosfarm_members_option();
	
	$url = '';
	if($option->notifications_page_id){
		$url = get_permalink($option->notifications_page_id);
		$url = add_query_arg($args, $url);
	}
	return esc_url_raw($url);
}

function get_cosmosfarm_members_messages_url($args=array()){
	$option = get_cosmosfarm_members_option();
	
	$url = '';
	if($option->messages_page_id){
		$url = get_permalink($option->messages_page_id);
		$url = add_query_arg($args, $url);
	}
	return esc_url_raw($url);
}

/**
 * 주문 목록 페이지 주소
 */
function get_cosmosfarm_members_orders_url($args=array()){
	$option = get_cosmosfarm_members_option();
	
	$url = '';
	if($option->subscription_orders_page_id){
		$url = get_permalink($option->subscription_orders_page_id);
		$url = add_query_arg($args, $url);
	}
	return esc_url_raw($url);
}

/**
 * 상품 목록 페이지 주소
 */
function get_cosmosfarm_members_product_list_url($args=array()){
	$option = get_cosmosfarm_members_option();
	
	$url = '';
	if($option->subscription_product_list_page_id){
		$url = get_permalink($option->subscription_product_list_page_id);
		$url = add_query_arg($args, $url);
	}
	return esc_url_raw($url);
}

/**
 * 회원 리스트 페이지 주소
 */
function get_cosmosfarm_members_users_url($args=array()){
	$option = get_cosmosfarm_members_option();
	
	$url = '';
	if($option->users_page_id){
		$url = get_permalink($option->users_page_id);
		$url = add_query_arg($args, $url);
	}
	return esc_url_raw($url);
}

/**
 * 회원 공개 프로필 주소
 */
function get_cosmosfarm_members_user_profile_url($user_id='', $args=array()){
	$option = get_cosmosfarm_members_option();
	
	$url = '';
	if($option->user_profile_page_id){
		if(!$user_id){
			$user_id = get_current_user_id();
		}
		
		if(get_option('permalink_structure')){
			$url = sprintf('%s/%s', untrailingslashit(get_permalink($option->user_profile_page_id)), $user_id);
		}
		else{
			$url = add_query_arg(array('profile_id'=>$user_id), get_permalink($option->user_profile_page_id));
		}
		
		$url = add_query_arg($args, $url);
	}
	return esc_url_raw($url);
}

add_shortcode('cosmosfarm_members_login_url', 'get_cosmosfarm_members_login_url');
function get_cosmosfarm_members_login_url($args=array()){
	if(is_array($args) && isset($args['redirect']) && $args['redirect']){
		$redirect = $args['redirect'];
	}
	else if(is_array($args) && isset($args['redirect_query_var']) && $args['redirect_query_var'] && isset($_REQUEST[$args['redirect_query_var']]) && $_REQUEST[$args['redirect_query_var']]){
		$redirect = $_REQUEST[$args['redirect_query_var']];
	}
	else if(is_string($args) && $args){
		$redirect = $redirect;
	}
	else{
		$redirect = $_SERVER['REQUEST_URI'];
	}
	
	return wp_login_url($redirect);
}

add_shortcode('cosmosfarm_members_logout_url', 'get_cosmosfarm_members_logout_url');
function get_cosmosfarm_members_logout_url($args=array()){
	if(is_array($args) && isset($args['redirect']) && $args['redirect']){
		$redirect = $args['redirect'];
	}
	else if(is_array($args) && isset($args['redirect_query_var']) && $args['redirect_query_var'] && isset($_REQUEST[$args['redirect_query_var']]) && $_REQUEST[$args['redirect_query_var']]){
		$redirect = $_REQUEST[$args['redirect_query_var']];
	}
	else if(is_string($args) && $args){
		$redirect = $redirect;
	}
	else{
		$redirect = $_SERVER['REQUEST_URI'];
	}
	
	return wp_logout_url($redirect);
}

function get_cosmosfarm_members_file_handler(){
	if(!class_exists('Cosmosfarm_Members_File_Handler')){
		include_once COSMOSFARM_MEMBERS_DIR_PATH . '/class/Cosmosfarm_Members_File_Handler.class.php';
	}
	return new Cosmosfarm_Members_File_Handler();
}

function get_cosmosfarm_members_locale(){
	return apply_filters('cosmosfarm_members_locale', get_locale());
}

function get_cosmosfarm_members_news_list(){
	
	$news_list = get_transient('cosmosfarm_members_news_list');
	
	if($news_list){
		return $news_list;
	}
	
	$response = wp_remote_get('http://updates.wp-kboard.com/v1/AUTH_3529e134-c9d7-4172-8338-f64309faa5e5/kboard/news.json');
	
	if(!is_wp_error($response) && isset($response['body']) && $response['body']){
		$news_list = json_decode($response['body']);
	}
	else{
		$news_list = array();
	}
	
	set_transient('cosmosfarm_members_news_list', $news_list, 60*60);
	
	return $news_list;
}

/**
 * 정기결제 타입을 반환한다. (일반결제/빌링결제)
 * @return string
 */
function get_cosmosfarm_members_subscription_pg_type(){
	$subscription_pg_type = 'billing';
	$option = get_cosmosfarm_members_option();
	if($option->subscription_pg_type){
		$subscription_pg_type = $option->subscription_pg_type;
	}
	return apply_filters('cosmosfarm_members_subscription_pg_type', $subscription_pg_type);
}

/**
 * 취소 및 환불 규정 내용을 반환한다.
 */
function get_cosmosfarm_members_subscription_cancellation_refund_policy_content(){
	$content = '';
	$option = get_cosmosfarm_members_option();
	if($option->subscription_cancellation_refund_policy_page_id){
		$page = get_post($option->subscription_cancellation_refund_policy_page_id);
		$content = $page->post_content;
	}
	return apply_filters('cosmosfarm_members_subscription_cancellation_refund_policy_content', $content);
}

/**
 * 아임포트 PG 설정 목록을 반환한다.
 */
function get_cosmosfarm_members_subscription_iamport_pg_list(){
	$iamport_pg_list = new stdClass();
	$iamport_pg_list->card = (object) array('title'=>'신용카드', 'iamport_id'=>'', 'pg'=>'');
	return apply_filters('cosmosfarm_members_subscription_iamport_pg_list', $iamport_pg_list);
}

/**
 * 초기화된 정기결제 상품 인스턴스를 반환한다.
 * @return Cosmosfarm_Members_Subscription_Product
 */
function cosmosfarm_members_subscription_product(){
	global $cosmosfarm_members_subscription_product;
	if($cosmosfarm_members_subscription_product === null){
		$cosmosfarm_members_subscription_product = new Cosmosfarm_Members_Subscription_Product();
	}
	return $cosmosfarm_members_subscription_product;
}

function cosmosfarm_members_currency_format($value, $format='%s원'){
	return sprintf(apply_filters('cosmosfarm_members_currency_format', $format), number_format($value));
}

/**
 * 이메일을 전송한다.
 */
function cosmosfarm_members_send_email($args=array()){
	$args = array_merge(array(
		'to' => '',
		'subject' => '',
		'message' => '',
	), $args);
	
	if(!$args['to']){
		return false;
	}
	
	if(!$args['subject']){
		return false;
	}
	
	$mail = new Cosmosfarm_Members_Mail();
	return $mail->send($args);
}

function cosmosfarm_members_send_verify_email($user, $verify_code=''){
	if($user->ID && $user->user_email){
		
		if(!$verify_code) $verify_code = md5(uniqid());
		$option = get_cosmosfarm_members_option();
		
		if($option->verify_email_title && $option->verify_email_content){
			
			$blogname = get_option('blogname');
			$home_url = home_url();
			$verify_email_url = home_url('?action=cosmosfarm_members_verify_email_confirm&verify_code='.$verify_code);
			
			$subject = str_replace('[blogname]', $blogname, $option->verify_email_title);
			$subject = str_replace('[home_url]', sprintf('<a href="%s" target="_blank">%s</a>', $home_url, $home_url), $subject);
			$subject = str_replace('[verify_email_url]', sprintf('<a href="%s" target="_blank">%s</a>', $verify_email_url, $verify_email_url), $subject);
			
			$message = str_replace('[blogname]', $blogname, $option->verify_email_content);
			$message = str_replace('[home_url]', sprintf('<a href="%s" target="_blank">%s</a>', $home_url, $home_url), $message);
			$message = str_replace('[verify_email_url]', sprintf('<a href="%s" target="_blank">%s</a>', $verify_email_url, $verify_email_url), $message);
			
			if($option->allow_email_login){
				$subject = str_replace('[id_or_email]', $user->user_email, $subject);
				$message = str_replace('[id_or_email]', $user->user_email, $message);
			}
			else{
				$subject = str_replace('[id_or_email]', $user->display_name, $subject);
				$message = str_replace('[id_or_email]', $user->display_name, $message);
			}
			
			$verify_email = array(
				'to' => $user->user_email,
				'subject' => $subject,
				'message' => $message,
			);
			$verify_email = apply_filters('cosmosfarm_members_send_verify_email', $verify_email, $user);
			
			$mail = new Cosmosfarm_Members_Mail();
			$mail->send($verify_email);
		}
	}
	return $verify_code;
}

function cosmosfarm_members_send_confirmed_email($user){
	if($user->ID && $user->user_email){
		$option = get_cosmosfarm_members_option();
		
		if($option->confirmed_email_title && $option->confirmed_email_content){
			
			$blogname = get_option('blogname');
			$home_url = home_url();
			
			$subject = str_replace('[blogname]', $blogname, $option->confirmed_email_title);
			$subject = str_replace('[home_url]', sprintf('<a href="%s" target="_blank">%s</a>', $home_url, $home_url), $subject);
			
			$message = str_replace('[blogname]', $blogname, $option->confirmed_email_content);
			$message = str_replace('[home_url]', sprintf('<a href="%s" target="_blank">%s</a>', $home_url, $home_url), $message);
			
			if($option->allow_email_login){
				$subject = str_replace('[id_or_email]', $user->user_email, $subject);
				$message = str_replace('[id_or_email]', $user->user_email, $message);
			}
			else{
				$subject = str_replace('[id_or_email]', $user->display_name, $subject);
				$message = str_replace('[id_or_email]', $user->display_name, $message);
			}
			
			$confirmed_email = array(
				'to' => $user->user_email,
				'subject' => $subject,
				'message' => $message,
			);
			$confirmed_email = apply_filters('cosmosfarm_members_send_confirmed_email', $confirmed_email, $user);
			
			$mail = new Cosmosfarm_Members_Mail();
			$mail->send($confirmed_email);
		}
	}
}

function cosmosfarm_members_send_message($args=array()){
	$args = array_merge(array(
		'from_user_id' => '', // required
		'to_user_id'   => '', // required
		'title'        => '',
		'content'      => '', // required
		'item_type'    => '',
		'meta_input'   => array(),
	), $args);
	
	$message = new Cosmosfarm_Members_Message();
	return $message->create($args);
}

function cosmosfarm_members_send_notification($args=array()){
	$args = array_merge(array(
		'from_user_id' => '',
		'to_user_id'   => '', // required
		'title'        => '',
		'content'      => '', // required
		'item_type'    => '',
		'meta_input'   => array(),
	), $args);
	
	$notification = new Cosmosfarm_Members_Notification();
	return $notification->create($args);
}

function cosmosfarm_members_skins(){
	$dir = COSMOSFARM_MEMBERS_DIR_PATH . '/skin';
	if($dh = opendir($dir)){
		while(($name = readdir($dh)) !== false){
			if($name == "." || $name == ".." || $name == "readme.txt" || $name == ".git") continue;
			$skin = new stdClass();
			$skin->name = $name;
			$skin->dir = COSMOSFARM_MEMBERS_DIR_PATH . "/skin/{$name}";
			$skin->url = COSMOSFARM_MEMBERS_URL . "/skin/{$name}";
			$ist[$name] = $skin;
		}
	}
	closedir($dh);
	return apply_filters('cosmosfarm_members_skin_list', $ist);
}

function cosmosfarm_members_user_value_exists($meta_key, $meta_value, $skip_user_id=''){
	global $wpdb;
	
	if($meta_value){
		if(in_array($meta_key, array('username', 'user_login', 'user_nicename', 'user_email', 'user_url', 'display_name'))){
			if($meta_key == 'username') $meta_key = 'user_login';
			$meta_value = esc_sql($meta_value);
			
			$where = "`$meta_key`='$meta_value'";
			
			if($skip_user_id && is_array($skip_user_id)){
				$where .= " AND `ID` NOT IN (".implode(',', $skip_user_id).")";
			}
			else if($skip_user_id){
				$where .= " AND `ID`!='{$skip_user_id}'";
			}
			
			$count = $wpdb->get_var("SELECT COUNT(*) FROM `$wpdb->users` WHERE {$where}");
			if($count) return true;
		}
		else{
			$meta_key = esc_sql($meta_key);
			$meta_value = esc_sql($meta_value);
			
			$where = "`meta_key`='$meta_key' AND `meta_value`='$meta_value'";
			
			if($skip_user_id && is_array($skip_user_id)){
				$where .= " AND `user_id` NOT IN (".implode(',', $skip_user_id).")";
			}
			else if($skip_user_id){
				$where .= " AND `user_id`!='{$skip_user_id}'";
			}
			
			$count = $wpdb->get_var("SELECT COUNT(*) FROM `$wpdb->usermeta` WHERE {$where}");
			if($count) return true;
		}
	}
	return false;
}

/**
 * SMS 문자를 전송한다.
 */
function cosmosfarm_members_sms_send($phone, $content){
	$cosmosfarm_members_sms = get_cosmosfarm_members_sms();
	return $cosmosfarm_members_sms->send($phone, $content);
}

/**
 * SMS 문자를 대량으로 전송한다.
 */
function cosmosfarm_members_sms_send_every($user_meta_key, $content){
	$cosmosfarm_members_sms = get_cosmosfarm_members_sms();
	return $cosmosfarm_members_sms->send_every($user_meta_key, $content);
}

/**
 * 카카오 알림톡을 전송한다.
 */
function cosmosfarm_members_alimtalk_send($phone, $template_name, $user_id='', $product_id=''){
	$cosmosfarm_members_sms = get_cosmosfarm_members_sms();
	return $cosmosfarm_members_sms->alimtalk_send($phone, $template_name, $user_id, $product_id);
}

/**
 * 카카오 알림톡을 대량으로 전송한다.
 */
function cosmosfarm_members_alimtalk_send_every($template_name, $phone_field){
	$cosmosfarm_members_sms = get_cosmosfarm_members_sms();
	return $cosmosfarm_members_sms->alimtalk_send_every($template_name, $phone_field);
}

/**
 * Elementor Page Builder 를 사용할 수 있는지 확인한다.
 * @return boolean
 */
function cosmosfarm_members_is_elementor_support(){
	$is_elementor_support = false;
	if(in_array('cosmosfarm_product', get_option('elementor_cpt_support', array()))){
		$is_elementor_support = true;
	}
	return $is_elementor_support;
}

/**
 * 고급 기능이 활성화되어있는지 확인한다.
 */
function cosmosfarm_members_is_advanced(){
	$is_advanced = false;
	if(COSMOSFARM_MEMBERS_USE_SUBSCRIPTION_ITEM){
		$is_advanced = true;
	}
	return $is_advanced;
}

/**
 * 내장된 PG 기능을 반환한다.
 */
function cosmosfarm_members_load_pg($name){
	if($name == 'inicis'){
		include_once COSMOSFARM_MEMBERS_DIR_PATH . '/class/pg/Cosmosfarm_Members_Abstract_PG.class.php';
		include_once COSMOSFARM_MEMBERS_DIR_PATH . '/class/pg/Cosmosfarm_Members_PG_Inicis.class.php';
		$pg = new Cosmosfarm_Members_PG_Inicis();
		return $pg;
	}
	else if($name == 'iamport'){
		include_once COSMOSFARM_MEMBERS_DIR_PATH . '/class/api/Cosmosfarm_Members_API_Iamport.class.php';
		$pg = new Cosmosfarm_Members_API_Iamport();
		return $pg;
	}
	return false;
}

/**
 * 소셜 로그인 버튼의 HTML을 반환한다.
 */
add_shortcode('cosmosfarm_members_social_buttons', 'cosmosfarm_members_social_buttons');
function cosmosfarm_members_social_buttons($args=array()){
	global $cosmosfarm_members;
	
	$option = get_cosmosfarm_members_option();
	
	if((!is_user_logged_in() || $option->social_buttons_shortcode_display != '1') && $option->social_login_active){
		
		$redirect_to = isset($args['redirect_to']) && $args['redirect_to'] ? $args['redirect_to'] : $_SERVER['REQUEST_URI'];
		$skin = isset($args['skin']) && $args['skin'] ? $args['skin'] : '';
		$file = isset($args['file']) && $args['file'] ? $args['file'] : '';
		
		return $cosmosfarm_members->social_buttons('shortcode', $redirect_to, $skin, $file);
	}
	
	return '';
}

/**
 * 회원가입, 로그인, 회원정보, 로그아웃 링크를 반환한다.
 */
add_shortcode('cosmosfarm_members_account_links', 'cosmosfarm_members_account_links');
function cosmosfarm_members_account_links($args=array()){
	global $cosmosfarm_members_skin;
	return $cosmosfarm_members_skin->account_links($args);
}

/**
 * 읽지 않은 알림 개수를 반환한다.
 */
add_shortcode('cosmosfarm_members_unread_notifications_count', 'cosmosfarm_members_unread_notifications_count');
function cosmosfarm_members_unread_notifications_count($args=array()){
	$unread_count = 0;
	$user_id = 0;
	
	if(isset($args['user_id']) && $args['user_id']){
		$user_id = intval($args['user_id']);
	}
	
	if(!$user_id){
		$user_id = get_current_user_id();
	}
	
	if($user_id){
		$unread_count = intval(get_user_meta($user_id,  'cosmosfarm_members_unread_notifications_count', true));
	}
	
	return '<span class="cosmosfarm-members-unread-notifications-count'.($unread_count?'':' display-hide').'">' . $unread_count . '</span>';
}

/**
 * 읽지 않는 쪽지 개수를 반환한다.
 */
add_shortcode('cosmosfarm_members_unread_messages_count', 'cosmosfarm_members_unread_messages_count');
function cosmosfarm_members_unread_messages_count($args=array()){
	$unread_count = 0;
	$user_id = 0;
	
	if(isset($args['user_id']) && $args['user_id']){
		$user_id = intval($args['user_id']);
	}
	
	if(!$user_id){
		$user_id = get_current_user_id();
	}
	
	if($user_id){
		$unread_count = intval(get_user_meta($user_id,  'cosmosfarm_members_unread_messages_count', true));
	}
	
	return '<span class="cosmosfarm-members-unread-messages-count'.($unread_count?'':' display-hide').'">' . $unread_count . '</span>';
}

/**
 * 정기결제 상품을 이용중인지 상태를 반환한다.
 */
add_shortcode('cosmosfarm_members_subscription_status_display', 'cosmosfarm_members_subscription_status_display');
function cosmosfarm_members_subscription_status_display($args=array()){
	
	$product_id = '';
	if(is_array($args) && isset($args['product_id']) && $args['product_id']){
		$product_id = intval($args['product_id']);
	}
	
	$order = new Cosmosfarm_Members_Subscription_Order();
	
	if(!$product_id){
		$dispay_message = '숏코드에 product_id 값을 입력해주세요';
		return apply_filters('cosmosfarm_members_subscription_status_display', $dispay_message, 'message_type_1', $product_id, $order);
	}
	
	if(!is_user_logged_in()){
		$dispay_message = '로그인해주세요';
		return apply_filters('cosmosfarm_members_subscription_status_display', $dispay_message, 'message_type_2', $product_id, $order);
	}
	
	$args = array(
		'post_type'  => $order->order_post_type(),
		'author' => get_current_user_id(),
		'orderby' => 'ID',
		'posts_per_page' => -1,
		'meta_query' => array(
			array(
				'key'     => 'product_id',
				'value'   => $product_id,
				'compare' => '=',
			),
			array(
				'key'     => 'status',
				'value'   => 'paid',
				'compare' => '=',
			),
			array(
				'key'     => 'subscription_next',
				'value'   => array('success', 'wait'),
				'compare' => 'IN',
			),
		),
	);
	
	$query = new WP_Query($args);
	if($query->found_posts){
		$order->init_with_id($query->post->ID);
		
		if($order->ID()){
			$end_datetime = $order->end_datetime();
			
			if($end_datetime){
				$dispay_message = sprintf('이용기간 %s 까지', date('Y년 m월 d일 H:i', strtotime($end_datetime)));
				return apply_filters('cosmosfarm_members_subscription_status_display', $dispay_message, 'message_type_3', $product_id, $order);
			}
			else{
				$dispay_message = '이용기간 무제한';
				return apply_filters('cosmosfarm_members_subscription_status_display', $dispay_message, 'message_type_4', $product_id, $order);
			}
		}
	}
	
	$dispay_message = '미가입';
	return apply_filters('cosmosfarm_members_subscription_status_display', $dispay_message, 'message_type_5', $product_id, $order);
}

/**
 * 워드프레스 사용자의 표시할 이름을 반환한다.
 */
add_shortcode('cosmosfarm_members_user_display_name', 'cosmosfarm_members_user_display_name');
function cosmosfarm_members_user_display_name($args=array()){
	$display_name = '';
	
	if(is_user_logged_in()){
		$current_user = wp_get_current_user();
		$display_name = $current_user->display_name;
	}
	
	return apply_filters('cosmosfarm_members_user_display_name', $display_name);
}

add_filter('wpmem_settings', 'cosmosfarm_members_wpmem_settings', 10, 1);
function cosmosfarm_members_wpmem_settings($settings){
	$option = get_cosmosfarm_members_option();
	
	if($option->account_page_id){
		$settings['user_pages']['profile'] = $option->account_page_id;
	}
	
	if($option->register_page_id){
		$settings['user_pages']['register'] = $option->register_page_id;
	}
	
	if($option->login_page_id){
		$settings['user_pages']['login'] = $option->login_page_id;
	}
	
	return $settings;
}

add_action('mycred_init', 'cosmosfarm_members_mycred_init');
function cosmosfarm_members_mycred_init(){
	global $cosmosfarm_members_mycred;
	$cosmosfarm_members_mycred = new Cosmosfarm_Members_Mycred();
}

add_filter('comment_form_defaults', 'cosmosfarm_members_comment_form_defaults', 10, 1);
function cosmosfarm_members_comment_form_defaults($fields){
	$social_buttons = cosmosfarm_members_social_buttons();
	$fields['must_log_in'] = sprintf(__('<div class="must-log-in"><p><a href="%s">로그인</a>을 해야 댓글을 남길 수 있습니다.</p>%s</div>'), wp_login_url(apply_filters('the_permalink', get_permalink())), $social_buttons);
	return $fields;
}

add_action('switch_blog', 'cosmosfarm_members_switch_blog');
function cosmosfarm_members_switch_blog(){
	global $cosmosfarm_members_option;
	$cosmosfarm_members_option = new Cosmosfarm_Members_Option();
}

add_action('plugins_loaded', 'cosmosfarm_members_update_check');
function cosmosfarm_members_update_check(){
	global $wpdb;
	
	if(version_compare(COSMOSFARM_MEMBERS_VERSION, get_option('cosmosfarm_members_version'), '<=')) return;
	
	if(get_option('cosmosfarm_members_version') !== false){
		update_option('cosmosfarm_members_version', COSMOSFARM_MEMBERS_VERSION);
	}
	else{
		add_option('cosmosfarm_members_version', COSMOSFARM_MEMBERS_VERSION, null, 'yes');
	}
	
	cosmosfarm_members_activation_execute();
}

register_activation_hook(__FILE__, 'cosmosfarm_members_activation');
function cosmosfarm_members_activation($networkwide){
	global $wpdb;
	if(function_exists('is_multisite') && is_multisite()){
		if($networkwide){
			$old_blog = $wpdb->blogid;
			$blogids = $wpdb->get_col("SELECT `blog_id` FROM {$wpdb->blogs}");
			foreach($blogids as $blog_id){
				switch_to_blog($blog_id);
				cosmosfarm_members_activation_execute();
			}
			switch_to_blog($old_blog);
			return;
		}
	}
	cosmosfarm_members_activation_execute();
}

function cosmosfarm_members_activation_execute(){
	global $wpdb;
	
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset_collate = $wpdb->get_charset_collate();
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}cosmosfarm_members_login_history` (
	`login_history_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`user_id` bigint(20) unsigned NOT NULL,
	`login_datetime` datetime NOT NULL,
	`ip_address` varchar(20) NOT NULL,
	`browser` varchar(127) NOT NULL,
	`operating_system` varchar(127) NOT NULL,
	`country_name` varchar(127) NOT NULL,
	`country_code` varchar(127) NOT NULL,
	`login_result` varchar(20) NOT NULL,
	`user_agent` TEXT NOT NULL,
	PRIMARY KEY (`login_history_id`),
	KEY `user_id` (`user_id`)
	) {$charset_collate};");
	
	dbDelta("CREATE TABLE `{$wpdb->prefix}cosmosfarm_members_activity_history` (
	`activity_history_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	`user_id` bigint(20) unsigned NOT NULL,
	`related_user_id` bigint(20) unsigned NOT NULL,
	`activity_datetime` datetime NOT NULL,
	`ip_address` varchar(20) NOT NULL,
	`comment` varchar(127) NOT NULL,
	PRIMARY KEY (`activity_history_id`),
	KEY `user_id` (`user_id`),
	KEY `related_user_id` (`related_user_id`)
	) {$charset_collate};");
	
	if(!wp_next_scheduled('cosmosfarm_members_subscription_again')){
		wp_schedule_event(time(), 'hourly', 'cosmosfarm_members_subscription_again');
	}
	
	//cosmosfarm_members_rewrite_rule();
	cosmosfarm_members_register_post_type_product();
	flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'cosmosfarm_members_deactivation');
function cosmosfarm_members_deactivation(){
	wp_clear_scheduled_hook('cosmosfarm_members_subscription_again');
	
	flush_rewrite_rules();
}

register_uninstall_hook(__FILE__, 'cosmosfarm_members_uninstall');
function cosmosfarm_members_uninstall(){
	global $wpdb;
	if(function_exists('is_multisite') && is_multisite()){
		$old_blog = $wpdb->blogid;
		$blogids = $wpdb->get_col("SELECT `blog_id` FROM {$wpdb->blogs}");
		foreach($blogids as $blog_id){
			switch_to_blog($blog_id);
			cosmosfarm_members_uninstall_execute();
		}
		switch_to_blog($old_blog);
		return;
	}
	cosmosfarm_members_uninstall_execute();
}

function cosmosfarm_members_uninstall_execute(){
	$option = get_cosmosfarm_members_option();
	$option->truncate();
}