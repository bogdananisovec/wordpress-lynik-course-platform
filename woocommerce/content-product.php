<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

// Получаем кастомные поля
$prodolzhitelnost = get_field('prodolzhitelnost');
$programa = get_field('programa');
$kontent_dlya_programmy = get_field('kontent_dlya_programmy');
$preimushhestva = get_field('preimushhestva');
$kontent_dlya_preimushhestva = get_field('kontent_dlya_preimushhestva');
$stoimost = get_field('stoimost');
$kontent_dlya_stoimosti = get_field('kontent_dlya_stoimosti');
?>

<li class="tarif__item" <?php wc_product_class( '', $product ); ?>>


        
        <!-- Вывод кастомных полей -->
        <div class="tarif_list-wrapper">

			<?php if ($prodolzhitelnost) : ?>
                <span><?php echo esc_html($prodolzhitelnost); ?></span>
            <?php endif; ?>

			<!-- Вывод краткого описания товара -->
			<h3 class="tarif__item-title">
				<?php echo wp_kses_post($product->get_short_description()); ?>
			</h3>

			<!-- Вывод полного описания товара -->
			<p class="tarif__item-desc">
				<?php echo wp_kses_post($product->get_description()); ?>
			</p>
			<div class="tarif__item-wrap">
				<ul class="tarif__item-wrap-list">
					<li class="tarif__item-wrap-item">
						<?php if ($programa) : ?>
							<h4><?php echo esc_html($programa); ?></h4>
						<?php endif; ?>
						<?php if ($kontent_dlya_programmy) : ?>
							<div class="program-content"><?php echo wp_kses_post($kontent_dlya_programmy); ?></div>
						<?php endif; ?>
					</li>
				</ul>
				<ul class="tarif__item-wrap-list">
					<li class="tarif__item-wrap-item">
						<?php if ($preimushhestva) : ?>
							<h4><?php echo esc_html($preimushhestva); ?></h4>
						<?php endif; ?>
						<?php if ($kontent_dlya_preimushhestva) : ?>
							<div class="benefits-content"><?php echo wp_kses_post($kontent_dlya_preimushhestva); ?></div>
						<?php endif; ?>
					</li>
				</ul>
				<ul class="tarif__item-wrap-list">
					<li class="tarif__item-wrap-item">
						<?php if ($stoimost) : ?>
							<h4><?php echo esc_html($stoimost); ?></h4>
						<?php endif; ?>
						<?php if ($kontent_dlya_stoimosti) : ?>
							<div class="price-content"><?php echo wp_kses_post($kontent_dlya_stoimosti); ?></div>
						<?php endif; ?>
					</li>
<!-- 					<?php
// Получаем ID товара
$product_id = $product->get_id();

// Проверяем, является ли товар переменным
// Если товар переменный, выводим выбор вариаций
if ($product->is_type('variable')) {
    $available_variations = $product->get_available_variations();
    if ($available_variations) {
        echo '<select class="product-variations-select" name="variation_id" data-product-id="' . esc_attr($product_id) . '">';
        foreach ($available_variations as $variation) {
            $variation_id = $variation['variation_id'];
            $price = $variation['display_price'];
            $price_html = wc_price($price);
            $price_plain = strip_tags($price_html);
            $attributes = $variation['attributes'];
            $attributes_string = '';
            foreach ($attributes as $attribute_name => $attribute_value) {
                $attributes_string .= esc_html($attribute_value) . ' ';
            }
            $attributes_string = rtrim($attributes_string);
            echo '<option value="' . esc_attr($variation_id) . '">' . $attributes_string . ' - ' . esc_html($price_plain) . '</option>';
        }
        echo '</select>';
    }
}

?>







<a href="#" class="tarif-button btn button buy-now-button" data-product-id="<?php echo esc_attr($product_id); ?>">
  Tarif auswählen
</a>
 -->


				</ul>
        </div>
        </div>
</li>

<div class="custom-modal-overlay custom-modal__pay" style="display:none;">
  <div class="custom-modal">
    <h3>Bitte füllen Sie die Daten für den Zugang aus</h3>
    
    <input type="text" id="modal-name" placeholder="Ihr Name" required>
    <input type="tel" id="modal-phone" placeholder="Telefon" required>
    <input type="email" id="modal-email" placeholder="E-Mail" required>
    <div class="custom-modal__btn-wrapper">
    <button id="modal-close" class="btn">Abbrechen</button>
    <button id="modal-continue" class="btn">Fortfahren</button>

  </div>
  </div>
</div>


<style>
.custom-modal-overlay {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.6);
  display: flex; align-items: center; justify-content: center;
  z-index: 9999;
}
.custom-modal {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  text-align: center;
  max-width: 600px;
  width: 90%;
}
.custom-modal input {
  width: 100%;
  margin-bottom: 10px;
  padding: 8px;
}
.custom-modal .btn {
  padding: 8px 20px;
  margin: 4px;
  cursor: pointer;
}
button#modal-close {
    background: none;
    color: #4d3720;
    padding: 0;
}

.custom-modal__btn-wrapper {
    flex-wrap: wrap;
    display: flex;
    justify-content: space-between;
}
</style>




<script>

</script>




