<?php
/**
 * Home page.
 *
 * @package Papertuck
 */

get_header();
$papertuck_lists   = papertuck_items( 'cpk_resource', 4 );
$papertuck_folders = array(
	array( 'canary', __( 'Policy', 'papertuck' ), __( 'Schedule, wording, past years', 'papertuck' ) ),
	array( 'pink', __( 'Health cards', 'papertuck' ), __( 'Both sides, each person', 'papertuck' ) ),
	array( 'green', __( 'Bills and receipts', 'papertuck' ), __( 'Final bill, breakup, pharmacy', 'papertuck' ) ),
	array( 'blue', __( 'Reports', 'papertuck' ), __( 'Tests, scans, discharge summary', 'papertuck' ) ),
	array( 'canary', __( 'Claim letters', 'papertuck' ), __( 'Approvals, queries, rejections', 'papertuck' ) ),
	array( 'pink', __( 'ID proof', 'papertuck' ), __( 'Only what insurers ask for', 'papertuck' ) ),
);
?>
<section class="hero"><div class="wrap hero__in">
	<div class="hero__text">
		<h1><?php papertuck_e( 'hero_title' ); ?></h1>
		<p><?php papertuck_e( 'hero_text' ); ?></p>
		<p class="hero__do"><a class="btn" href="<?php echo esc_url( papertuck_url( 'account', array( 'tab' => 'documents' ) ) ); ?>"><?php papertuck_e( 'hero_cta' ); ?></a> <a href="<?php echo esc_url( papertuck_url( 'book' ) ); ?>"><?php papertuck_e( 'hero_cta2' ); ?></a></p>
	</div>
	<?php if ( $papertuck_lists ) : ?>
	<div class="folder" data-folder>
		<span class="fly fly--1 copy-pink" aria-hidden="true"></span><span class="fly fly--2 copy-green" aria-hidden="true"></span><span class="fly fly--3 copy-blue" aria-hidden="true"></span>
		<div class="folder__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Your situation', 'papertuck' ); ?>">
			<?php foreach ( $papertuck_lists as $papertuck_i => $papertuck_item ) : ?>
				<button type="button" role="tab" id="t<?php echo (int) $papertuck_i; ?>" aria-controls="s<?php echo (int) $papertuck_i; ?>" aria-selected="<?php echo $papertuck_i ? 'false' : 'true'; ?>"<?php echo $papertuck_i ? ' tabindex="-1"' : ''; ?> class="copy-<?php echo esc_attr( strtolower( cpk_meta( $papertuck_item->ID, 'copy', 'canary' ) ) ); ?>"><?php echo esc_html( array( __( 'Cashless', 'papertuck' ), __( 'Pay back', 'papertuck' ), __( 'Query', 'papertuck' ), __( 'Renewal', 'papertuck' ) )[ $papertuck_i ] ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $papertuck_lists as $papertuck_i => $papertuck_item ) : ?>
			<div class="folder__sheet copy-<?php echo esc_attr( strtolower( cpk_meta( $papertuck_item->ID, 'copy', 'canary' ) ) ); ?>" role="tabpanel" id="s<?php echo (int) $papertuck_i; ?>" aria-labelledby="t<?php echo (int) $papertuck_i; ?>"<?php echo $papertuck_i ? ' hidden' : ''; ?>><?php papertuck_checklist( $papertuck_item->ID, 'h2' ); ?><p class="folder__do"><a href="<?php echo esc_url( get_permalink( $papertuck_item ) ); ?>"><?php esc_html_e( 'Time limits and tips for this one', 'papertuck' ); ?></a></p></div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div></section>

