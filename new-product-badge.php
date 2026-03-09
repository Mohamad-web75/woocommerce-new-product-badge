<?php
add_action( 'woocommerce_before_shop_loop_item_title', 'display_new_product_badge', 3 );

function display_new_product_badge() {
    global $product;
    $new_product_days = 15;
    $product_created_time = strtotime( $product->get_date_created() );
    if ( ( time() - ( 60 * 60 * 24 * $new_product_days ) ) < $product_created_time ) {
        echo '<span class="itsnewlabel onsale">' . esc_html__( 'جدید', 'woocommerce' ) . '</span>';
    }
}