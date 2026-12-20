<?php
defined('ABSPATH') || exit;
/* Sentiment, topic tagging and the numbers behind the dashboard.
 * Sentiment is a small word list with weights, negation ("not good") and intensifiers ("really slow"),
 * blended with the score when there is one. It runs on the server with no outside service, so it is
 * predictable and private; a team can always correct a tag by hand. */

const CW_LEXICON=[
    // positive
    'love'=>3,'loved'=>3,'loving'=>3,'amazing'=>3,'awesome'=>3,'excellent'=>3,'fantastic'=>3,'perfect'=>3,'outstanding'=>3,'wonderful'=>3,'best'=>3,'delicious'=>3,'superb'=>3,'brilliant'=>3,
    'great'=>2,'good'=>1.5,'nice'=>1.5,'friendly'=>2,'helpful'=>2,'happy'=>2,'pleasant'=>2,'kind'=>2,'warm'=>1.5,'welcoming'=>2,'fresh'=>1.5,'tasty'=>2,'clean'=>1.5,'quick'=>1.5,'fast'=>1.5,
    'easy'=>1.5,'smooth'=>1.5,'recommend'=>2,'recommended'=>2,'thanks'=>1.5,'thank'=>1.5,'thankful'=>2,'grateful'=>2,'impressed'=>2,'enjoyed'=>2,'enjoy'=>2,'cozy'=>1.5,'beautiful'=>2,
    'professional'=>2,'polite'=>2,'patient'=>2,'gentle'=>2,'reliable'=>2,'efficient'=>2,'affordable'=>1.5,'worth'=>1.5,'favorite'=>2.5,'favourite'=>2.5,'fixed'=>1,'resolved'=>1.5,'solved'=>1.5,
    'attentive'=>2,'knowledgeable'=>2,'thorough'=>1.5,'on time'=>1.5,'spotless'=>2.5,'lovely'=>2.5,'glad'=>1.5,'satisfied'=>2,'pleased'=>2,'fair'=>1,'consistent'=>1.5,'comfortable'=>1.5,'calm'=>1,
    // negative
    'terrible'=>-3,'awful'=>-3,'horrible'=>-3,'worst'=>-3,'disgusting'=>-3,'rude'=>-3,'unacceptable'=>-3,'furious'=>-3,'hate'=>-3,'hated'=>-3,'never again'=>-3,'scam'=>-3,'sick'=>-2.5,
    'bad'=>-2,'poor'=>-2,'slow'=>-2,'cold'=>-1,'dirty'=>-2.5,'messy'=>-2,'broken'=>-2,'wrong'=>-2,'late'=>-1.5,'disappointed'=>-2.5,'disappointing'=>-2.5,'frustrated'=>-2.5,'frustrating'=>-2.5,
    'annoying'=>-2,'annoyed'=>-2,'confusing'=>-2,'confused'=>-1.5,'expensive'=>-1.5,'overpriced'=>-2.5,'pricey'=>-1,'burnt'=>-2,'stale'=>-2,'bland'=>-1.5,'noisy'=>-1.5,'loud'=>-1,'crowded'=>-1,
    'wait'=>-0.5,'waited'=>-1.5,'waiting'=>-1,'forever'=>-1.5,'ignored'=>-2.5,'unprofessional'=>-2.5,'unhelpful'=>-2.5,'mistake'=>-1.5,'missing'=>-1.5,'lost'=>-1.5,'damaged'=>-2,'crash'=>-2,
    'crashes'=>-2,'crashed'=>-2,'bug'=>-1.5,'buggy'=>-2,'glitch'=>-1.5,'error'=>-1.5,'fail'=>-2,'failed'=>-2,'useless'=>-2.5,'problem'=>-1.5,'issue'=>-1,'issues'=>-1,'complaint'=>-1.5,
    'refund'=>-1.5,'cancel'=>-1,'cancelled'=>-1.5,'overcharged'=>-2.5,'charged twice'=>-2.5,'sticky'=>-1.5,'smelly'=>-2,'painful'=>-2,'hurt'=>-2,'unsafe'=>-3,'sad'=>-1.5,'upset'=>-2,'angry'=>-2.5,
    'meh'=>-1,'mediocre'=>-1.5,'lukewarm'=>-1,'watery'=>-1.5,'soggy'=>-1.5,'tiny'=>-1,'cramped'=>-1,'impossible'=>-1.5,'nobody'=>-1,'never'=>-1,'not worth'=>-2,'too long'=>-1.5,'sold out'=>-1,
];
const CW_NEGATORS=['not','no','never','isn\'t','wasn\'t','aren\'t','weren\'t','don\'t','didn\'t','doesn\'t','can\'t','couldn\'t','won\'t','hardly','barely','nothing','without'];
const CW_BOOSTERS=['very'=>1.4,'really'=>1.4,'so'=>1.3,'super'=>1.5,'extremely'=>1.7,'incredibly'=>1.6,'absolutely'=>1.5,'totally'=>1.3,'too'=>1.3,'quite'=>1.1,'pretty'=>1.1];
const CW_URGENT=['food poisoning','allergic reaction','injur*','hospital','unsafe','lawsuit','lawyer','police','stolen','fraud','discriminat*','harass*'];

