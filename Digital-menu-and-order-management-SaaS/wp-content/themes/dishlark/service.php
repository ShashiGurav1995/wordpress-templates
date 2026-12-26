<?php
defined('ABSPATH') || exit;

function dl_install() {
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}dl_dishes (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        name varchar(100) NOT NULL,
        details varchar(250) NOT NULL,
        price int unsigned NOT NULL,
        available tinyint NOT NULL DEFAULT 1,
        photo varchar(500) NOT NULL DEFAULT '',
        PRIMARY KEY  (id),
        KEY workspace (workspace)
    ) $charset;");
    dbDelta("CREATE TABLE {$wpdb->prefix}dl_orders (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        seat varchar(50) NOT NULL,
        items text NOT NULL,
        total int unsigned NOT NULL,
        status varchar(20) NOT NULL DEFAULT 'New',
        created bigint unsigned NOT NULL,
        PRIMARY KEY  (id),
        KEY workspace (workspace,status)
    ) $charset;");
}
function dl_plans() {
    return [
        'starter'=>['name'=>'Starter','price'=>0,'annual'=>0,'seats'=>3,'dishes'=>20],
        'growth'=>['name'=>'Growth','price'=>29,'annual'=>288,'seats'=>10,'dishes'=>100],
        'pro'=>['name'=>'Pro','price'=>59,'annual'=>588,'seats'=>30,'dishes'=>500],
    ];
}
function dl_error($message, $status = 400) {
    wp_send_json_error($message,$status);
}
function dl_input($field,$limit=100) {
    $value = $_POST[$field] ?? '';
    return is_string($value) ? mb_substr(sanitize_text_field(wp_unslash($value)),0,$limit) : '';
}
function dl_limit($type,$limit) {
    $key = 'dl_rate_'.md5($type.'|'.($_SERVER['REMOTE_ADDR'] ?? ''));
    $count = (int)get_transient($key);
    if ($count >= $limit) dl_error('Too many attempts. Please try again in a minute.',429);
    set_transient($key,$count+1,60);
}
function dl_members($space) {
    $users = get_users(['meta_key'=>'dl_workspace','meta_value'=>(string)$space]);
    return array_map(fn($u)=>['id'=>$u->ID,'name'=>$u->display_name,'email'=>$u->user_email,
        'role'=>$space === $u->ID ? 'Owner' : get_user_meta($u->ID,'dl_role',true)], $users);
}
function dl_subscription($space) {
    return get_user_meta($space,'dl_subscription',true) ?: ['plan'=>'starter','cycle'=>'monthly','status'=>'free'];
}
function dl_create_space($user,$name) {
    update_user_meta($user,'dl_name',$name);
    update_user_meta($user,'dl_workspace',$user);
    update_user_meta($user,'dl_key',wp_generate_password(20,false));
}
function dl_auth($op) {
    if (is_user_logged_in()) dl_error('Log out before creating another account.');
    dl_limit('auth',15);
    $email = dl_input('email',200);
    $password = is_string($_POST['password'] ?? null) ? wp_unslash($_POST['password']) : '';
    if ($op==='login') {
        $user = wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if (is_wp_error($user)) dl_error('Email or password incorrect. Please try again.');
    } else {
        $name = dl_input('name');
        $restaurant = dl_input('restaurant');
        $token = dl_input('invite');
        if (!$name || !is_email($email) || strlen($password)<10 || strlen($password)>256 || (!$restaurant && !$token)) {
            dl_error('Enter your details and a password of at least 10 characters.');
        }
        if ($token) {
            $invite = get_transient('dl_inv_'.$token);
            if (!$invite || strcasecmp($email,$invite['email'])) dl_error('Use the invited email address and a valid invitation.');
            $space = $invite['workspace'];
            if (count(dl_members($space)) >= dl_plans()[dl_subscription($space)['plan']]['seats']) dl_error('This workspace has no open seats.');
        }
        $id = wp_insert_user(['user_login'=>'dl_'.wp_generate_password(18,false),'user_email'=>$email,
            'display_name'=>$name,'user_pass'=>$password,'role'=>'subscriber']);
        if (is_wp_error($id)) dl_error('Unable to register this email. If you have an account, log in.');
        if ($token) {
            delete_transient('dl_inv_'.$token);
            update_user_meta($id,'dl_role',$invite['role']);
            update_user_meta($id,'dl_workspace',$space);
        } else {
            dl_create_space($id,$restaurant);
        }
        wp_set_auth_cookie($id,true);
    }
    wp_send_json_success();
}
function dl_dishes($space,$public=false) {
    global $wpdb;
    $sql = "SELECT id,name,details,price,available,photo FROM {$wpdb->prefix}dl_dishes WHERE workspace=%d";
    if ($public) $sql .= " AND available=1";
    return $wpdb->get_results($wpdb->prepare($sql.' ORDER BY id ASC',$space),ARRAY_A);
}
function dl_public($op) {
    global $wpdb;
    $space = absint(dl_input('restaurant'));
    $key = get_user_meta($space,'dl_key',true);
    if (!$space || !$key || !hash_equals($key,dl_input('key'))) dl_error('This menu link is unavailable.',404);
    $dishes = dl_dishes($space,true);
    if ($op==='public_menu') {
        wp_send_json_success(['name'=>get_user_meta($space,'dl_name',true),'dishes'=>$dishes]);
    }
    dl_limit('order',20);
    $seat = dl_input('seat',50);
    $cart = json_decode(dl_input('cart',8000),true);
    if (!$seat || !is_array($cart) || !$cart || count($cart)>100) dl_error('Add items and enter a table number or pickup name.');
    $items = [];
    $total = 0;
    foreach ($dishes as $dish) {
        $qty = $cart[$dish['id']] ?? 0;
        if (!is_int($qty) || $qty<1 || $qty>50) continue;
        $items[] = ['name'=>$dish['name'],'qty'=>$qty,'price'=>(int)$dish['price']];
        $total += $qty * $dish['price'];
    }
    // Recalculate from current prices. Preserve a snapshot for historic tickets.
    if (count($items)!==count($cart) || $total!==(int)dl_input('total') || $total>2000000000) {
        dl_error('The menu has changed. Refresh and review your order.');
    }
    $ok = $wpdb->insert($wpdb->prefix.'dl_orders',['workspace'=>$space,'seat'=>$seat,
        'items'=>wp_json_encode($items),'total'=>$total,'created'=>time()]);
    if (!$ok) dl_error('Could not save the order. Please try again.');
    wp_send_json_success(['id'=>$wpdb->insert_id]);
}
function dl_orders($space) {
    global $wpdb;
    $rows = $wpdb->get_results($wpdb->prepare("SELECT id,seat,items,total,status,created FROM {$wpdb->prefix}dl_orders
        WHERE workspace=%d AND (status NOT IN ('Served','Cancelled') OR created>=%d) ORDER BY id DESC",
        $space,current_datetime()->setTime(0,0)->getTimestamp()), ARRAY_A);
    foreach ($rows as &$row) $row['items'] = json_decode($row['items'],true);
    return $rows;
}
function dl_api() {
    global $wpdb;
    if (!check_ajax_referer('dishlark','nonce',false)) dl_error('Session expired. Reload this page.',403);
    $op = dl_input('op');
    if (in_array($op,['signup','login'],true)) dl_auth($op);
    if (in_array($op,['public_menu','order'],true)) dl_public($op);
    $user = get_current_user_id();
    if (!$user) dl_error('Please log in again.',401);
    $space = (int)get_user_meta($user,'dl_workspace',true);
    if (!$space && $op==='create_workspace' && dl_input('restaurant')) {
        dl_create_space($user,dl_input('restaurant'));
        $space = $user;
    }
    if (!$space || !get_user_meta($space,'dl_key',true)) dl_error('Workspace unavailable.',403);
    $owner = $user === $space;
    $role = $owner ? 'Owner' : get_user_meta($user,'dl_role',true);
    $sub = dl_subscription($space);
    $plan = dl_plans()[$sub['plan']];
    $id = absint(dl_input('id'));
    $dish_table = $wpdb->prefix.'dl_dishes';
    $order_table = $wpdb->prefix.'dl_orders';
    $where = ['id'=>$id,'workspace'=>$space];
    if ($op==='poll') wp_send_json_success(dl_orders($space));
    if ($op==='status') {
        $next = ['New'=>'Preparing','Preparing'=>'Ready','Ready'=>'Served'];
        $from = dl_input('from');
        $to = dl_input('status');
        if (!isset($next[$from]) || ($to!==$next[$from] && $to!=='Cancelled')) dl_error('Invalid order transition.');
        if (!$wpdb->update($order_table,['status'=>$to],$where+['status'=>$from])) dl_error('Ticket already changed. Refresh to see its status.');
    } elseif ($op==='save_dish' || $op==='delete_dish') {
        if (!in_array($role,['Owner','Manager'],true)) dl_error('Manager access required.',403);
        if ($op==='delete_dish') {
            if (!$wpdb->delete($dish_table,$where)) dl_error('Dish no longer available.');
        } else {
            $name = dl_input('name');
            $price = dl_input('price');
            $photo = esc_url_raw(dl_input('photo',500),['http','https']);
            if (!$name || !is_numeric($price) || $price<0.01 || $price>9999) dl_error('Enter a dish and a price from $0.01 to $9,999.');
            $dish = ['name'=>$name,'details'=>dl_input('details',250),'price'=>(int)round($price*100),
                'photo'=>$photo,'available'=>dl_input('available')==='1' ? 1 : 0];
            if (!$id && count(dl_dishes($space)) >= $plan['dishes']) dl_error('Your plan’s menu is full.');
            $ok = $id ? $wpdb->update($dish_table,$dish,$where) : $wpdb->insert($dish_table,$dish+['workspace'=>$space]);
            if ($ok===false) dl_error('Could not save this dish.');
        }
    } elseif (in_array($op,['invite','role','remove','billing','rename'],true)) {
        if (!$owner) dl_error('Owner access required.',403);
        $new_role = dl_input('role');
        if (in_array($op,['invite','role'],true) && !in_array($new_role,['Manager','Kitchen'],true)) dl_error('Select a role.');
        if ($op==='invite') {
            $email = dl_input('email',200);
            if (!is_email($email) || email_exists($email)) dl_error('Enter an email that is new to Dishlark.');
            if (count(dl_members($space)) >= $plan['seats']) dl_error('All team seats are in use.');
            $token = wp_generate_password(32,false);
            set_transient('dl_inv_'.$token,['workspace'=>$space,'role'=>$new_role,'email'=>$email],2*DAY_IN_SECONDS);
            wp_send_json_success(add_query_arg('invite',$token,dl_url('signup')));
        } elseif ($op==='billing') {
            $slug = dl_input('plan');
            $cycle = dl_input('cycle');
            $target = dl_plans()[$slug] ?? null;
            if (!$target || !in_array($cycle,['monthly','yearly'],true)) dl_error('Invalid plan.');
            if (count(dl_members($space))>$target['seats'] || count(dl_dishes($space))>$target['dishes']) dl_error('Reduce team or menu size before switching plans.');
            $selection = ['plan'=>$slug,'cycle'=>$cycle,'status'=>$slug==='starter'?'free':'preview'];
            $checkout = apply_filters('dishlark_checkout_url','',$space,$selection,$sub);
            if ($checkout) wp_send_json_success(['checkout'=>esc_url_raw($checkout,['https'])]);
            update_user_meta($space,'dl_subscription',$selection);
            do_action('dishlark_plan_changed',$space,$selection,$sub);
        } elseif ($op==='rename') {
            if (!dl_input('restaurant')) dl_error('Enter a restaurant name.');
            update_user_meta($space,'dl_name',dl_input('restaurant'));
        } else {
            if (!$id || $space===$id || (int)get_user_meta($id,'dl_workspace',true)!==$space) dl_error('Team member unavailable.');
            if ($op==='remove') {
                delete_user_meta($id,'dl_workspace');
                delete_user_meta($id,'dl_role');
            } else update_user_meta($id,'dl_role',$new_role);
        }
    } elseif (!in_array($op,['load','create_workspace'],true)) dl_error('Unknown operation.');
    wp_send_json_success([
        'name'=>get_user_meta($space,'dl_name',true),'role'=>$role,
        'url'=>add_query_arg(['restaurant'=>$space,'key'=>get_user_meta($space,'dl_key',true)],dl_url('menu')),
        'team'=>$owner ? dl_members($space) : [],'subscription'=>$owner ? dl_subscription($space) : null,
        'dishes'=>dl_dishes($space),'orders'=>dl_orders($space),
        'dayStart'=>current_datetime()->setTime(0,0)->getTimestamp(),
    ]);
}
add_action('wp_ajax_dishlark','dl_api');
add_action('wp_ajax_nopriv_dishlark','dl_api');
