<?php
/**
 * Front-end markup. The form is rendered on the server (so it shows without layout shift and works with any theme);
 * assets/irs-late-engine.js and assets/latetally.js do the math in the visitor's browser. Nothing is sent anywhere.
 *
 * @package LateTally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders one calculator.
 *
 * @param string|int $year    Tax year to preselect ('' = the setting).
 * @param string     $wrapper Extra wrapper attributes (from the block editor), already escaped.
 * @return string HTML.
 */
function latetally_render( $year = '', $wrapper = '' ) {
	$s     = latetally_get_settings();
	$years = latetally_years();
	$year  = array_key_exists( (int) $year, $years ) ? (int) $year : (int) $s['year'];

	static $n = 0;
	++$n;
	$id = 'latetally-' . $n;

	wp_enqueue_script( 'latetally' );
	wp_enqueue_style( 'latetally' );

	$config = array(
		'showMonths' => (bool) $s['show_months'],
		'showRelief' => (bool) $s['show_relief'],
	);
	$money  = function ( $name, $label ) use ( $id ) {
		return sprintf(
			'<p class="latetally-field"><label for="%1$s-%2$s">%3$s</label> <input type="number" inputmode="decimal" min="0" step="any" id="%1$s-%2$s" name="%2$s"></p>',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_html( $label )
		);
	};
	$date   = function ( $name, $label ) use ( $id ) {
		return sprintf(
			'<p class="latetally-field"><label for="%1$s-%2$s">%3$s</label> <input type="date" id="%1$s-%2$s" name="%2$s"></p>',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_html( $label )
		);
	};

	ob_start();
	?>
	<div <?php echo $wrapper ? $wrapper : 'class="latetally"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?> data-latetally="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
		<form class="latetally-form" novalidate>
			<div class="latetally-fields">
				<p class="latetally-field">
					<label for="<?php echo esc_attr( $id ); ?>-year"><?php esc_html_e( 'Tax year', 'latetally-federal-tax-penalty-calculator' ); ?></label>
					<select id="<?php echo esc_attr( $id ); ?>-year" name="year">
						<?php foreach ( $years as $y => $on_time ) : ?>
							<?php /* translators: 1: tax year, 2: due date, e.g. Apr 15, 2026 */ ?>
							<option value="<?php echo esc_attr( (string) $y ); ?>" <?php selected( $y, $year ); ?>><?php echo esc_html( sprintf( __( '%1$s (due %2$s)', 'latetally-federal-tax-penalty-calculator' ), $y, ( new DateTime( $on_time ) )->format( 'M j, Y' ) ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<?php
				// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $money() and $date() escape every part.
				echo $date( 'asOf', __( 'Figure as of', 'latetally-federal-tax-penalty-calculator' ) );
				echo $money( 'taxShown', __( 'Total tax on the return ($)', 'latetally-federal-tax-penalty-calculator' ) );
				echo $money( 'paidOnTime', __( 'Paid by the due date ($)', 'latetally-federal-tax-penalty-calculator' ) );
				echo $date( 'filed', __( 'Date filed (blank if not yet)', 'latetally-federal-tax-penalty-calculator' ) );
				// phpcs:enable
				?>
			</div>
			<p class="latetally-check"><label><input type="checkbox" name="extension"> <?php esc_html_e( 'A Form 4868 extension was filed on time', 'latetally-federal-tax-penalty-calculator' ); ?></label></p>
			<p class="latetally-small"><?php esc_html_e( 'Total tax: Form 1040 line 24. Paid by the due date: withholding, estimated payments, the extension payment and refundable credits (about line 33).', 'latetally-federal-tax-penalty-calculator' ); ?></p>
			<details class="latetally-pays">
				<summary><?php esc_html_e( 'Payments after the due date', 'latetally-federal-tax-penalty-calculator' ); ?></summary>
				<table class="latetally-table">
					<thead><tr><th scope="col"><?php esc_html_e( 'Date paid', 'latetally-federal-tax-penalty-calculator' ); ?></th><th scope="col"><?php esc_html_e( 'Amount ($)', 'latetally-federal-tax-penalty-calculator' ); ?></th></tr></thead>
					<tbody>
						<?php for ( $i = 0; $i < 4; $i++ ) : ?>
							<?php /* translators: %d: payment number */ ?>
							<tr><td><input type="date" name="d<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Payment %d date', 'latetally-federal-tax-penalty-calculator' ), $i + 1 ) ); ?>"></td>
							<?php /* translators: %d: payment number */ ?>
							<td><input type="number" inputmode="decimal" min="0" step="any" name="a<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Payment %d amount', 'latetally-federal-tax-penalty-calculator' ), $i + 1 ) ); ?>"></td></tr>
						<?php endfor; ?>
					</tbody>
				</table>
			</details>
			<?php if ( $s['show_relief'] ) : ?>
				<p class="latetally-check"><label><input type="checkbox" name="clean"> <?php esc_html_e( 'Clean record: the 3 prior years were filed and paid on time with no penalties (estimated tax penalty aside)', 'latetally-federal-tax-penalty-calculator' ); ?></label></p>
			<?php endif; ?>
		</form>
		<div class="latetally-result" aria-live="polite">
			<dl class="latetally-stats"></dl>
			<p class="latetally-summary"><?php esc_html_e( 'Enter the total tax on the return to see the penalties and interest.', 'latetally-federal-tax-penalty-calculator' ); ?></p>
			<p class="latetally-advice"></p>
			<p class="latetally-relief" hidden></p>
			<?php if ( $s['show_months'] ) : ?>
				<details class="latetally-months-box" hidden>
					<summary><?php esc_html_e( 'Month by month', 'latetally-federal-tax-penalty-calculator' ); ?></summary>
					<div class="latetally-scroll"><table class="latetally-table latetally-months"></table></div>
				</details>
			<?php endif; ?>
			<p class="latetally-note latetally-small"></p>
			<?php if ( '' !== trim( $s['note'] ) ) : ?>
				<p class="latetally-small"><?php echo esc_html( $s['note'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $s['button_url'] ) : ?>
			<p class="latetally-button"><a class="wp-element-button" href="<?php echo esc_url( $s['button_url'] ); ?>"><?php echo esc_html( $s['button_text'] ); ?></a></p>
		<?php endif; ?>
		<noscript><p><?php esc_html_e( 'This calculator needs JavaScript.', 'latetally-federal-tax-penalty-calculator' ); ?></p></noscript>
	</div>
	<?php
	return (string) ob_get_clean();
}
