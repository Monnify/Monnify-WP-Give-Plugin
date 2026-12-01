<?php defined( 'ABSPATH' ) or exit; ?>

<div class="notice notice-error">
	<p>
		<strong><?php esc_html_e( 'Activation Error:', 'give-monnify-gateway' ); ?></strong>
		<?php esc_html_e( 'You must have', 'give-monnify-gateway' ); ?> <a href="https://givewp.com" target="_blank" rel="noopener noreferrer">Give</a>
		<?php
		printf(
			/* translators: %s: add-on name. */
			esc_html__( 'plugin installed and activated for the %s add-on to activate', 'give-monnify-gateway' ),
			esc_html( GIVE_MONNIFY_NAME )
		);
		?>
	</p>
</div>
