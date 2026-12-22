<?php
/**
 * Settings > LateTally.
 *
 * @package LateTally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the option. The option is created on first visit to the page, so the first save goes through
 * update_option() and the sanitize callback runs once.
 */
function latetally_admin_init() {
	register_setting(
		'latetally',
		'latetally_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'latetally_sanitize',
			'default'           => latetally_defaults(),
		)
	);
}
add_action( 'admin_init', 'latetally_admin_init' );

/**
 * Adds the settings page.
 */
function latetally_admin_menu() {
	add_options_page(
		__( 'LateTally Federal Tax Penalty Calculator', 'latetally-federal-tax-penalty-calculator' ),
		__( 'LateTally', 'latetally-federal-tax-penalty-calculator' ),
		'manage_options',
		'latetally-federal-tax-penalty-calculator',
		'latetally_settings_page'
	);
}
add_action( 'admin_menu', 'latetally_admin_menu' );

/**
 * Prints the settings page.
 */
function latetally_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( false === get_option( 'latetally_settings', false ) ) {
		add_option( 'latetally_settings', latetally_defaults() );
	}
	$s = latetally_get_settings();
	$o = 'latetally_settings';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'LateTally Federal Tax Penalty Calculator', 'latetally-federal-tax-penalty-calculator' ); ?></h1>
		<p>
			<?php esc_html_e( 'Add the calculator to any page with the LateTally Penalty and Interest Calculator block, or with this shortcode:', 'latetally-federal-tax-penalty-calculator' ); ?>
			<code>[latetally]</code>
		</p>
		<p>
			<?php esc_html_e( 'To open it on a different tax year on one page, use for example', 'latetally-federal-tax-penalty-calculator' ); ?>
			<code>[latetally year="2024"]</code>.
		</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'latetally' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="latetally-year"><?php esc_html_e( 'Tax year shown first', 'latetally-federal-tax-penalty-calculator' ); ?></label></th>
					<td><select id="latetally-year" name="<?php echo esc_attr( $o ); ?>[year]">
						<?php foreach ( array_keys( latetally_years() ) as $y ) : ?>
							<option value="<?php echo esc_attr( (string) $y ); ?>" <?php selected( $y, (int) $s['year'] ); ?>><?php echo esc_html( (string) $y ); ?></option>
						<?php endforeach; ?>
					</select>
						<p class="description"><?php esc_html_e( 'Visitors can still pick any year the calculator covers.', 'latetally-federal-tax-penalty-calculator' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Month-by-month table', 'latetally-federal-tax-penalty-calculator' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $o ); ?>[show_months]" value="1" <?php checked( $s['show_months'] ); ?>> <?php esc_html_e( 'Show the penalty for each month (folded away until opened)', 'latetally-federal-tax-penalty-calculator' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Penalty relief', 'latetally-federal-tax-penalty-calculator' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $o ); ?>[show_relief]" value="1" <?php checked( $s['show_relief'] ); ?>> <?php esc_html_e( 'Show the "clean record" box, which estimates the total if First Time Abate (or, for 2025 returns and later, the IRS automatic exemption) removes the penalties', 'latetally-federal-tax-penalty-calculator' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="latetally-note"><?php esc_html_e( 'Note under the result', 'latetally-federal-tax-penalty-calculator' ); ?></label></th>
					<td><textarea id="latetally-note" class="large-text" rows="2" name="<?php echo esc_attr( $o ); ?>[note]"><?php echo esc_textarea( $s['note'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Optional. For example, your disclaimer, or that you can request penalty relief for clients.', 'latetally-federal-tax-penalty-calculator' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="latetally-button-url"><?php esc_html_e( 'Button link (optional)', 'latetally-federal-tax-penalty-calculator' ); ?></label></th>
					<td><input id="latetally-button-url" class="regular-text" type="url" name="<?php echo esc_attr( $o ); ?>[button_url]" value="<?php echo esc_attr( $s['button_url'] ); ?>" placeholder="https://">
						<p><label for="latetally-button-text"><?php esc_html_e( 'Button text', 'latetally-federal-tax-penalty-calculator' ); ?></label>
						<input id="latetally-button-text" class="regular-text" type="text" name="<?php echo esc_attr( $o ); ?>[button_text]" value="<?php echo esc_attr( $s['button_text'] ); ?>"></p>
						<p class="description"><?php esc_html_e( 'A button under the result, for example to your contact or booking page. Leave the link blank for no button.', 'latetally-federal-tax-penalty-calculator' ); ?></p></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
