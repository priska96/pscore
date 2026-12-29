<?php
namespace PSCORE;

final class Pairing {
    const DAYS = ['월','화','수','목','금','토','일'];
    const LEVELS = ['영어'=>'english','회화'=>'conversation','문법'=>'grammar','읽기'=>'reading',
        '쓰기'=>'writing','토익'=>'toeic','토플'=>'toefl','논술'=>'discuss','과학'=>'science',
        '컴퓨터'=>'computer','수학'=>'math','국어'=>'korean','중국어'=>'chinese'];
    const ENGLISH = ['회화','문법','읽기','쓰기','토익','토플'];

    static function subjects(array $raw): array {
        $aliases = ['math'=>'수학','mathematics'=>'수학','english'=>'영어','science'=>'과학',
            'conversation'=>'회화','grammar'=>'문법','reading'=>'읽기','writing'=>'쓰기',
            'toeic'=>'토익','toefl'=>'토플','korean'=>'국어','chinese'=>'중국어','computer'=>'컴퓨터'];
        $result = [];
        foreach ($raw as $item) {
            $key = strtolower(trim(preg_replace('/^영어\((.+)\)$/u','$1',trim($item))));
            $key = $aliases[$key] ?? $key;
            if (!in_array($key,['','무관','기타','other','any','default'],true) && !str_contains($key,'?')) {
                $result[$key] = $key;
            }
        }
        return array_values($result);
    }

    static function age(string $birth, string $today): ?int {
        $date = \DateTimeImmutable::createFromFormat('!Ymd',str_replace('-','',$birth));
        if (!$date || $date->format('Ymd') !== str_replace('-','',$birth)) return null;
        $diff = $date->diff(new \DateTimeImmutable($today));
        return !$diff->invert && $diff->y <= 115 ? $diff->y : null;
    }

    static function ageFits(string $pref, ?int $own, ?int $other): bool {
        if (!$pref || $pref === '무관') return true;
        if ($other === null) return false;
        $pref = str_replace(' ','',$pref);
        if ($pref === '본인보다적은나이') return $own !== null && $other < $own;
        if ($pref === '본인보다많은나이') return $own !== null && $other > $own;
        if (!preg_match('/^(\d+)대(초반|중반|후반)?(이상|이하)?$/u',$pref,$m)) return false;
        [$low,$high] = [''=>[0,9],'초반'=>[0,3],'중반'=>[4,6],'후반'=>[7,9]][$m[2]??''];
        return (($m[3]??'')==='이하' || $other >= $m[1]+$low)
            && (($m[3]??'')==='이상' || $other <= $m[1]+$high);
    }

    static function hours(string $from,string $to): array {
        if (!ctype_digit($from) || !ctype_digit($to) || (int)$from>=24 || (int)$to>24 || (int)$from===(int)$to) return [];
        // Retain hours beyond midnight until they are assigned to a weekday.
        return range((int)$from,(int)$to-1+((int)$to < (int)$from ? 24 : 0));
    }

    static function slots(array $profile): array {
        $slots=[];
        foreach ($profile['days'] as $day) {
            foreach ($profile['hours'] as $hour) {
                $slots[]=(array_search($day,self::DAYS,true)*24+$hour)%168;
            }
        }
        $slots=array_values(array_diff(array_unique($slots),$profile['occupied']??[]));
        return $slots;
    }

    static function distance(array $a,array $b): ?float {
        foreach ([$a,$b] as $p) {
            if (!is_numeric($p['lat']) || !is_numeric($p['lng']) || abs($p['lat'])>90 || abs($p['lng'])>180
                || ((float)$p['lat']===0.0 && (float)$p['lng']===0.0)) return null;
        }
        $h = sin(deg2rad($a['lat']-$b['lat'])/2)**2 +
            cos(deg2rad($a['lat']))*cos(deg2rad($b['lat']))*sin(deg2rad($a['lng']-$b['lng'])/2)**2;
        return 12742*asin(sqrt(min(1,$h)));
    }

    static function sharedSubjects(array $student,array $teacher): array {
        $subjects = array_intersect($student,$teacher);
        // A general English request can use a specialist, never infer a specialist qualification.
        if (in_array('영어',$student,true)) {
            $subjects = array_unique(array_merge($subjects,array_intersect(self::ENGLISH,$teacher)));
        }
        return array_values($subjects);
    }

