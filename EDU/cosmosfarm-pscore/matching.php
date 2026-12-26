<?php
namespace PSCORE;
defined('ABSPATH') || exit;
require_once __DIR__.'/class/Pairing.php';
require_once __DIR__.'/weekly.php';

function tr($en,$ko) {
    return str_starts_with(determine_locale(),'ko') ? $ko : $en;
}

// Keep scalar meta for existing exports. Old single values need no migration.
function subject_values($value): array {
    $items=is_array($value)?$value:preg_split('/[|,;]+/u',(string)$value);
    $result=[];
    foreach ($items as $item) {
        if (!is_string($item)) continue;
        $item=trim($item);
        if ($item==='') continue;
        $key=Pairing::subjects([$item])[0]??'';
        $result[]=isset(Pairing::LEVELS[$key])?$key:$item;
    }
    return array_values(array_unique($result));
}

function subject_text($value): string {
    return implode('|',subject_values($value));
}

// Generic English includes the specialties, but booking one specialty need
// not consume the other explicitly listed specialties.
function reservation_keys($subjects): array {
    $keys=subject_values($subjects);
    if (in_array('영어',$keys,true)) return array_unique(array_merge($keys,Pairing::ENGLISH));
    if (array_intersect($keys,Pairing::ENGLISH)) $keys[]='영어';
    return $keys;
}

function busy($exclude=0,$drafts=false) {
    global $wpdb;
    $states=$drafts ? "'publish','draft','pending','future','private'" : "'publish','private'";
    $sql="SELECT p.ID, m.meta_key, m.meta_value FROM {$wpdb->posts} p
        JOIN {$wpdb->postmeta} m ON m.post_id=p.ID
        WHERE p.post_type='pscore_matching' AND p.post_status IN ($states) AND p.ID<>%d
        AND m.meta_key IN ('teacher_login','student_login','subject','status','_pscore_slots')";
    $matches=$result=[];
    foreach ($wpdb->get_results($wpdb->prepare($sql,$exclude)) as $r) {
        $matches[$r->ID][$r->meta_key]=maybe_unserialize($r->meta_value);
    }
    foreach ($matches as $id=>$match) {
        if (($match['status']??'')==='수업종료') continue;
        $s=strtolower(trim($match['student_login']??''));
        $t=strtolower(trim($match['teacher_login']??''));
        $keys=reservation_keys($match['subject']??'');
        // Historical records with no recognisable subject require staff review.
        if (!$keys || array_diff($keys,array_keys(Pairing::LEVELS))) $keys=['*'];
        foreach ([$s,$t] as $login) {
            if ($login==='') continue;
            if ($s && $t) $result[$login]['partners'][$login===$s?$t:$s]=$id;
            $slots=weekly_slots($match['_pscore_slots']??[]);
            foreach ($slots as $slot) $result[$login]['slots'][$slot]=$id;
            if ($slots && $login===$t && $keys!==['*']) continue;
            foreach ($keys as $key) $result[$login]['taken'][$key]=$id;
        }
    }
    return $result;
}

function free_subjects($subjects,$reservation): array {
    $taken=$reservation['taken']??[];
    if (isset($taken['*'])) return [];
    return array_values(array_diff($subjects,array_keys($taken)));
}

function pair_error($student,$teacher,$subjects,$reserved): string {
    $s=strtolower(trim($student));
    $t=strtolower(trim($teacher));
    $existing=$reserved[$s]['partners'][$t]??0;
    if ($existing) return tr('Edit this pair in match #','기존 매칭을 수정하세요. #').$existing;
    foreach ([$s,$t] as $login) {
        $taken=$reserved[$login]['taken']??[];
        $conflict=array_intersect_key($taken,array_flip(array_merge(['*'],subject_values($subjects))));
        if ($conflict) return tr('Subject already assigned in match #','이미 매칭된 과목입니다. #').reset($conflict);
    }
    return '';
}

function profile($uid,$user,$role,$o) {
    $student=$role==='student';
    $pref=$student?'member_student_teacher_':'member_teacher_student_';
    $values=static function($key,$fallback) use ($o) {
        return array_filter(array_map('trim',$o[$key]??explode('|',(string)$fallback)),'strlen');
    };
    $days=$values('member_week',$user->member_day);
    $any=in_array('무관',$days,true);
    $days=array_intersect(Pairing::DAYS,array_map(fn($d)=>str_replace('요일','',$d),$days));
    $start=$o['member_lesson_start'][0]??$user->member_lesson_start;
    $end=$o['member_lesson_end'][0]??$user->member_lesson_end;
    $hours=Pairing::hours($start,$end);
    if ($start==='무관' && $end==='무관') $hours=range(0,23);
    $levels=[];
    if ($student) {
        foreach (Pairing::LEVELS as $subject=>$suffix) $levels[$subject]=$user->{'member_student_level_'.$suffix};
    }
    $age=$user->{$pref.'age'} ?: ($o['member_student_teacher_age'][0]??'');
    $gender=$user->{$pref.'sex'} ?: ($student?'':($o['member_teacher_student_sex'][0]??''));
    return [
        'id'=>(int)$user->ID,'uid'=>$uid,'login'=>$user->user_login,
        'subjects'=>Pairing::subjects($values('subject_name',$user->member_student_level_chk)),
        'days'=>$any || !$days ? Pairing::DAYS : $days,'unknown_days'=>!$any && !$days,
        'hours'=>$hours,'flex'=>!empty($o['member_lesson_nego'][0]) || $start==='무관' || $end==='무관'
            || (!isset($o['member_lesson_start']) && (bool)$user->member_lesson_consultation),
        'lat'=>$o['map_location_lat'][0]??null,'lng'=>$o['map_location_lng'][0]??null,
        'age'=>Pairing::age($user->birthday1,wp_date('Y-m-d')),'gender'=>$user->member_sex,
        'levels'=>$levels,'preferred_level'=>$user->member_teacher_student_level,
        'preferred_age'=>$age,'preferred_gender'=>$gender,
    ];
}

