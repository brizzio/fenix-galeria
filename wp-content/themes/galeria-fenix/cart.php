<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
include('../plugins/woocommerce/');
global $woocommerce;
$items = $woocommerce->cart->get_cart();
$html = "<ul class='cd-cart-items'>";
foreach ($items as $item => $values) {
    $_product =  wc_get_product($values['data']->get_id());

    $price = "R$ " . number_format(get_post_meta($values['product_id'], '_price', true), 2, ',', '.');;

    $html .= "<li>
                 <div>
                     <img width='200' src='" . wp_get_attachment_image_src(get_post_thumbnail_id($values['product_id']), 'single-post-thumbnail')[0] . "'/>
                 </div>
                 <div>
                     <span class='cd-qty'>1x</span> <b>" . $_product->get_title() . "</b>
                     <div class='cd-price'>" . $price . "</div>
                     <a href='#0' class='cd-item-remove cd-img-replace'>Remove</a>
                 </div>
             </li>";
}
$html .=  "</ul>";

echo $html;
