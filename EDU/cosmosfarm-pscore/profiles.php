<?php
namespace PSCORE;
defined('ABSPATH') || exit;

require_once __DIR__.'/preferred-areas.php';

function participation_states(){
    return ['unknown'=>tr('Not confirmed','미확인'),'available'=>tr('Available for tutoring','수업 가능'),
        'paused'=>tr('Temporarily unavailable','일시 중지'),'left'=>tr('No longer participating','참여 종료')];
}
function participation_fields($id=0,$staff=false){
    $state=get_user_meta($id,'_edu_participation',true)?:'unknown';
    echo '<fieldset style="margin:16px 0;padding:16px;border:1px solid #ccd0d4"><legend>'.esc_html(tr('Tutoring availability','수업 참여 여부')).'</legend>';
    if (!$staff) wp_nonce_field('edu_preferences_'.$id,'edu_preferences',false);
    echo '<label>'.esc_html(tr('Participation','참여 상태')).' <select name="edu_state">';
    foreach(participation_states() as $k=>$label) printf('<option value="%s"%s>%s</option>',$k,selected($state,$k,false),esc_html($label));
    echo '</select></label>';
    if ($staff) {
        echo '<p><strong>'.esc_html(tr('Preferred Area','희망 지역')).'</strong></p>';
        for ($i=1;$i<=4;$i++) {
            printf('<p><label>%s %d <input type="text" name="edu_regions[]" class="regular-text" value="%s"></label></p>',
                esc_html(tr('Area','지역')),$i,esc_attr(get_user_meta($id,'region_name'.$i,true)));
        }
    }
    echo '<p>'.esc_html(tr('Use a public area such as 서울 강남구 역삼동. The public map and area filter show all recognized preferred areas for listed profiles.','희망 지역에 서울 강남구 역삼동처럼 공개 가능한 지역을 입력하세요. 공개 프로필의 모든 확인된 희망 지역이 지도와 지역 필터에 표시됩니다.')).'</p>';
    echo '<label><input type="checkbox" name="edu_public" value="1" '.checked((bool)get_user_meta($id,'_edu_public',true),true,false).'> ';
    echo esc_html($staff?tr('Show this profile on the tutoring board.','이 프로필을 수업 게시판에 공개합니다.'):
        tr('I agree to publish my username, subjects, weekly hours and meeting area on the tutoring board. Optional. I can withdraw in my profile.','아이디, 과목, 수업 시간 및 장소를 게시판에 공개하는 데 동의합니다. 선택 사항이며 프로필에서 철회할 수 있습니다.'));
    echo '</label><p>'.esc_html(tr('Without public consent or a preferred area, staff can still arrange tutoring privately.','공개 동의나 장소가 없어도 담당자가 개별 매칭을 도와드립니다.')).'</p></fieldset>';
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
        WHERE c.board_id IN(1,6) AND (TRIM(o.option_value)=%s OR
        (COALESCE(TRIM(o.option_value),'')='' AND c.member_uid=%d)) ORDER BY c.uid DESC",$user->user_login,$user->ID));
}
function listing_data($user){
    $area=preferred_points($user)[0]??null;
    $subjects=array_intersect(Pairing::subjects(explode('|',(string)$user->member_student_level_chk)),array_keys(Pairing::LEVELS));
    $days=array_intersect(Pairing::DAYS,array_map(fn($d)=>str_replace('요일','',trim($d)),explode('|',(string)$user->member_day)));
    $start=(string)$user->member_lesson_start;
    $end=(string)$user->member_lesson_end;
    $missing=[];
    if (!$area) $missing[]=tr('Recognized preferred area','확인 가능한 희망 지역');
    if (!$subjects) $missing[]=tr('Subjects','과목');
    if (!$days) $missing[]=tr('Days','요일');
    if (!Pairing::hours($start,$end)) $missing[]=tr('Hours','시간');
    if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_.-]*$/D',$user->user_login)) $missing[]=tr('Check public username','공개 아이디 확인');
    if ($missing) return [[],implode(', ',$missing)];
    return [[
        'user_login'=>$user->user_login,'subject_name'=>array_unique($subjects),
        'member_week'=>array_map(fn($d)=>$d.'요일',$days),'member_lesson_start'=>$start,
        'member_lesson_end'=>$end,'member_lesson_nego'=>$user->member_lesson_consultation?'agree':'',
    ]+area_options($area),''];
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
        $wasPublished=false;
        foreach($rows as $r){
            if ((int)$r->uid===$uid && (int)$r->board_id===$board && in_array($r->status,['','edu_paused'],true)) {
                $owned=true;
                $wasPublished=$r->status==='';
            }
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
        if ($missing) {
            // Keep the last published version when details are incomplete. Never expose a paused row.
            if ($wasPublished)
                return false!==$wpdb->update($table,['status'=>''],['uid'=>$uid]);
            return true;
        }
        $now=current_time('YmdHis');
        // Only a clean, allowlisted listing can go public. Keep old entries archived for comparison.
        if (!$owned){
            if (!$wpdb->insert($table,['board_id'=>$board,'member_uid'=>$id,'title'=>'Tutoring','content'=>'',
                'member_display'=>'','date'=>$now,'update'=>$now,'category3'=>'','category4'=>'','category5'=>'',
                'status'=>'edu_paused','search'=>'0','parent_uid'=>0])) return false;
            $uid=(int)$wpdb->insert_id;
            update_user_meta($id,'_edu_listing',$uid);
        }
        // Replace only fields owned by the profile form. Contacts, address and KBoard flags are independent.
        foreach (array_keys($data) as $field) {
            if (false===$wpdb->delete($opts,['content_uid'=>$uid,'option_key'=>$field])) return false;
        }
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
    if (!isset(participation_states()[$state])) return false;
    // Reject stale forms so a missing checkbox cannot withdraw visibility by accident.
    if (isset($_POST['edu_visibility'])) return false;
    update_user_meta($id,'_edu_participation',$state);
    $consent=($_POST['edu_public']??'')==='1';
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

add_action('edit_user_profile_update',static function($id){
    // WP-Members saves its fields during this request. Read the final values.
    if (current_user_can('edit_user',$id)) add_action('shutdown',static fn()=>refresh_member($id),5);
},100);
