<?php defined( 'ABSPATH' ) or exit; ?>

<strong>
	<?php esc_html_e( 'Activation Error:', 'give-monnify-gateway' ); ?>
</strong>
<?php esc_html_e( 'You must have', 'give-monnify-gateway' ); ?> <a href="https://givewp.com" target="_blank" rel="noopener noreferrer">Give</a>
<?php esc_html_e( 'version', 'give-monnify-gateway' ); ?> <?php echo esc_html( GIVE_MONNIFY_MIN_GIVE_VERSION ); ?>+
<?php
printf(
	/* translators: %1$s: add-on name. */
	esc_html__( 'for the %1$s add-on to activate', 'give-monnify-gateway' ),
	esc_html( GIVE_MONNIFY_NAME )
);
?>.
