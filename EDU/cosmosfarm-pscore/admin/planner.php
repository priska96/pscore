<?php
namespace PSCORE;
defined('ABSPATH') || exit;
$radius=radius($_GET['radius']??20);
$plan=plan($radius);
$txt=static fn($en,$ko)=>esc_html(tr($en,$ko));
$labels=['level'=>tr('skill level','학습 수준'),'age'=>tr('age','나이'),'gender'=>tr('gender','성별'),'time'=>tr('time to agree','시간 협의'),'days'=>tr('check days','요일 확인')];
$subjects=subject_labels();
$names=static fn($items)=>implode(', ',array_map(fn($x)=>$subjects[$x]??$x,$items));
?>
<div class="wrap">
<h1 class="wp-heading-inline"><?= $txt('Match planner','매칭 추천') ?></h1>
<a class="page-title-action" href="<?= esc_url(admin_url('post-new.php?post_type=pscore_matching')) ?>"><?= $txt('Manual match','직접 매칭') ?></a>
<a class="page-title-action" href="<?= esc_url(admin_url('edit.php?post_type=pscore_matching&post_status=draft')) ?>"><?= $txt('Edit drafts','임시글 편집') ?></a>
<p><?= $txt('Only people with an open Find a Teacher or Find a Student listing are included. Confirm they are still available before publishing. Drafts reserve the first shared hour (KST). Edit weekly times before publishing. Edit an existing pair to add another subject.','선생님 찾기 또는 학생 찾기 게시글이 열려 있는 사람만 표시됩니다. 발행 전 아직 가능한지 확인하세요. 첫 공통 시간 1시간을 예약합니다. 발행 전에 주간 시간을 확인하세요. 기존 매칭에서 과목을 추가하세요.') ?></p>
<form method="get">
<input type="hidden" name="post_type" value="pscore_matching"><input type="hidden" name="page" value="pscore-pairing">
<label><?= $txt('Maximum straight-line distance','최대 직선 거리') ?>
<input type="number" min="1" max="500" name="radius" value="<?= $radius ?>" required> km</label>
<button class="button"><?= $txt('Recalculate','다시 계산') ?></button>
</form>
<h2><?= count($plan['students']).' '.$txt('students','학생').' · '.count($plan['teachers']).' '.$txt('teachers','선생님').' · '.count($plan['pairs']).' '.$txt('suggested pairs','추천 매칭') ?></h2>
<p><?= $txt('Each round suggests one pair per person. Recalculate for remaining hours and subjects. A shared subject and day are required. Check flagged preferences manually.','한 번에 한 사람당 한 쌍을 추천합니다. 남은 시간과 과목은 다시 계산하세요. 과목과 요일이 일치해야 하며 표시된 선호 조건은 직접 확인하세요.') ?></p>
<form action="<?= esc_url(admin_url('admin-post.php')) ?>" method="post">
<?php wp_nonce_field('pscore_plan'); ?>
<input type="hidden" name="action" value="pscore_plan"><input type="hidden" name="radius" value="<?= $radius ?>">
<button class="button button-primary" name="batch" value="<?= esc_attr(plan_digest($plan)) ?>" <?= disabled(!$plan['pairs'],true,false) ?>><?= $txt('Create all suggested drafts','추천 매칭 전체 임시 저장') ?></button>
</form>
<style>
.pscore-planner{table-layout:fixed;width:100%;margin-top:16px}
.pscore-planner th,.pscore-planner td{vertical-align:middle}
.pscore-planner .pscore-student{width:22%}
.pscore-planner .pscore-action{width:12.5rem}
.pscore-planner .pscore-draft{margin:0}
.pscore-planner select{display:block;width:100%;max-width:100%;box-sizing:border-box}
.pscore-planner .pscore-action .button{width:100%;text-align:center;white-space:normal;height:auto;line-height:1.4}
.pscore-planner .description{margin:.35em 0 0}
</style>
<table class="widefat striped pscore-planner">
<thead><tr>
<th class="pscore-student"><?= $txt('Student','학생') ?></th>
<th class="pscore-teacher"><?= $txt('Suggested teacher','추천 선생님') ?></th>
<th class="pscore-action"><?= $txt('Action','작업') ?></th>
</tr></thead>
<tbody>
<?php foreach ($plan['students'] as $s=>$student):
    $options=$plan['choices'][$s]??[];
    $best=$plan['pairs'][$s]??0;
    if ($best) $options=[$best=>$options[$best]]+$options;
    $form_id='pscore-draft-'.(int)$s;
