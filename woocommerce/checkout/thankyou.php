<?php
/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>


<div class="thankyou__wrapper">


<h3>Ihre Bestellung wurde angenommen. Vielen Dank für Ihren Kauf!</h3>
<p>Eine E-Mail mit Zugangsdaten für Ihr persönliches Konto zum Kurs wird an Ihre E-Mail-Adresse <strong><?php echo $order->get_billing_email(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong> gesendet.</p>

	<?php
	if ( $order ) :

		do_action( 'woocommerce_before_thankyou', $order->get_id() );
		?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>

		



	<?php else : ?>

		<div class="order-information">
	<?php
	// Отображение списка товаров
	$order_items = $order->get_items();
	if ( ! empty( $order_items ) ) {
		echo '<h2>' . esc_html__( 'Bestellinformationen', 'woocommerce' ) . '</h2>';
		echo '<ul class="woocommerce-order-overview__products">';
		foreach ( $order_items as $item_id => $item ) {
			$product = $item->get_product();
			echo '<li class="woocommerce-order-overview__product">';
			echo '<strong>' . esc_html( $item->get_name() ) . '</strong>';

			echo '</li>';
		}
		echo '</ul>';
	}
	?>

	<?php endif; ?>
</div>




	<?php else : ?>



	<?php endif; ?>

</div>


</div>

</div>