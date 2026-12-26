<?php
/**
 * Body map with joints as buttons.
 *
 * @package Limbary
 */

$limbary_joints = array(
	'shoulder' => array( __( 'Shoulder', 'limbary' ), 32, 25 ),
	'elbow'    => array( __( 'Elbow', 'limbary' ), 80, 40 ),
	'back'     => array( __( 'Back', 'limbary' ), 50, 36 ),
	'hip'      => array( __( 'Hip', 'limbary' ), 39, 51 ),
	'knee'     => array( __( 'Knee', 'limbary' ), 60, 71 ),
	'ankle'    => array( __( 'Ankle', 'limbary' ), 39, 91 ),
);
?>
<div class="body">
	<svg viewBox="0 0 200 400" aria-hidden="true"><g fill="none" stroke="var(--limb)" stroke-linecap="round" stroke-linejoin="round"><path d="M66 100h68" stroke-width="34"/><path d="M100 104v84" stroke-width="58"/><path d="M62 102 44 160l-8 52M138 102l20 58 6 52" stroke-width="22"/><path d="M82 200 80 286l-2 78M118 200l2 86 2 78" stroke-width="30"/><path d="M76 372H62M124 372h14" stroke-width="18"/></g><circle cx="100" cy="42" r="27" fill="var(--limb)"/></svg>
	<?php foreach ( $limbary_joints as $limbary_slug => $limbary_j ) : ?>
		<button type="button" data-joint="<?php echo esc_attr( $limbary_slug ); ?>" aria-pressed="<?php echo 'knee' === $limbary_slug ? 'true' : 'false'; ?>" style="left:<?php echo (int) $limbary_j[1]; ?>%;top:<?php echo (int) $limbary_j[2]; ?>%"><i aria-hidden="true"></i><span><?php echo esc_html( $limbary_j[0] ); ?></span></button>
	<?php endforeach; ?>
</div>
