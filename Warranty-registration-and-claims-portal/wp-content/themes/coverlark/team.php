<?php
defined('ABSPATH') || exit;
function cl_share($url) { ?>
<div class="share"><input aria-label="Shareable link" readonly value="<?=esc_attr($url)?>"><button class="btn small" data-copy><?=cl_icon('copy',17)?> Copy link</button></div>
<?php }
function cl_roles($v='Viewer') { ?>
<select aria-label="Staff role" name="role"><option <?php selected($v,'Viewer')?>>Viewer</option><option <?php selected($v,'Agent')?>>Agent</option></select>
<?php }
$key=get_transient('clk_last_'.$wid);
if(clk_get('notice')==='invite' && $key && clk_invite($key)):?>
<div class="message"><b>Invitation created</b><p>Share this private link with <?=esc_html(clk_invite($key)['email'])?>. It expires in seven days and works once.</p>
<?php cl_share(clk_url('join',['invite'=>$key]));?></div>
<?php endif;?>
<section class="panel stack">
<h2>Customer registration</h2>
<p>Share this link with customers to register products and track their own claims. Staff must verify each registration.</p>
<?php cl_share(clk_url('signup',['portal'=>get_option('clk_key_'.$wid)]));?>
</section>
<section class="panel stack">
<h2>Staff access</h2>
<p>Agents register products, verify coverage and update claims. Viewers have read-only access. Only the owner can delete records, manage staff and change plans.</p>
<?php foreach(clk_team($wid) as $person):$member_role=get_user_meta($person->ID,'clk_role',true);?>
<div class="member"><div><strong><?=esc_html($person->display_name)?></strong><small><?=esc_html($person->user_email)?></small></div>
<?php if($person->ID===$wid):?><b>Owner</b>
<?php else:cl_form('role',['record'=>$person->ID],'cluster');cl_roles($member_role);?><button class="textlink">Save role</button></form>
<?php cl_form('remove',['record'=>$person->ID],'remove');?><button class="textlink danger">Remove</button></form><?php endif;?></div>
<?php endforeach;?>
<h3>Invite a staff member</h3>
<?php cl_form('invite',[],'cluster');cl_field('email','Work email','email');cl_roles();?><button class="btn small">Create invite link</button></form>
</section>
<section class="panel">
<?php cl_form('rename',[],'cluster');cl_field('organization','Workspace name','text',$org);?><button class="btn small">Save name</button></form>
</section>