function cw_words_regex($word){
    $w=mb_strtolower(trim($word));
    if($w==='')return '';
    $star=str_ends_with($w,'*');
    $w=rtrim($w,'*');
    return '/(?<![\p{L}\p{N}])'.preg_quote($w,'/').($star?'[\p{L}\p{N}\']*':'(?![\p{L}\p{N}])').'/u';
}
// The first of $words found in $text, or ''.
function cw_match_words($text,$words){
    $t=mb_strtolower((string)$text);
    foreach($words as $w){
        $re=cw_words_regex($w);
        if($re && preg_match($re,$t))return rtrim(trim($w),'*');
    }
    return '';
}
// Every keyword hit in $text, as [start, length] byte offsets, for highlighting.
function cw_word_hits($text,$words){
    $t=mb_strtolower((string)$text);
    $hits=[];
    foreach($words as $w){
        $re=cw_words_regex($w);
        if($re && preg_match_all($re,$t,$m,PREG_OFFSET_CAPTURE))foreach($m[0] as [$s,$o])$hits[]=[$o,strlen($s)];
    }
    usort($hits,fn($a,$b)=>$a[0]<=>$b[0]);
    $out=[];$end=-1;
    foreach($hits as $h){ if($h[0]>=$end){$out[]=$h;$end=$h[0]+$h[1];} }
    return $out;
}
function cw_text_polarity($text){
    $t=mb_strtolower(str_replace(['’','‘'],"'",(string)$text));
    if(trim($t)==='')return [0.0,0];
    $sum=0.0;$hits=0;
    // Two-word entries first, then remove them so their words don't count twice.
    foreach(CW_LEXICON as $w=>$v){
        if(!str_contains($w,' '))continue;
        $n=substr_count($t,$w);
        if($n){$sum+=$v*$n;$hits+=$n;$t=str_replace($w,' ',$t);}
    }
    $tokens=preg_split('/[^\p{L}\p{N}\']+/u',$t,-1,PREG_SPLIT_NO_EMPTY);
    foreach($tokens as $i=>$tok){
        if(!isset(CW_LEXICON[$tok]))continue;
        $v=CW_LEXICON[$tok];
        $b=$tokens[$i-1]??'';
        if(isset(CW_BOOSTERS[$b]))$v*=CW_BOOSTERS[$b];
        for($j=max(0,$i-3);$j<$i;$j++)if(in_array($tokens[$j],CW_NEGATORS,true)){$v*=-0.75;break;}
        $sum+=$v;$hits++;
    }
    if(preg_match_all('/!/',$t)>1)$sum*=1.15;
    return [$sum/sqrt($sum*$sum+6),$hits];
}
// Sentiment (-1, 0 or 1), polarity (-1 to 1), matched topic keys and an urgency flag for a comment.
function cw_analyze($comment,$kind,$score,$topics){
    [$p,$hits]=cw_text_polarity($comment);
    $prior=null;
    if($score!==null && $kind==='nps')$prior=((int)$score-7)/4.5;
    if($score!==null && $kind==='csat')$prior=((int)$score-3.4)/1.8;
    if($prior!==null){
        $prior=max(-1,min(1,$prior));
        $p=$hits?($p*0.7+$prior*0.3):$prior*0.8;
    }
    $p=round(max(-1,min(1,$p)),3);
    $sentiment=$p>0.2?1:($p<-0.2?-1:0);
    $matched=[];
    foreach($topics as $key=>$t)if(cw_match_words($comment,(array)$t['words'])!=='')$matched[]=$key;
    return ['sentiment'=>$sentiment,'polarity'=>$p,'topics'=>$matched,'urgent'=>cw_match_words($comment,CW_URGENT)!==''];
}
// Re-tags every row after topics change. Hand-picked topics are kept.
function cw_retag_all($org){
    global $wpdb;
    $topics=cw_topics($org);
    $n=0;
    foreach($wpdb->get_results($wpdb->prepare('SELECT id,comment,kind,score,topics,events FROM '.cw_table().' WHERE org=%d',(int)$org)) as $r){
        $manual=str_contains((string)$r->events,'"Topics changed');
        if($manual)continue;
        $a=cw_analyze($r->comment,$r->kind,$r->score===null?null:(int)$r->score,$topics);
        $new=$a['topics']?','.implode(',',$a['topics']).',':'';
        if($new!==$r->topics){cw_update_row($r->id,['topics'=>$new]);$n++;}
    }
    return $n;
}

