<?php
namespace PscoreBoard;
defined('ABSPATH') || exit;

function label($en,$ko){
    $lang=!is_admin() && function_exists('pll_current_language') ? pll_current_language() : '';
    return str_starts_with($lang ?: determine_locale(),'ko') ? $ko : $en;
}
function create_button($board,$url){
    if (!$board->isWriter()) return;
    $id=(int)$board->id;
    $directory=in_array($id,[1,6,10,11],true);
    $teacher=in_array($id,[1,10],true);
    if ($directory && function_exists('PSCORE\profile_url')){
        if (!current_user_can('manage_options')) return;
        $href=add_query_arg('kind',$teacher?'teacher':'student',\PSCORE\profile_url());
    } else {
        $href=(clone $url)->getContentEditor();
    }
    $class=match($board->skin){
        'first-real-estate'=>'kboard-first-real-estate-button-small',
        'first-real-estate-admin'=>'kboard-first-real-estate-admin-button-small',
        'pscore-gallery'=>'kboard-ocean-gallery-button-small',
        default=>'kboard-default-button-small'
    };
    $name=match($id){
        1,10=>label('Add a Teacher','선생님 등록하기'),
        6,11=>label('Add a Student','학생 등록하기'),
        2=>label('New Notice','공지사항 작성'),
        5=>label('Add Photos','사진 등록'),
        9=>label('New Lesson Log','수업일지 작성'),
        default=>label('New Post','글쓰기')
    };
    echo '<div class="edu-board-actions edu-board-create"><a class="'.$class.'" target="_top" href="'.esc_url($href).'">'.esc_html($name).'</a></div>';
}
function actions($board,$url,$content,$bottom=false,$reply=false){
    $uid=$content->uid;
    echo '<div class="edu-board-actions'.($bottom?' edu-board-end':'').'">';
    echo '<a class="kboard-default-button-small edu-return" href="'.esc_url((clone $url)->getBoardList()).'">'.label('List','목록').'</a>';
    if (!$bottom){
        if ($reply && $board->isReply() && !$content->notice)
            echo '<a class="kboard-default-button-small" href="'.esc_url((clone $url)->set('parent_uid',$uid)->set('mod','editor')->toString()).'">'.label('Reply','답글').'</a>';
        if ($content->isEditor() || $board->permission_write==='all'){
            echo '<a class="kboard-default-button-small" href="'.esc_url((clone $url)->getContentEditor($uid)).'">'.label('Edit','수정').'</a>';
            echo '<a class="kboard-default-button-small" href="'.esc_url((clone $url)->getContentRemove($uid)).'" onclick="return confirm('.esc_attr(wp_json_encode(label('Delete this post?','이 게시글을 삭제하시겠습니까?'))).')">'.label('Delete','삭제').'</a>';
        }
    }
    echo '</div>';
}
?>
<style>
body .edu-board-actions{display:flex;align-items:center;flex-wrap:wrap;clear:both;gap:10px;width:100%;margin:0 0 16px;box-sizing:border-box}
body .edu-board-actions.edu-board-create{justify-content:flex-end}
body .edu-board-actions.edu-board-end{margin:18px 0 0}
body .edu-board-actions a.edu-return{margin-right:auto}
#kboard-first-real-estate-list .kboard-list-wrap .kboard-list-header{display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:14px 0}
#kboard-first-real-estate-list .kboard-list-header .edu-board-create{width:auto;clear:none;margin:0 0 0 auto}
/* Match the row/column switch in skin/default/style.css. */
#kboard-document .kboard-document-navi .kboard-next-document a.d_border_line{border-top:0}
@media screen and (max-width:768px){
  #kboard-document .kboard-document-navi .kboard-next-document a.d_border_line{border-top:1px dashed #aaa}
}
@media print{body .edu-board-actions{display:none}}
</style>
