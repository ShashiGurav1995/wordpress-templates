<?php
defined('ABSPATH') || exit;
/* Report figures for a period, built from each conversation's message log, response log and resolve log. */
function rf_stats($org,$days=7){
    $since=time()-$days*DAY_IN_SECONDS;
    $tz=wp_timezone();
    $target=(int)rf_oset($org,'sla',15)*60;
    $s=['resp'=>[],'met'=>0,'resolved'=>0,'csat'=>[],'convs'=>0,'in'=>0,'out'=>0,'by_day'=>[],'by_hour'=>array_fill(0,24,0),'agents'=>[]];
    for($i=$days-1;$i>=0;$i--)$s['by_day'][(new DateTimeImmutable('@'.(time()-$i*DAY_IN_SECONDS)))->setTimezone($tz)->format('Y-m-d')]=0;
    $agent=function($uid)use(&$s){ $s['agents'][$uid]??=['replies'=>0,'resp'=>[],'resolved'=>0,'csat'=>[]]; };
    foreach(rf_convs($org) as $c){
        if(rf_status($c)==='spam')continue;
        $active=false;
        foreach(rf_msgs($c) as $m){
            $t=rf_ts($m['t']);
            if($t<$since)continue;
            if($m['dir']==='in'){
                $active=true;$s['in']++;
                $d=(new DateTimeImmutable('@'.$t))->setTimezone($tz);
                if(isset($s['by_day'][$d->format('Y-m-d')]))$s['by_day'][$d->format('Y-m-d')]++;
                $s['by_hour'][(int)$d->format('G')]++;
            }elseif($m['dir']==='out' && $m['by']){
                $s['out']++;$agent($m['by']);$s['agents'][$m['by']]['replies']++;
            }
        }
        if($active)$s['convs']++;
        foreach((array)rf_meta($c,'resp') as $r){
            if(!is_array($r) || rf_ts($r['t'])<$since)continue;
            $s['resp'][]=$r['s'];
            if($r['s']<=$target)$s['met']++;
            $agent($r['by']);$s['agents'][$r['by']]['resp'][]=$r['s'];
        }
        foreach((array)rf_meta($c,'res_log') as $r){
            if(!is_array($r) || rf_ts($r['t'])<$since)continue;
            $s['resolved']++;
            if($r['by']){$agent($r['by']);$s['agents'][$r['by']]['resolved']++;}
        }
        $score=(int)rf_meta($c,'csat');
        if($score && rf_ts((string)rf_meta($c,'csat_at'))>=$since){
            $s['csat'][]=$score;
            if($a=rf_assignee($c)){$agent($a);$s['agents'][$a]['csat'][]=$score;}
        }
    }
    $s['median']=rf_median($s['resp']);
    $s['p90']=rf_pct($s['resp'],90);
    $s['met_pct']=$s['resp']?(int)round($s['met']/count($s['resp'])*100):null;
    $s['csat_avg']=$s['csat']?round(array_sum($s['csat'])/count($s['csat']),1):null;
    return $s;
}
