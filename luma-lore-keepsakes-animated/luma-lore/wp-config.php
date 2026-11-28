<?php
define( 'DB_NAME', 'wp_luma_lore_keepsakes_animated' );
define( 'DB_USER', 'shashi' );
define( 'DB_PASSWORD', 'JiDymCyNGEsNBSeK' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY', 'ew50cDu4*l2|+Q|%xlmZp]Z1zE]T?z*?RcDL!Ls,S5*.+ol#440JQwFjLASZO))W' );
define( 'SECURE_AUTH_KEY', 't?vC~WVGec:Jw:)Zh&lcjB|6r68fI@ML7#y[N^ezyy1[JG1e,(uKI8T<(*<3!D%i' );
define( 'LOGGED_IN_KEY', 'E3y,6&J^HBNnx=)UP&m}l_op9nl>{2(PPgEfg+a{Q3K(/g~my#@~@}wp@=56{z00' );
define( 'NONCE_KEY', ')hEamb;Jy]0_UWL(f=qAmLwsh#kfwZau_G2<F+11K;-Yn8hyd%:I3#3W}BE/n7*4' );
define( 'AUTH_SALT', '*/3@yTvvAWF{_&xl7/:OlVc4(~IUsIJW_{I2ZC!QIVejh@m1-/J8awOB1-*>JdCw' );
define( 'SECURE_AUTH_SALT', 'R5FFf+9![}cBPET!:U{9VF,F*We)_RoCBO8AOC&Txc!)!zOGyNhd6,Y99QzZw^UF' );
define( 'LOGGED_IN_SALT', '}Cx]0&LaTct[RdqP>-Y_=!f:/1b4;vdDra}Rrb@jaFi-]>i&:fN)M|3#n;!x(ds>' );
define( 'NONCE_SALT', 'b|}.Dv.pZw6,#i;S3t_iD>YHdiL(ej~X@f*]SC;}A;>,9m)cPCGsvPHj@G[L8sJ-' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );      // wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