function cw_nps($prom,$det,$n){ return $n?(int)round(($prom-$det)/$n*100):0; }
function cw_csat($sat,$n){ return $n?(int)round($sat/$n*100):0; }

/* Headline numbers for a date range, inclusive. */
function cw_metrics($org,$from,$to,$extra=[]){
    global $wpdb;
    $where=cw_feedback_where($org,$extra+['from'=>$from,'to'=>$to]);
    $r=$wpdb->get_row("SELECT COUNT(*) total,
        SUM(kind='nps') nps_n, SUM(kind='nps' AND score>=9) prom, SUM(kind='nps' AND score BETWEEN 7 AND 8) pas, SUM(kind='nps' AND score<=6) det,
        SUM(kind='csat') csat_n, SUM(kind='csat' AND score>=4) sat, AVG(CASE WHEN kind='csat' THEN score END) csat_avg,
        SUM(sentiment=1) pos, SUM(sentiment=0) neu, SUM(sentiment=-1) neg,
        SUM(status IN ('new','triaged','progress')) open, SUM(status='new') fresh, SUM(reply<>'') replied,
        AVG(CASE WHEN first_touch IS NOT NULL THEN TIMESTAMPDIFF(MINUTE,created,first_touch) END) first_min,
        AVG(CASE WHEN closed_at IS NOT NULL THEN TIMESTAMPDIFF(MINUTE,created,closed_at) END) close_min
        FROM ".cw_table()." WHERE $where",ARRAY_A);
    $first=$r['first_min']??null;
    $close=$r['close_min']??null;
    $r=array_map(fn($v)=>$v===null?0:(float)$v,(array)$r);
    $total=(int)$r['total'];
    return [
        'total'=>$total,'nps_n'=>(int)$r['nps_n'],'prom'=>(int)$r['prom'],'pas'=>(int)$r['pas'],'det'=>(int)$r['det'],'nps'=>cw_nps($r['prom'],$r['det'],$r['nps_n']),
        'csat_n'=>(int)$r['csat_n'],'csat'=>cw_csat($r['sat'],$r['csat_n']),'csat_avg'=>round($r['csat_avg'],1),
        'pos'=>(int)$r['pos'],'neu'=>(int)$r['neu'],'neg'=>(int)$r['neg'],'neg_pct'=>$total?(int)round($r['neg']/$total*100):0,'pos_pct'=>$total?(int)round($r['pos']/$total*100):0,
        'open'=>(int)$r['open'],'fresh'=>(int)$r['fresh'],'replied'=>(int)$r['replied'],
        'first_h'=>$first===null?null:$first/60,'close_h'=>$close===null?null:$close/60,
    ];
}
// The same length of time just before [$from, $to], for "compared with" deltas.
function cw_prev_range($from,$to){
    $a=cw_date($from);$b=cw_date($to);
    $days=(int)$a->diff($b)->format('%a')+1;
    return [$a->modify('-'.$days.' days')->format('Y-m-d'),$a->modify('-1 day')->format('Y-m-d')];
}
function cw_range($key){
    $days=['7'=>7,'30'=>30,'90'=>90,'365'=>365][$key]??30;
    $to=cw_now();
    return [$to->modify('-'.($days-1).' days')->format('Y-m-d'),$to->format('Y-m-d'),$days];
}
/* NPS, CSAT, volume and sentiment over time. Buckets are days, weeks or months depending on the range. */
function cw_trend($org,$from,$to,$extra=[]){
    global $wpdb;
    $a=cw_date($from);$b=cw_date($to);
    $days=(int)$a->diff($b)->format('%a')+1;
    $unit=$days<=31?'day':($days<=120?'week':'month');
    $buckets=[];
    // Include the six preceding days in the first rolling average, then hide those buckets.
    $cur=$unit==='day'?$a->modify('-6 days'):$a;
    $query_start=$cur->format('Y-m-d');
    if($unit==='week')$cur=$a->modify('monday this week');
    if($unit==='month')$cur=$a->modify('first day of this month');
    while($cur<=$b){
        $key=$cur->format('Y-m-d');
        $label=$unit==='month'?$cur->format('M'):$cur->format('M j');
        $buckets[$key]=['label'=>$label,'from'=>$key,'n'=>0,'nps_n'=>0,'prom'=>0,'det'=>0,'csat_n'=>0,'sat'=>0,'pos'=>0,'neg'=>0,'neu'=>0];
        $cur=$cur->modify('+1 '.$unit);
    }
    $rows=$wpdb->get_results('SELECT kind,score,sentiment,created FROM '.cw_table().' WHERE '.cw_feedback_where($org,$extra+['from'=>$query_start,'to'=>$to]));
    $keys=array_keys($buckets);
    foreach($rows as $r){
        $d=substr($r->created,0,10);
        $k=null;
        for($i=count($keys)-1;$i>=0;$i--)if($keys[$i]<=$d){$k=$keys[$i];break;}
        if($k===null)continue;
        $bk=&$buckets[$k];
        $bk['n']++;
        if($r->kind==='nps' && $r->score!==null){$bk['nps_n']++; if($r->score>=9)$bk['prom']++; if($r->score<=6)$bk['det']++;}
        if($r->kind==='csat' && $r->score!==null){$bk['csat_n']++; if($r->score>=4)$bk['sat']++;}
        $bk[$r->sentiment>0?'pos':($r->sentiment<0?'neg':'neu')]++;
        unset($bk);
    }
    foreach($buckets as &$bk){
        $bk['nps']=$bk['nps_n']?cw_nps($bk['prom'],$bk['det'],$bk['nps_n']):null;
        $bk['csat']=$bk['csat_n']?cw_csat($bk['sat'],$bk['csat_n']):null;
    }
    unset($bk);
    $points=array_values($buckets);
    // A day holds only a handful of scores, so daily points plot the NPS of the 7 days ending that day.
    if($unit==='day'){
        $orig=$points;
        $points=array_slice($orig,6);
        foreach($points as $i=>&$p){
            $win=array_slice($orig,$i,7);
            $n=array_sum(array_column($win,'nps_n'));
            $p['nps_day']=$p['nps'];
            $p['nps']=$n?cw_nps(array_sum(array_column($win,'prom')),array_sum(array_column($win,'det')),$n):null;
            $p['nps_n']=$n;
        }
        unset($p);
    }
    return ['unit'=>$unit,'points'=>$points,'rolling'=>$unit==='day'];
}
/* Per topic: mentions, share of negative comments, NPS among mentions and the change in mentions from the previous range. */
function cw_topic_stats($org,$from,$to,$extra=[]){
    global $wpdb;
    [$pf,$pt]=cw_prev_range($from,$to);
    $topics=cw_topics($org);
    $stat=[];
    foreach($topics as $k=>$t)$stat[$k]=['key'=>$k,'name'=>$t['name'],'color'=>$t['color'],'n'=>0,'prev'=>0,'neg'=>0,'pos'=>0,'nps_n'=>0,'prom'=>0,'det'=>0];
    foreach([[$from,$to,'n'],[$pf,$pt,'prev']] as [$f,$t2,$col]){
        $rows=$wpdb->get_results('SELECT topics,sentiment,kind,score FROM '.cw_table().' WHERE '.cw_feedback_where($org,$extra+['from'=>$f,'to'=>$t2])." AND topics<>''");
        foreach($rows as $r)foreach(cw_row_topics($r) as $k){
            if(!isset($stat[$k]))continue;
            $stat[$k][$col]++;
            if($col!=='n')continue;
            if($r->sentiment<0)$stat[$k]['neg']++;
            if($r->sentiment>0)$stat[$k]['pos']++;
            if($r->kind==='nps' && $r->score!==null){$stat[$k]['nps_n']++; if($r->score>=9)$stat[$k]['prom']++; if($r->score<=6)$stat[$k]['det']++;}
        }
    }
    foreach($stat as &$s){
        $s['neg_pct']=$s['n']?(int)round($s['neg']/$s['n']*100):0;
        $s['nps']=$s['nps_n']?cw_nps($s['prom'],$s['det'],$s['nps_n']):null;
        $s['delta']=$s['prev']?(int)round(($s['n']-$s['prev'])/$s['prev']*100):($s['n']?100:0);
    }
    unset($s);
    usort($stat,fn($a,$b)=>$b['n']<=>$a['n']);
    return $stat;
}
function cw_group_counts($org,$from,$to,$col,$extra=[]){
    global $wpdb;
    if(!in_array($col,['channel','location'],true))return [];
    $rows=$wpdb->get_results("SELECT $col g, COUNT(*) n, SUM(kind='nps') nps_n, SUM(kind='nps' AND score>=9) prom, SUM(kind='nps' AND score<=6) det, SUM(sentiment=-1) neg
        FROM ".cw_table().' WHERE '.cw_feedback_where($org,$extra+['from'=>$from,'to'=>$to])." GROUP BY $col ORDER BY n DESC");
    return array_map(fn($r)=>['g'=>$r->g,'n'=>(int)$r->n,'nps'=>$r->nps_n?cw_nps($r->prom,$r->det,$r->nps_n):null,'neg_pct'=>$r->n?(int)round($r->neg/$r->n*100):0],$rows);
}
// NPS segment of a single row: promoter, passive or detractor (CSAT 5 / 3-4 / 1-2). Text-only rows have none.
function cw_segment($row){
    if($row->score===null)return '';
    $s=(int)$row->score;
    if($row->kind==='nps')return $s>=9?'promoter':($s>=7?'passive':'detractor');
    if($row->kind==='csat')return $s>=5?'promoter':($s>=3?'passive':'detractor');
    return '';
}