<section class="wrap block pockets">
	<figure class="pockets__pic"><?php papertuck_photo( 'folders_photo', 'father', __( 'An older man in glasses reads through papers at home', 'papertuck' ), '(max-width: 900px) 100vw, 45vw' ); ?></figure>
	<div><h2><?php papertuck_e( 'folders_title' ); ?></h2><p><?php papertuck_e( 'folders_text' ); ?></p>
		<ul>
			<?php foreach ( $papertuck_folders as $papertuck_f ) : ?>
				<li><a class="pocket copy-<?php echo esc_attr( $papertuck_f[0] ); ?>" href="<?php echo esc_url( papertuck_url( 'account', array( 'tab' => 'documents' ) ) ); ?>"><span class="pocket__art" aria-hidden="true"><i></i><i></i></span><strong><?php echo esc_html( $papertuck_f[1] ); ?></strong><span><?php echo esc_html( $papertuck_f[2] ); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="clock" data-clock><div class="wrap clock__in">
	<div><h2><?php papertuck_e( 'clock_title' ); ?></h2><p><?php papertuck_e( 'clock_text' ); ?></p><p class="clock__src"><?php papertuck_e( 'clock_src' ); ?></p></div>
	<ul>
		<?php foreach ( array( 1 => 30, 2 => 90 ) as $papertuck_n => $papertuck_deg ) : ?>
			<li><svg viewBox="0 0 120 120" aria-hidden="true"><circle class="dial" cx="60" cy="60" r="52"/><circle class="slice" cx="60" cy="60" r="26" pathLength="360" stroke-dasharray="<?php echo (int) $papertuck_deg; ?> 360"/><path class="tick" d="M60 12v7M60 101v7M12 60h7M101 60h7"/><path class="hand" style="--to:<?php echo (int) $papertuck_deg; ?>deg" d="M60 60V24"/><circle class="hub" cx="60" cy="60" r="4.500"/></svg><p><strong><?php papertuck_e( "clock_$papertuck_n" ); ?></strong> <?php papertuck_e( "clock_{$papertuck_n}t" ); ?></p></li>
		<?php endforeach; ?>
	</ul>
</div></section>

<?php if ( papertuck_portal() ) : ?>
<section class="wrap block">
	<div class="lead"><h2><?php esc_html_e( 'A checklist for each kind of trouble', 'papertuck' ); ?></h2><p><a href="<?php echo esc_url( papertuck_url( 'cpk_resource' ) ); ?>"><?php esc_html_e( 'See all checklists', 'papertuck' ); ?></a></p></div>
	<div class="cards cards--resource">
		<?php
		foreach ( papertuck_items( 'cpk_resource', 6 ) as $papertuck_item ) {
			cpk_card( $papertuck_item->ID );
		}
		?>
	</div>
</section>
<?php endif; ?>

<section class="share" data-share><div class="wrap share__in">
	<div class="share__art" aria-hidden="true"><div class="drawer"><span class="copy-canary"><?php esc_html_e( 'Policy', 'papertuck' ); ?></span><span class="copy-pink is-out"><?php esc_html_e( 'Final bill', 'papertuck' ); ?></span><span class="copy-green"><?php esc_html_e( 'Report', 'papertuck' ); ?></span><span class="copy-blue"><?php esc_html_e( 'Letter', 'papertuck' ); ?></span><b></b></div></div>
	<div><h2><?php papertuck_e( 'share_title' ); ?></h2><p><?php papertuck_e( 'share_text' ); ?></p><a class="btn" href="<?php echo esc_url( papertuck_url( 'privacy' ) ); ?>"><?php esc_html_e( 'How privacy works here', 'papertuck' ); ?></a></div>
</div></section>

<?php if ( papertuck_portal() ) : ?>
<section class="wrap block">
	<div class="lead"><h2><?php papertuck_e( 'people_title' ); ?></h2><p><a href="<?php echo esc_url( papertuck_url( 'cpk_provider' ) ); ?>"><?php esc_html_e( 'See all claims helpers', 'papertuck' ); ?></a></p></div>
	<div class="cards cards--provider">
		<?php
		foreach ( papertuck_items( 'cpk_provider', 4 ) as $papertuck_item ) {
			cpk_card( $papertuck_item->ID );
		}
		?>
	</div>
</section>
<section class="wrap block asks"><h2><?php esc_html_e( 'Things people ask', 'papertuck' ); ?></h2><div><?php papertuck_questions( 5 ); ?></div></section>
<?php endif; ?>

<section class="wrap end"><figure><?php papertuck_photo( 'end_photo', 'review', __( 'A couple goes through a bill together on the sofa', 'papertuck' ), '(max-width: 900px) 100vw, 60vw' ); ?></figure><div class="end__note"><h2><?php papertuck_e( 'end_title' ); ?></h2><p><?php papertuck_e( 'end_text' ); ?></p><a class="btn" href="<?php echo esc_url( papertuck_url( 'account' ) ); ?>"><?php esc_html_e( 'Create an account', 'papertuck' ); ?></a></div></section>
<?php
get_footer();
