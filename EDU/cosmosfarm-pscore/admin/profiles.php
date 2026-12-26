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
    if (!empty($_POST['edu_edit_schedule'])){
        $subjects=array_intersect(array_keys(Pairing::LEVELS),(array)($_POST['edu_subjects']??[]));
        $days=array_intersect(Pairing::DAYS,(array)($_POST['edu_days']??[]));
        $start=sanitize_text_field($_POST['edu_from']??'');
        $end=sanitize_text_field($_POST['edu_to']??'');
        if (!$days || !$subjects || !Pairing::hours($start,$end)) wp_die(esc_html(tr('Select subjects, days and a valid time range.','과목, 요일과 시간을 선택하세요.')),'',['back_link'=>true]);
        $stored=array_map(static fn($s)=>in_array($s,Pairing::ENGLISH,true)?'영어('.$s.')':$s,$subjects);
        update_user_meta($id,'member_student_level_chk',implode('|',$stored));
        update_user_meta($id,'member_day',implode('|',$days));
        update_user_meta($id,'member_lesson_start',$start);
        update_user_meta($id,'member_lesson_end',$end);
    }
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
        echo '<p>'.esc_html(implode(' · ',[$u->member_student_level_chk,$u->member_day,$u->member_lesson_start.'–'.$u->member_lesson_end.' KST'])).'</p>';
        [, $missing]=listing_data($u);
        if ($missing) echo '<p>'.$t('Needed for public listing','공개에 필요한 정보').' · '.esc_html($missing).'</p>';
        foreach(member_rows($u) as $r){
            $live=listed_member($id,$r->uid) && $r->status==='';
            echo '<p>#'.(int)$r->uid.' · KBoard '.(int)$r->board_id.' · '.($live?$t('Published','공개'):$t('Hidden','비공개')).'</p>';
        }
        echo '<form method="post" style="max-width:740px" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="edu_sync"><input type="hidden" name="member" value="'.$id.'">';
        wp_nonce_field('edu_sync_'.$id);
        echo '<details><summary>'.$t('Correct subjects and weekly hours','과목 및 주간 시간 수정').'</summary><p><label><input type="checkbox" name="edu_edit_schedule" value="1"> '.$t('Replace the account schedule and subjects with the selection below','아래 과목과 시간으로 계정 정보 변경').'</label></p>';
        $subjects=Pairing::subjects(explode('|',(string)$u->member_student_level_chk));
        foreach(subject_labels() as $key=>$name) printf('<label><input type="checkbox" name="edu_subjects[]" value="%s"%s> %s</label> ',esc_attr($key),checked(in_array($key,$subjects,true),true,false),esc_html($name));
        echo '<p>';
        foreach(Pairing::DAYS as $i=>$key) printf('<label><input type="checkbox" name="edu_days[]" value="%s"%s> %s</label> ',$key,checked(str_contains((string)$u->member_day,$key),true,false),tr(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'][$i],$key));
        echo '</p>';
        foreach(['edu_from'=>$u->member_lesson_start,'edu_to'=>$u->member_lesson_end] as $field=>$selected){
            echo '<label>'.($field==='edu_from'?$t('From','시작'):$t('To','종료')).' <select name="'.$field.'">';
            foreach(range(0,$field==='edu_from'?23:24) as $h) printf('<option value="%02d"%s>%02d:00</option>',$h,selected((int)$selected,$h,false),$h);
            echo '</select></label> ';
        }
        echo ' KST</details>';
        participation_fields($id,true);
        echo '<p>'.$t('Confirm the person’s choices first. Saving archives older entries for this login and uses the account details for one current listing. Existing lessons stay unchanged.','본인의 동의를 확인하세요. 저장하면 기존 게시글은 보관되며 계정 정보로 하나의 프로필을 관리합니다. 기존 수업은 유지됩니다.').'</p>';
        submit_button(tr('Save and sync profile','저장 및 동기화'));
        echo '</form></div>';
        return;
    }
    global $wpdb;
    $filters=['all'=>tr('All','전체'),'missing'=>tr('No listing','게시글 없음'),'duplicate'=>tr('Duplicates','중복'),'pending'=>tr('Not active','비활성'),'public'=>tr('Published','공개'),'unknown'=>tr('Unconfirmed','미확인'),'incomplete'=>tr('Incomplete','정보 부족')];
    $filter=sanitize_key($_GET['show']??'all');
    $term=sanitize_text_field(wp_unslash($_GET['login']??''));
    $role=sanitize_key($_GET['kind']??'');
    $page=max(1,absint($_GET['pg']??1));
    $args=['role__in'=>in_array($role,['teacher','student'],true)?[$role]:['teacher','student'],'fields'=>['ID','user_login'],'orderby'=>'login'];
    if ($term!==''){ $args['search']='*'.$term.'*';$args['search_columns']=['user_login']; }
    $members=get_users($args);
    $meta=[];
    foreach($wpdb->get_results("SELECT user_id,meta_key,meta_value FROM {$wpdb->usermeta} WHERE meta_key IN ('active','_edu_participation','_edu_area','member_student_level_chk','member_day','member_lesson_start','member_lesson_end')") as $m)
        $meta[$m->user_id][$m->meta_key]=$m->meta_value;
    $counts=[];
    foreach($wpdb->get_results("SELECT DISTINCT c.uid,COALESCE(NULLIF(TRIM(o.option_value),''),u.user_login) AS login FROM {$wpdb->prefix}kboard_board_content c LEFT JOIN {$wpdb->prefix}kboard_board_option o ON c.uid=o.content_uid AND o.option_key='user_login' LEFT JOIN {$wpdb->users} u ON c.member_uid=u.ID WHERE c.board_id IN(1,6,10,11) AND COALESCE(c.status,'') IN ('','edu_paused')") as $r){
        $login=strtolower($r->login??'');
        $counts[$login]=($counts[$login]??0)+1;
    }
    $live=[];
    foreach([1,6] as $board){
        $ids=implode(',',public_ids($board));
        foreach($wpdb->get_col("SELECT member_uid FROM {$wpdb->prefix}kboard_board_content WHERE uid IN ($ids)") as $uid) $live[$uid]=true;
    }
    $items=[];
    foreach($members as $u){
        $m=$meta[$u->ID]??[];
        $n=$counts[strtolower($u->user_login)]??0;
        $state=$m['_edu_participation']??'unknown';
        $on=($m['active']??'')==='1';
        $pub=isset($live[$u->ID]);
        $incomplete=empty($m['_edu_area']) || empty($m['member_student_level_chk']) || empty($m['member_day']) || !Pairing::hours($m['member_lesson_start']??'',$m['member_lesson_end']??'');
        if (match($filter){'missing'=>!$n,'duplicate'=>$n>1,'pending'=>!$on,'public'=>$pub,'unknown'=>$state==='unknown','incomplete'=>$incomplete,default=>true})
            $items[]=[$u,$n,$on,$pub,$state,$incomplete];
    }
    echo '<p>'.$t('Select a username to review participation, public consent and duplicate listings. Account approval is separate.','아이디를 선택하여 참여, 공개 동의, 중복을 확인하세요. 계정 승인은 별도입니다.').'</p>';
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
        foreach([$r==='teacher'?tr('Teacher','선생님'):tr('Student','학생'),$on?tr('Active','활성'):tr('Not active','비활성'),participation_states()[$state]??'—',$pub?tr('Published','공개'):($n?tr('Hidden','비공개'):tr('Missing','없음')),implode(' · ',array_filter([$n>1?$filters['duplicate'].' ×'.$n:'',$incomplete?$filters['incomplete']:'']))] as $v) echo '<td>'.esc_html($v).'</td>';
        echo '</tr>';
    }
    echo '</tbody></table><p>'.wp_kses_post(paginate_links(['base'=>add_query_arg('pg','%#%'),'format'=>'','current'=>$page,'total'=>ceil(count($items)/25)])??'').'</p></div>';
}