function directory_profiles($exclude=0) {
    global $wpdb;
    $p=$wpdb->prefix;
    $boards=[];
    $students=$teachers=$blocked=[];
    $reserved=busy($exclude,true);
    $rows=$wpdb->get_results("SELECT c.uid,c.board_id,c.member_uid,o.option_key,o.option_value
        FROM {$p}kboard_board_content c JOIN {$p}kboard_board_option o ON c.uid=o.content_uid
        WHERE c.board_id IN (1,6,10,11) AND COALESCE(c.status,'')=''
        AND o.option_key IN ('user_login','subject_name','member_week','member_lesson_start','member_lesson_end',
        'member_lesson_nego','map_location_lat','map_location_lng','status','member_student_teacher_age','member_teacher_student_sex')
        ORDER BY c.uid DESC");
    foreach ($rows as $r) {
        $boards[$r->uid]['row']=$r;
        $boards[$r->uid]['options'][$r->option_key][]=$r->option_value;
    }
    $seen=[];
    foreach ($boards as $uid=>$item) {
        $r=$item['row'];
        $o=$item['options'];
        $role=in_array($r->board_id,[1,10])?'teacher':'student';
        $login=trim($o['user_login'][0]??'');
        $u=$login ? get_user_by('login',$login) : get_userdata($r->member_uid);
        if (!$u || !in_array($role,$u->roles,true) || isset($seen[$u->ID])) continue;
        if (!listed_member($u->ID,$uid)) continue;
        $seen[$u->ID]=true;
        if (array_filter($o['status']??[])) {
            $blocked[$u->ID]=true;
            continue;
        }
        $profile=profile($uid,$u,$role,$o);
        $claimed=$reserved[strtolower($u->user_login)]??[];
        $profile['occupied']=array_keys($claimed['slots']??[]);
        if ($profile['occupied'] && $profile['hours'] && !Pairing::slots($profile)) {
            $blocked[$u->ID]=true;
            continue;
        }
        $open=free_subjects($profile['subjects'],$claimed);
        if (!$open && ($profile['subjects'] || isset($claimed['taken']['*']))) {
            $blocked[$u->ID]=true;
            continue;
        }
        $profile['subjects']=$open;
        if ($role==='student') $students[$u->ID]=$profile;
        else $teachers[$u->ID]=$profile;
    }
    return compact('students','teachers','reserved','blocked');
}

function plan($radius) {
    ['students'=>$students,'teachers'=>$teachers,'reserved'=>$reserved]=directory_profiles();
    $choices=$automatic=[];
    foreach ($students as $s=>$student) {
        foreach ($teachers as $t=>$teacher) {
            if (isset($reserved[strtolower($student['login'])]['partners'][strtolower($teacher['login'])])) continue;
            $edge=Pairing::compare($student,$teacher,$radius);
            if (!$edge) continue;
            $choices[$s][$t]=$edge;
            if (!$edge['review']) $automatic[$s][$t]=$edge;
        }
        if (isset($choices[$s])) uasort($choices[$s],fn($a,$b)=>$a['cost']<=>$b['cost']);
    }
    $pairs=Pairing::assign($automatic);
    return compact('students','teachers','choices','pairs');
}

function invalid_pair($student,$teacher,$status,$exclude=0,$subjects=[]) {
    if (!in_array($status,['매칭중','수업중','수업종료'],true)) return tr('Invalid status.','상태를 확인하세요.');
    if ($status==='수업종료' && $exclude && get_post_status($exclude)==='publish') return '';
    $busy=busy($exclude,true);
    foreach (['student'=>$student,'teacher'=>$teacher] as $role=>$login) {
        $user=get_user_by('login',$login);
        if ($user && !available_member($user->ID) && $status!=='수업종료')
            return tr('Confirm participation and activate both accounts first.','계정 활성화와 참여 상태를 확인하세요.');
        if (!$user || !in_array($role,$user->roles,true) || strcasecmp($student,$teacher)===0)
            return tr('Check both usernames and roles.','아이디와 역할을 확인하세요.');
    }
    $error=pair_error($student,$teacher,$subjects,$busy);
    if ($error || !$exclude || $status==='수업종료') return $error;
    return weekly_error($exclude,$student,$teacher);
}

// ACF posts field keys. Keep manual overrides for staff with verified information.
add_action('pre_post_update',static function($id,$data){
    if (get_post_type($id)!=='pscore_matching' || !current_user_can('edit_post',$id)
        || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) return;
    $acf=wp_unslash($_POST['acf']??[]);
    $draft=in_array($data['post_status']??'',['draft','pending'],true);
    if ($draft && !isset($acf['field_5e4a2e1091131'])) return;
    if (!$draft && !in_array($data['post_status']??'',['publish','private','future'],true)) return;
    $acf+=['field_5e4a2e1091131'=>get_post_meta($id,'student_login',true),
        'field_5e4a2daf91130'=>get_post_meta($id,'teacher_login',true),
        'field_5e55cc0710278'=>get_post_meta($id,'status',true)];
    $selected=$acf['field_5e553dbf0e589']??get_post_meta($id,'subject',true);
    if (!subject_values($selected) && ($acf['field_5e55cc0710278']??'')!=='수업종료'
        && ($acf['field_5e4a2e1091131'] || $acf['field_5e4a2daf91130'])) {
        wp_die(esc_html(tr('Select at least one subject.','과목을 하나 이상 선택하세요.')),'',['back_link'=>true]);
    }
    if ($draft && (!$acf['field_5e4a2e1091131'] || !$acf['field_5e4a2daf91130'])) return;
    weekly_lock();
    $error=invalid_pair(trim($acf['field_5e4a2e1091131']??''),trim($acf['field_5e4a2daf91130']??''),$acf['field_5e55cc0710278']??'',$id,$selected);
    if ($error) wp_die(esc_html($error),'',['back_link'=>true]);
},10,2);

function create_draft($student,$teacher,$subject,$slots=[]) {
    $title=tr('Match','매칭').' '.wp_date('Y-m-d H:i:s').' #'.$student['uid'];
    $meta=['_pscore_slots'=>$slots,'student_login'=>$student['login'],'teacher_login'=>$teacher['login'],'subject'=>subject_text($subject),
        'match_date'=>wp_date('Ymd'),'status'=>'매칭중'];
    foreach (acf_get_fields('group_5e4a2ae12e336') as $field) {
        if (isset($meta[$field['name']])) $meta['_'.$field['name']]=$field['key'];
    }
    return wp_insert_post(wp_slash(['post_type'=>'pscore_matching','post_status'=>'draft','post_title'=>$title,'meta_input'=>$meta]),true);
}

function plan_digest($plan) {
    $selection=[];
    foreach ($plan['pairs'] as $s=>$t) $selection[]=[$s,$t,$plan['choices'][$s][$t]['subjects'],$plan['choices'][$s][$t]['slots'][0]??null];
    return hash('sha256',wp_json_encode($selection));
}

function radius($value) {
    return max(1,min(500,(int)$value));
}

add_action('admin_menu',static function(){
    $title=tr('Match planner','매칭 추천');
    add_submenu_page('edit.php?post_type=pscore_matching',$title,$title,'manage_options','pscore-pairing',static function(){
        require __DIR__.'/admin/planner.php';
    });
});

add_action('admin_post_pscore_plan',static function(){
    global $wpdb;
    if (!current_user_can('manage_options') || !current_user_can('edit_posts')) wp_die('Forbidden','',403);
    check_admin_referer('pscore_plan');
    if (!function_exists('acf_get_fields') || !acf_get_fields('group_5e4a2ae12e336')) wp_die('Matching fields unavailable');
    $radius=radius($_POST['radius']??20);
    $lock=$wpdb->prefix.'pscore_plan';
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,3)',$lock))) wp_die(tr('Please retry.','다시 시도하세요.'));
    $created=[];
    try {
        $plan=plan($radius);
        $batch=isset($_POST['batch']);
        $selected=$batch ? $plan['pairs'] : [(int)($_POST['student']??0)=>(int)($_POST['teacher']??0)];
        if ($batch && !hash_equals(plan_digest($plan),(string)$_POST['batch'])) {
            wp_die(tr('Suggestions changed. Reload the planner.','추천 목록이 변경되었습니다. 새로고침하세요.'));
        }
        foreach ($selected as $s=>$t) {
            $edge=$plan['choices'][$s][$t]??null;
            if (!$edge) wp_die(tr('This pair is no longer available.','매칭할 수 없습니다.'));
            $id=create_draft($plan['students'][$s],$plan['teachers'][$t],$edge['subjects'],array_slice($edge['slots'],0,1));
            if (is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
            if (!$edge['slots']) update_post_meta($id,'_pscore_needs_time',1);
            $created[]=$id;
        }
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    }
    $url=$batch ? admin_url('edit.php?post_type=pscore_matching&post_status=draft') : get_edit_post_link($created[0],'raw');
    wp_safe_redirect($url);
    exit;
});
