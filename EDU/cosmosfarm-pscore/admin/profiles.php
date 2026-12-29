<?php
namespace PSCORE;
defined('ABSPATH') || exit;

function profile_url($id=0){
    $url=admin_url('edit.php?post_type=pscore_matching&page=edu-profiles');
    return $id?add_query_arg('member',$id,$url):$url;
}
add_action('admin_menu',static function(){
    $label=tr('Profile Management','프로필 관리');
    add_submenu_page('edit.php?post_type=pscore_matching',$label,$label,'manage_options','edu-profiles',__NAMESPACE__.'\profiles_page');
});
add_action('admin_post_edu_sync',static function(){
    $id=absint($_POST['member']??0);
    if (!$id || !current_user_can('manage_options') || !current_user_can('edit_user',$id)) wp_die('Forbidden','',403);
    check_admin_referer('edu_sync_'.$id);
    if (!tutoring_role(get_userdata($id))) wp_die('Invalid role');
    $user=get_userdata($id);
    $regions=array_map('sanitize_text_field',wp_unslash((array)($_POST['edu_regions']??[])));
    if (count($regions)!==4 || !isset(participation_states()[$_POST['edu_state']??''])) wp_die('Invalid profile');
    $old=explode('|',(string)$user->member_student_level_chk);
    $custom=array_filter($old,static fn($item)=>$item!=='' && !array_intersect(Pairing::subjects([$item]),array_keys(Pairing::LEVELS)));
    $subjects=array_intersect(array_keys(Pairing::LEVELS),(array)($_POST['edu_subjects']??[]));
    $days=array_intersect(Pairing::DAYS,(array)($_POST['edu_days']??[]));
    $start=sanitize_text_field($_POST['edu_from']??'');
    $end=sanitize_text_field($_POST['edu_to']??'');
    $existing=array_intersect(array_keys(Pairing::LEVELS),Pairing::subjects($old));
    $oldDays=array_intersect(Pairing::DAYS,explode('|',str_replace('요일','',(string)$user->member_day)));
    $oldTime=static fn($v)=>ctype_digit((string)$v)?sprintf('%02d',$v):'';
    if ($subjects!==$existing || $days!==$oldDays || $start!==$oldTime($user->member_lesson_start) || $end!==$oldTime($user->member_lesson_end)) {
        if (!$days || (!$subjects && !$custom) || !Pairing::hours($start,$end)) wp_die(esc_html(tr('Select subjects, days and a valid time range.','과목, 요일과 시간을 선택하세요.')),'',['back_link'=>true]);
        $stored=array_map(static fn($s)=>in_array($s,Pairing::ENGLISH,true)?'영어('.$s.')':$s,$subjects);
        update_user_meta($id,'member_student_level_chk',wp_slash(implode('|',array_merge($stored,$custom))));
        update_user_meta($id,'member_day',implode('|',$days));
        update_user_meta($id,'member_lesson_start',$start);
        update_user_meta($id,'member_lesson_end',$end);
    }
    foreach (array_values($regions) as $i=>$area) update_user_meta($id,'region_name'.($i+1),wp_slash($area));
    $ok=save_participation($id,true);
    wp_safe_redirect(add_query_arg('saved',(int)$ok,profile_url($id)));
    exit;
});
function profiles_page(){
    if (!current_user_can('manage_options')) return;
    $t=static fn($en,$ko)=>esc_html(tr($en,$ko));
    $id=absint($_GET['member']??0);
    echo '<div class="wrap"><h1>'.$t('Profile Management','프로필 관리').'</h1>';
    if ($id){
        $u=get_userdata($id);
        if (!tutoring_role($u) || !current_user_can('edit_user',$id)) wp_die('Unavailable');
        echo '<p><a href="'.esc_url(profile_url()).'">← '.$t('All profiles','전체 프로필').'</a></p>';
        if (isset($_GET['saved'])) echo '<p><strong>'.($_GET['saved']?$t('Saved. Check the board status below.','저장되었습니다. 게시 상태를 확인하세요.'):$t('Sync failed. Review details and retry.','동기화 실패. 다시 확인하세요.')).'</strong></p>';
        echo '<h2>'.esc_html($u->user_login).' · '.esc_html(tutoring_role($u)).'</h2>';
        echo '<p>'.($u->active==='1'?$t('Active','활성'):$t('Not active. Check the account before activating it under Users.','비활성. 사용자 메뉴에서 계정을 확인하세요.')).' · <a href="'.esc_url(get_edit_user_link($id)).'">'.$t('Edit account and lesson details','계정 및 수업 정보 수정').'</a></p>';
        $labels=subject_labels();
        $subjects=Pairing::subjects(explode('|',(string)$u->member_student_level_chk));
        $names=array_map(static fn($s)=>$labels[$s]??preg_replace('/^기타/u',tr('Other','기타'),$s),$subjects);
        $week=tr(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],Pairing::DAYS);
        $days=array_intersect(Pairing::DAYS,explode('|',str_replace('요일','',(string)$u->member_day)));
        echo '<p>'.esc_html(implode(', ',$names).' · '.implode(', ',array_intersect_key($week,$days)).' · '.$u->member_lesson_start.'–'.$u->member_lesson_end.' KST').'</p>';
        $uid=(int)$u->_edu_listing;
        $teacher=tutoring_role($u)==='teacher';
        $board=$teacher?1:6;
        if ($uid && in_array($uid,public_ids($board),true)) {
            $path=$teacher?tr('/en/find-a-teacher/','/선생님찾기/'):tr('/en/find-a-student/','/학생찾기/');
            $link=add_query_arg('edu_profile',$uid,home_url($path)).'#kboard-first-real-estate-wrap';
            echo '<p><a href="'.esc_url($link).'">'.$t('Public profile','공개 프로필').' – '.($teacher?$t('Find a Teacher','선생님 찾기'):$t('Find a Student','학생 찾기')).'</a></p>';
        } else echo '<p>'.$t('No public profile','공개 프로필 없음').'</p>';
        $contact=current_board_options($u);
        foreach (['address'=>tr('Board address','게시판 주소'),'user_tel'=>tr('Board phone','게시판 연락처')] as $key=>$label)
            if (!empty($contact[$key][0])) echo '<p>'.esc_html($label.' · '.$contact[$key][0]).'</p>';
        [, $missing]=listing_data($u);
        if ($missing) echo '<p>'.$t('Check profile details','프로필 정보 확인').' · '.esc_html($missing).'</p>';
        foreach (preferred_names($u) as $area) {
            if (!preferred_points((object)['region_name1'=>$area]))
                echo '<p>'.esc_html(tr('Check preferred area','희망 지역 확인').' · '.$area).'</p>';
        }
        foreach (preferred_points($u) as $point) if (str_starts_with($point['name'],'≈'))
            echo '<p>'.$t('Approximate district center','지역 중심점').' '.esc_html($point['name']).'</p>';
        echo '<form method="post" style="max-width:740px" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="edu_sync"><input type="hidden" name="member" value="'.$id.'">';
        wp_nonce_field('edu_sync_'.$id);
        echo '<h3>'.$t('Subjects and weekly hours','과목 및 주간 시간').'</h3>';
        foreach(subject_labels() as $key=>$name) printf('<label><input type="checkbox" name="edu_subjects[]" value="%s"%s> %s</label> ',esc_attr($key),checked(in_array($key,$subjects,true),true,false),esc_html($name));
        echo '<p>';
        foreach(Pairing::DAYS as $i=>$key) printf('<label><input type="checkbox" name="edu_days[]" value="%s"%s> %s</label> ',$key,checked(in_array($key,$days,true),true,false),$week[$i]);
        echo '</p>';
        foreach(['edu_from'=>$u->member_lesson_start,'edu_to'=>$u->member_lesson_end] as $field=>$selected){
            echo '<label>'.($field==='edu_from'?$t('From','시작'):$t('To','종료')).' <select name="'.$field.'">';
            if (!ctype_digit((string)$selected)) echo '<option value="">—</option>';
            foreach(range(0,$field==='edu_from'?23:24) as $h) printf('<option value="%02d"%s>%02d:00</option>',$h,selected(ctype_digit((string)$selected) && (int)$selected===$h,true,false),$h);
            echo '</select></label> ';
        }
        echo ' KST';
        participation_fields($id,true);
        echo '<p>'.$t('Saving updates the profile. Existing lessons stay unchanged.','프로필 변경 시 기존 수업은 유지됩니다.').'</p>';
        submit_button(tr('Save and sync profile','저장 및 동기화'));
        echo '</form></div>';
        return;
    }
    global $wpdb;
    $filters=['all'=>tr('All','전체'),'missing'=>tr('No listing','게시글 없음'),'pending'=>tr('Not active','비활성'),'public'=>tr('Published','공개'),'unknown'=>tr('Unconfirmed','미확인'),'incomplete'=>tr('Incomplete','정보 부족')];
    $filter=sanitize_key($_GET['show']??'all');
    $term=sanitize_text_field(wp_unslash($_GET['login']??''));
    $role=sanitize_key($_GET['kind']??'');
    $page=max(1,absint($_GET['pg']??1));
    $args=['role__in'=>in_array($role,['teacher','student'],true)?[$role]:['teacher','student'],'fields'=>['ID','user_login'],'orderby'=>'login'];
    if ($term!==''){ $args['search']='*'.$term.'*';$args['search_columns']=['user_login']; }
    $members=get_users($args);
    $meta=[];
    foreach($wpdb->get_results("SELECT user_id,meta_key,meta_value FROM {$wpdb->usermeta} WHERE meta_key IN ('active','_edu_participation','region_name1','region_name2','region_name3','region_name4','member_student_level_chk','member_day','member_lesson_start','member_lesson_end')") as $m)
        $meta[$m->user_id][$m->meta_key]=$m->meta_value;
    $linked=array_flip($wpdb->get_col("SELECT DISTINCT c.member_uid FROM {$wpdb->prefix}kboard_board_content c
        JOIN {$wpdb->usermeta} m ON m.user_id=c.member_uid AND m.meta_key='_edu_listing' AND m.meta_value=c.uid
        WHERE c.board_id IN(1,6) AND c.status IN ('','edu_paused')"));
    $live=[];
    foreach([1,6] as $board){
        $ids=implode(',',public_ids($board));
        foreach($wpdb->get_col("SELECT member_uid FROM {$wpdb->prefix}kboard_board_content WHERE uid IN ($ids)") as $uid) $live[$uid]=true;
    }
    $items=[];
    foreach($members as $u){
        $m=$meta[$u->ID]??[];
        $n=isset($linked[$u->ID]);
        $state=$m['_edu_participation']??'unknown';
        $on=($m['active']??'')==='1';
        $pub=isset($live[$u->ID]);
        $incomplete=!preferred_points((object)$m) || empty($m['member_student_level_chk']) || empty($m['member_day']) || !Pairing::hours($m['member_lesson_start']??'',$m['member_lesson_end']??'');
        if (match($filter){'missing'=>!$n,'pending'=>!$on,'public'=>$pub,'unknown'=>$state==='unknown','incomplete'=>$incomplete,default=>true})
            $items[]=[$u,$n,$on,$pub,$state,$incomplete];
    }
    echo '<p>'.$t('Select a username to review participation, preferred areas and board visibility. Account approval is separate.','아이디를 선택하여 참여, 희망 지역, 공개 상태을 확인하세요. 계정 승인은 별도입니다.').'</p>';
    echo '<form><input type="hidden" name="post_type" value="pscore_matching"><input type="hidden" name="page" value="edu-profiles"><input name="login" placeholder="'.$t('Username','아이디').'" value="'.esc_attr($term).'">';
    foreach(['kind'=>[''=>tr('Both roles','전체 역할'),'teacher'=>tr('Teacher','선생님'),'student'=>tr('Student','학생')],'show'=>$filters] as $name=>$choices){
        echo ' <select name="'.$name.'">';
        foreach($choices as $value=>$label) echo '<option value="'.$value.'" '.selected($name==='kind'?$role:$filter,$value,false).'>'.esc_html($label).'</option>';
        echo '</select>';
    }
    echo ' <button class="button">'.$t('Search','검색').'</button> · '.count($items).'</form><br><table class="widefat striped"><thead><tr>';
    foreach([tr('Username','아이디'),tr('Role','역할'),tr('Account','계정'),tr('Participation','참여'),tr('Board','게시판'),tr('Review','확인')] as $h) echo '<th>'.esc_html($h).'</th>';
    echo '</tr></thead><tbody>';
    foreach(array_slice($items,($page-1)*25,25) as [$u,$n,$on,$pub,$state,$incomplete]){
        $r=tutoring_role(get_userdata($u->ID));
        echo '<tr><td><a href="'.esc_url(profile_url($u->ID)).'">'.esc_html($u->user_login).'</a></td>';
        foreach([$r==='teacher'?tr('Teacher','선생님'):tr('Student','학생'),$on?tr('Active','활성'):tr('Not active','비활성'),participation_states()[$state]??'—',$pub?tr('Published','공개'):($n?tr('Hidden','비공개'):tr('Missing','없음')),implode(' · ',array_filter([$incomplete?$filters['incomplete']:'']))] as $v) echo '<td>'.esc_html($v).'</td>';
        echo '</tr>';
    }
    echo '</tbody></table><p>'.wp_kses_post(paginate_links(['base'=>add_query_arg('pg','%#%'),'format'=>'','current'=>$page,'total'=>ceil(count($items)/25)])??'').'</p></div>';
}