    static function compare(array $s,array $t,float $radius): ?array {
        if ($s['id']===$t['id']) return null;
        $subjects = self::sharedSubjects($s['subjects'],$t['subjects']);
        if (!$subjects) return null;
        $schedule=[];
        $common=array_values(array_intersect(self::slots($s),self::slots($t)));
        foreach ($common as $slot) {
            $schedule[self::DAYS[intdiv($slot,24)]][]=$slot%24;
        }
        $days = $schedule ? array_keys($schedule) : array_intersect($s['days'],$t['days']);
        if (!$days || (!$schedule && !$s['flex'] && !$t['flex'])) return null;
        $hours = $schedule ? reset($schedule) : [];
        // For overnight windows only group days which share the displayed hours.
        if ($schedule) $days=array_keys(array_filter($schedule,fn($h)=>$h===$hours));
        $km = null;
        $areas = [];
        foreach ($s['areas'] ?? [$s] as $a) foreach ($t['areas'] ?? [$t] as $b) {
            $distance = self::distance($a,$b);
            if ($distance!==null && ($km===null || $distance<$km)) {
                $km=$distance;
                $areas=[$a['name']??'', $b['name']??''];
            }
        }
        if ($km===null || $km>$radius) return null;
        $review = [];
        foreach ([[$s,$t],[$t,$s]] as [$a,$b]) {
            if (!self::ageFits($a['preferred_age'],$a['age'],$b['age'])) $review['age']=true;
            if (!in_array($a['preferred_gender'],['','무관'],true) &&
                (!in_array($b['gender'],['남','여'],true) || $a['preferred_gender']!==$b['gender'])) $review['gender']=true;
        }
        $level=$t['preferred_level']??'';
        if ($level && $level!=='무관') {
            $compatible=array_filter($subjects,fn($subject)=>($s['levels'][$subject]??'')===$level);
            if ($compatible) $subjects=$compatible;
            else $review['level']=true;
        }
        if (!$hours) $review['time']=true;
        if ($s['unknown_days'] || $t['unknown_days']) $review['days']=true;
        // Prefer confirmed availability, then shorter travel and more shared slots.
        $cost = (int)round(1000*$km) + 20000*count($review) + 250*(7-count($days)) + 100*(24-count($hours));
        // A further compatible subject offsets up to 1 km of additional travel.
        $cost += 1000 * (count(self::LEVELS)-count($subjects));
        return ['slots'=>$common,'subjects'=>array_values($subjects),'days'=>array_values($days),'hours'=>array_values($hours),
            'areas'=>$areas,'km'=>$km,'review'=>array_keys($review),'cost'=>$cost];
    }

    // Successive shortest augmenting paths. Reverse edges let a student switch
    // teachers when another student has only one compatible option.
    static function assign(array $edges): array {
        $pairs = $owners = [];
        while (true) {
            $queue = new \SplQueue();
            $distance = $prev = [];
            foreach ($edges as $s=>$choices) {
                if (!isset($pairs[$s])) {
                    $queue->enqueue($s);
                    $distance[$s]=0;
                }
            }
            $best=PHP_INT_MAX;
            $end=null;
            while (!$queue->isEmpty()) {
                $s=$queue->dequeue();
                foreach ($edges[$s] as $t=>$edge) {
                    $cost=$distance[$s]+$edge['cost'];
                    if (!isset($owners[$t])) {
                        if ($cost<$best) {
                            $best=$cost;
                            $end=[$s,$t];
                        }
                        continue;
                    }
                    $next=$owners[$t];
                    $cost-=$edges[$next][$t]['cost'];
                    if ($cost<($distance[$next]??PHP_INT_MAX)) {
                        $distance[$next]=$cost;
                        $prev[$next]=$s;
                        $queue->enqueue($next);
                    }
                }
            }
            if (!$end) return $pairs;
            [$s,$t]=$end;
            while (true) {
                $old=$pairs[$s]??null;
                $owners[$t]=$s;
                $pairs[$s]=$t;
                if ($old===null) break;
                $t=$old;
                $s=$prev[$s];
            }
        }
    }
}
