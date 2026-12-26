<?php
namespace PSCORE;
defined('ABSPATH') || exit;

// Only public meeting areas. Never derive coordinates from a home address.
function meeting_areas(){
    return apply_filters('pscore_meeting_areas',[
        'seoul'=>['Seoul Station','서울역','서울','중구',37.555,126.971],
        'hongdae'=>['Hongik University Station','홍대입구역','서울','마포구',37.557,126.924],
        'gangnam'=>['Gangnam Station','강남역','서울','강남구',37.498,127.028],
        'sinchon'=>['Sinchon Station','신촌역','서울','마포구',37.556,126.937],
        'jamsil'=>['Jamsil Station','잠실역','서울','송파구',37.513,127.100],
        'incheon'=>['Incheon Station','인천역','인천','중구',37.476,126.617],
        'suwon'=>['Suwon Station','수원역','경기','수원시',37.266,127.000],
        'busan'=>['Busan Station','부산역','부산','동구',35.115,129.042],
    ]);
}
function participation_states(){
    return ['unknown'=>tr('Not confirmed','미확인'),'available'=>tr('Available for tutoring','수업 가능'),
        'paused'=>tr('Temporarily unavailable','일시 중지'),'left'=>tr('No longer participating','참여 종료')];
}
function participation_fields($id=0,$staff=false){
    $state=get_user_meta($id,'_edu_participation',true)?:'unknown';
    $area=get_user_meta($id,'_edu_area',true);
    echo '<fieldset style="margin:16px 0;padding:16px;border:1px solid #ccd0d4"><legend>'.esc_html(tr('Tutoring availability','수업 참여 여부')).'</legend>';
    if (!$staff) wp_nonce_field('edu_preferences_'.$id,'edu_preferences',false);
    echo '<label>'.esc_html(tr('Participation','참여 상태')).' <select name="edu_state">';
    foreach(participation_states() as $k=>$label) printf('<option value="%s"%s>%s</option>',$k,selected($state,$k,false),esc_html($label));
    echo '</select></label><p><label>'.esc_html(tr('Public meeting area','공공장소')).' <select name="edu_area"><option value="">'.esc_html(tr('Arrange with PSCORE','담당자와 협의')).'</option>';
    foreach(meeting_areas() as $k=>$a) printf('<option value="%s"%s>%s</option>',esc_attr($k),selected($area,$k,false),esc_html(tr($a[0],$a[1])));
    echo '</select></label></p><label><input type="checkbox" name="edu_public" value="1" '.checked((bool)get_user_meta($id,'_edu_public',true),true,false).'> ';
    echo esc_html($staff?tr('The member explicitly agreed to public listing of their username, subjects, hours and meeting area.','회원이 아이디, 과목, 시간, 장소 공개에 동의했습니다.'):
        tr('I agree to publish my username, subjects, weekly hours and meeting area on the tutoring board. Optional. I can withdraw in my profile.','아이디, 과목, 수업 시간 및 장소를 게시판에 공개하는 데 동의합니다. 선택 사항이며 프로필에서 철회할 수 있습니다.'));
    echo '</label><p>'.esc_html(tr('Without public consent or a meeting area, staff can still arrange tutoring privately.','공개 동의나 장소가 없어도 담당자가 개별 매칭을 도와드립니다.')).'</p></fieldset>';
}
add_action('pscore_participation',__NAMESPACE__.'\participation_fields');
function tutoring_role($user){
    return $user ? (array_values(array_intersect(['teacher','student'],$user->roles))[0]??'') : '';
}
function available_member($id){
    return get_user_meta($id,'active',true)==='1' && get_user_meta($id,'_edu_participation',true)==='available';
}
function listed_member($id,$uid){
    return $uid && available_member($id) && get_user_meta($id,'_edu_public',true)
        && (int)get_user_meta($id,'_edu_listing',true)===(int)$uid;
}
function public_ids($board){
    global $wpdb;
    $role=(int)$board===1?'teacher':'student';
    $sql="SELECT c.uid,c.member_uid FROM {$wpdb->prefix}kboard_board_content c
        JOIN {$wpdb->usermeta} m ON m.user_id=c.member_uid AND m.meta_key='_edu_listing' AND m.meta_value=c.uid
        WHERE c.board_id=%d AND c.status=''";
    $ids=[0];
    foreach($wpdb->get_results($wpdb->prepare($sql,$board)) as $r){
        if(listed_member($r->member_uid,$r->uid) && tutoring_role(get_userdata($r->member_uid))===$role) $ids[]=(int)$r->uid;
    }
    return $ids;
}
function member_rows($user){
    global $wpdb;
    // Historical entries usually belong to a staff author. Trust the explicit login first.
    return $wpdb->get_results($wpdb->prepare("SELECT DISTINCT c.uid,c.board_id,c.status
        FROM {$wpdb->prefix}kboard_board_content c LEFT JOIN {$wpdb->prefix}kboard_board_option o
        ON o.content_uid=c.uid AND o.option_key='user_login'
        WHERE c.board_id IN(1,6,10,11) AND (TRIM(o.option_value)=%s OR
        (COALESCE(TRIM(o.option_value),'')='' AND c.member_uid=%d)) ORDER BY c.uid DESC",$user->user_login,$user->ID));
}
function listing_data($user){
    $area=meeting_areas()[$user->_edu_area]??null;
    $subjects=array_intersect(Pairing::subjects(explode('|',(string)$user->member_student_level_chk)),array_keys(Pairing::LEVELS));
    $days=array_intersect(Pairing::DAYS,array_map(fn($d)=>str_replace('요일','',trim($d)),explode('|',(string)$user->member_day)));
    $start=(string)$user->member_lesson_start;
    $end=(string)$user->member_lesson_end;
    $missing=[];
    if (!$area) $missing[]=tr('Meeting area','장소');
    if (!$subjects) $missing[]=tr('Subjects','과목');
    if (!$days) $missing[]=tr('Days','요일');
    if (!Pairing::hours($start,$end)) $missing[]=tr('Hours','시간');
    if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_.-]*$/D',$user->user_login)) $missing[]=tr('Check public username','공개 아이디 확인');
    if ($missing) return [[],implode(', ',$missing)];
    return [[
        'user_login'=>$user->user_login,'subject_name'=>array_unique($subjects),
        'member_week'=>array_map(fn($d)=>$d.'요일',$days),'member_lesson_start'=>$start,
        'member_lesson_end'=>$end,'member_lesson_nego'=>$user->member_lesson_consultation?'agree':'',
        'region_name1'=>$area[2],'region_name2'=>$area[3],'region_name3'=>$area[1],
        'region_code2'=>$user->_edu_area,'map_location_lat'=>$area[4],'map_location_lng'=>$area[5],
    ],''];
}
function sync_member($id,$remove=false){
    global $wpdb;
    $user=get_userdata($id);
    if (!$user || !class_exists('KBoard')) return;
    $key=$wpdb->prefix.'edu_profile_'.(int)$id;
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,5)',$key))) return false;
    try {
        $table=$wpdb->prefix.'kboard_board_content';
        $opts=$wpdb->prefix.'kboard_board_option';
        $role=tutoring_role($user);
        $board=$role==='teacher'?1:6;
        $uid=(int)get_user_meta($id,'_edu_listing',true);
        $rows=member_rows($user);
        $owned=false;
        foreach($rows as $r){
            if ((int)$r->uid===$uid && (int)$r->board_id===$board && in_array($r->status,['','edu_paused'],true)) $owned=true;
            if (in_array($r->status,['',null,'edu_paused'],true)){
                $state=$remove?'trash':((int)$r->uid===$uid?'edu_paused':'edu_archive');
                if (false===$wpdb->update($table,['status'=>$state],['uid'=>$r->uid])) return false;
            }
        }
        if ($remove){
            foreach($rows as $r){
                if ((int)$r->uid===$uid || $r->status==='edu_archive'){
                    $wpdb->delete($opts,['content_uid'=>$r->uid]);
                    $wpdb->update($table,['status'=>'trash','title'=>'Removed','content'=>'','member_uid'=>0,'member_display'=>''],['uid'=>$r->uid]);
                }
            }
            return true;
        }
        if (!$role || !available_member($id) || !$user->_edu_public) return true;
        [$data,$missing]=listing_data($user);
        if ($missing) return true;
        $now=current_time('YmdHis');
        // Only a clean, allowlisted listing can go public. Keep old entries archived for comparison.
        if (!$owned){
            if (!$wpdb->insert($table,['board_id'=>$board,'member_uid'=>$id,'title'=>'Tutoring','content'=>'',
                'member_display'=>'','date'=>$now,'update'=>$now,'category3'=>'','category4'=>'','category5'=>'',
                'status'=>'edu_paused','search'=>'0','parent_uid'=>0])) return false;
            $uid=(int)$wpdb->insert_id;
            update_user_meta($id,'_edu_listing',$uid);
        }
        if (false===$wpdb->delete($opts,['content_uid'=>$uid])) return false;
        foreach($data as $name=>$values)foreach((array)$values as $value){
            if (!$wpdb->insert($opts,['content_uid'=>$uid,'option_key'=>$name,'option_value'=>$value])) return false;
        }
        return false!==$wpdb->update($table,['update'=>$now,'status'=>''],['uid'=>$uid]);
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$key));
    }
}
function save_participation($id,$staff=false){
    $user=get_userdata($id);
    if (!tutoring_role($user)) return false;
    $state=sanitize_key($_POST['edu_state']??'');
    $area=sanitize_key($_POST['edu_area']??'');
    if (!isset(participation_states()[$state]) || ($area && !isset(meeting_areas()[$area]))) return false;
    update_user_meta($id,'_edu_participation',$state);
    update_user_meta($id,'_edu_area',$area);
    $consent=isset($_POST['edu_public']) && $_POST['edu_public']==='1';
    if ($consent!==(bool)get_user_meta($id,'_edu_public',true)){
        update_user_meta($id,'_edu_public',$consent?'1':'0');
        update_user_meta($id,'_edu_consent_change',[time(),$staff?get_current_user_id():$id,$consent]);
    }
    return sync_member($id);
}
add_action('wpmem_post_register_data',static function($data){
    if (!empty($data['ID']) && isset($_POST['edu_preferences']) && wp_verify_nonce($_POST['edu_preferences'],'edu_preferences_0'))
        save_participation((int)$data['ID']);
},30);
add_action('wpmem_post_update_data',static function($data,$id){
    if ((int)$id===get_current_user_id() && isset($_POST['edu_preferences']) && wp_verify_nonce($_POST['edu_preferences'],'edu_preferences_'.$id))
        save_participation($id);
    elseif (get_user_meta($id,'_edu_participation',true)) sync_member($id);
},30,2);
function refresh_member($id){
    if (get_user_meta($id,'_edu_participation',true) || get_user_meta($id,'_edu_listing',true)) sync_member($id);
}
foreach(['added_user_meta','updated_user_meta','deleted_user_meta'] as $hook){
    add_action($hook,static function($meta,$id,$key){
        if ($key==='active') refresh_member($id);
    },30,3);
}
add_action('set_user_role',static function($id,$role,$old){
    if ($old && !in_array($role,$old,true) && get_user_meta($id,'_edu_participation',true)){
        update_user_meta($id,'_edu_public','0');
        update_user_meta($id,'_edu_participation','unknown');
        refresh_member($id);
    }
},30,3);
add_action('delete_user',static function($id){
    $u=get_userdata($id);
    if (!$u || (!tutoring_role($u) && !$u->_edu_listing)) return;
    sync_member($id,true);
    $r=busy(0,true)[strtolower($u->user_login)]??[];
    foreach(array_unique(array_merge(array_values($r['partners']??[]),array_values($r['taken']??[]),array_values($r['slots']??[]))) as $post)
        update_post_meta($post,'_edu_review','deleted');
});
add_filter('display_post_states',static function($states,$post){
    if ($post->post_type==='pscore_matching' && $post->_edu_review) $states[]=tr('Review required · account removed','계정 삭제 · 확인 필요');
    return $states;
},10,2);
require_once __DIR__.'/admin/profiles.php';

// Staff manage availability in one place. Keep the management boards private.
foreach(['kboard_is_writer','kboard_is_reader'] as $hook){
    add_filter($hook,static function($allowed,...$args){
        $board=end($args);
        if (!is_object($board)) return $allowed;
        if (in_array((int)$board->id,[10,11],true)) return $allowed && current_user_can('manage_kboard');
        return $allowed;
    },20,4);
}
add_action('edit_user_profile_update',static function($id){
    // WP-Members saves its fields during this request. Read the final values.
    if (current_user_can('edit_user',$id)) add_action('shutdown',static fn()=>refresh_member($id),5);
},100);
