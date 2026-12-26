<?php
defined('ABSPATH')||exit;
function kit_asset($org,$id){
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.vale_table('assets').' WHERE org=%d AND id=%d',$org,$id));
}
function kit_booking($org,$id){
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.vale_table('bookings').' WHERE org=%d AND id=%d',$org,$id));
}
function kit_date($key){
    $v=vale_input($key);
    $d=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$v,wp_timezone());
    if(!$d || $d->format('Y-m-d\TH:i')!==$v) vale_error('Choose a valid local date and time.');
    return $d->format('Y-m-d H:i:s');
}
function vale_work($m,$action){
    global $wpdb;
    $assets=vale_table('assets');$book=vale_table('bookings');
    $org=$m->org;$id=absint(vale_input('id'));$manager=$m->role!=='Contributor';
    $where=['org'=>$org,'id'=>$id];
    $now=current_time('mysql');
    $wpdb->query('START TRANSACTION');
    try {
        // Lock the workspace before rechecking conflicts and handover state.
        if(!$wpdb->get_var($wpdb->prepare('SELECT id FROM '.vale_table('orgs').' WHERE id=%d FOR UPDATE',$org))) vale_error('Workspace unavailable.');
        if(in_array($action,['asset','retire'],true)){
            if(!$manager || ($id && !kit_asset($org,$id))) vale_error('Equipment unavailable.');
            if($action==='retire'){
                if($wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $book WHERE org=%d AND asset=%d",$org,$id))) vale_error('This asset has booking history and must be retained.');
                $ok=$wpdb->delete($assets,$where);$message='removed an asset.';
            }else{
                $data=['name'=>vale_text('equipment'),'tag'=>vale_text('tagcode',80),'location'=>vale_text('location')];
                if(in_array('',$data,true)) vale_error('Complete all equipment details.');
                if($wpdb->get_var($wpdb->prepare("SELECT id FROM $assets WHERE org=%d AND tag=%s AND id!=%d",$org,$data['tag'],$id))) vale_error('This asset tag is already in use.');
                $ok=$id?$wpdb->update($assets,$data,$where):$wpdb->insert($assets,$data+['org'=>$org]);
                $message=($id?'updated ':'added ').$data['name'].'.';
            }
            $id=0;$tab='assets';
        }else{
            $tab='bookings';$b=kit_booking($org,$id);
            if(($id&&!$b)||(!$b&&$action!=='reserve')||($b&&!$manager&&$b->borrower!=$m->account)) vale_error('Booking unavailable.');
            if($b && $b->version!=intval(vale_input('version'))) vale_error('Booking changed. Refresh and try again.');
            $asset=kit_asset($org,$action==='reserve'?absint(vale_input('asset')):$b->asset);
            if(!$asset) vale_error('Select a valid asset.');
            if($action==='reserve'){
                $start=kit_date('starts');$end=kit_date('ends');
                if($b && $b->stage!=='Reserved') vale_error('Only reservations can be edited.');
                if($end<=$start||$end<=$now) vale_error('End time must follow the start and be in the future.');
                $who=$manager?absint(vale_input('borrower')):$m->account;
                if(!$who || (vale_member($who)->org??null)!==$org) vale_error('Choose a workspace member.');
                if($wpdb->get_var($wpdb->prepare("SELECT id FROM $book WHERE org=%d AND asset=%d AND id!=%d AND stage!='Returned' AND starts<%s AND ends>%s",$org,$asset->id,$id,$end,$start))) vale_error('Already booked during this time. Choose a different time or asset.');
                $data=['asset'=>$asset->id,'borrower'=>$who,'purpose'=>vale_text('purpose'),'starts'=>$start,'ends'=>$end,'version'=>1+(int)($b->version??0)];
                $ok=$b?$wpdb->update($book,$data,$where):$wpdb->insert($book,$data+['org'=>$org]);
                $message=($b?'rescheduled ':'reserved ').$asset->name.' for '.get_userdata($who)->display_name.' · '.substr($start,0,16);
                if(!$id)$id=$wpdb->insert_id;
            }elseif($action==='cancel' && $b->stage==='Reserved'){
                $ok=$wpdb->delete($book,$where);$id=0;$message='canceled a reservation for '.$asset->name.'.';
            }else{
                if(!$manager) vale_error('Only managers and owners can handle equipment.');
                if($action==='checkout' && $b->stage==='Reserved'){
                    if($now<$b->starts||$now>=$b->ends) vale_error('Check out during the reservation window. Edit the reservation to change the time.');
                    if($wpdb->get_var($wpdb->prepare("SELECT id FROM $book WHERE org=%d AND asset=%d AND stage='Out'",$org,$asset->id))) vale_error('Record the previous return first.');
                    $stage='Out';$message='checked out ';
                }elseif($action==='return' && $b->stage==='Out'){
                    $stage='Returned';$message='returned ';
                }else vale_error('Invalid booking transition.');
                $message.=$asset->name.'.';
                $ok=$wpdb->update($book,['stage'=>$stage,'version'=>$b->version+1],$where);
            }
        }
        if($ok===false) vale_error('Could not save. Try again.');
        vale_event($org,$message,$id);
        $wpdb->query('COMMIT');
    }catch(Throwable $e){$wpdb->query('ROLLBACK');throw $e;}
    vale_redirect($tab,['notice'=>'saved']);
}