?>
<tr>
<td class="pscore-student"><strong><?= esc_html($student['login']) ?></strong><br><?= esc_html($names($student['subjects'])) ?></td>
<td class="pscore-teacher">
<?php if (!$options): ?>
<?= $txt('No matching listing in this distance. Check subjects, location and hours.','이 거리 안에 맞는 게시글이 없습니다. 과목, 위치, 시간을 확인하세요.') ?>
<?php else: ?>
<form id="<?= esc_attr($form_id) ?>" class="pscore-draft" method="post" action="<?= esc_url(admin_url('admin-post.php')) ?>">
<input type="hidden" name="_wpnonce" value="<?= esc_attr(wp_create_nonce('pscore_plan')) ?>">
<input type="hidden" name="action" value="pscore_plan"><input type="hidden" name="student" value="<?= (int)$s ?>">
<input type="hidden" name="radius" value="<?= $radius ?>">
<select name="teacher" aria-label="<?= esc_attr($txt('Suggested teacher','추천 선생님')) ?>">
<?php foreach ($options as $t=>$edge):
    $parts=[$plan['teachers'][$t]['login'],$names($edge['subjects']),number_format_i18n($edge['km'],1).' km',
        isset($edge['slots'][0]) ? slot_label($edge['slots'][0]) : tr('Agree a time','시간 협의')];
    if (!empty($edge['areas'][0])) $parts[]=implode(' ↔ ',$edge['areas']);
    if ($edge['review']) $parts[]='⚠ '.implode(', ',array_map(fn($key)=>$labels[$key],$edge['review']));
    $label=implode(' · ',$parts);
?>
<option value="<?= (int)$t ?>" title="<?= esc_attr($label) ?>" data-full="<?= esc_attr($label) ?>"><?= esc_html($label) ?></option>
<?php endforeach; ?>
</select>
<?php if (!$best): ?><p class="description"><?= $txt('Check this row manually. Another student may already have the closest teacher.','이 행은 직접 확인하세요. 다른 학생이 가장 가까운 선생님을 이미 배정받았을 수 있습니다.') ?></p><?php endif; ?>
</form>
<?php endif; ?>
</td>
<td class="pscore-action"><?php if ($options): ?><button class="button" form="<?= esc_attr($form_id) ?>"><?= $txt('Create and edit draft','임시 저장 및 편집') ?></button><?php endif; ?></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<script>
(function(){
const table=document.querySelector('.pscore-planner');
if(!table)return;
const canvas=document.createElement('canvas').getContext('2d');
const fit=select=>{
  const style=getComputedStyle(select);
  canvas.font=style.font;
  const width=Math.max(48,select.clientWidth-parseFloat(style.paddingLeft)-parseFloat(style.paddingRight)-24);
  for(const option of select.options){
    const full=option.dataset.full||option.textContent;
    option.dataset.full=full;
    if(canvas.measureText(full).width<=width){option.textContent=full;continue}
    let end=0;
    for(let i=1;i<=full.length;i++){
      if(canvas.measureText(full.slice(0,i).trimEnd()+'...').width>width)break;
      end=i;
    }
    option.textContent=(full.slice(0,end).trimEnd()||full.slice(0,1))+'...';
  }
  select.title=select.selectedOptions[0]?.dataset.full||'';
};
const all=()=>table.querySelectorAll('select[name=teacher]').forEach(fit);
table.addEventListener('change',event=>{if(event.target.name==='teacher')fit(event.target)});
addEventListener('resize',all);
if(window.ResizeObserver)new ResizeObserver(all).observe(table);
all();
})();
</script>
</div>
