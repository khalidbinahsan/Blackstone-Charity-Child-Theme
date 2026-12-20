<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'hello-elementor','hello-elementor','hello-elementor-theme-style','hello-elementor-header-footer' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 99999 );

// END ENQUEUE PARENT ACTION
 


// Custom function from here

// Change Add to Cart Button Text for Specific Product
function change_add_to_cart_text( $button_text, $product ) {
    // Check if the product ID matches the one you want to modify
    if ( $product->get_id() == 47086 ) {
        $button_text = __( 'Order now', 'woocommerce' );
    }
    return $button_text;
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'change_add_to_cart_text', 10, 2 );
// Disable WooCommerce Product Image Zoom
function disable_woocommerce_product_zoom() {
    remove_theme_support( 'wc-product-gallery-zoom' );
}
add_action( 'wp', 'disable_woocommerce_product_zoom', 100 );


// Shortcode for "event" taxonomy term on the "registration" post type
function display_event_taxonomy_terms() {
    // Get all the event taxonomy terms
    $event_terms = get_terms( array(
        'taxonomy' => 'registration-event',
        'hide_empty' => false,
    ) );

    // Check if any terms are found
    if ( ! empty( $event_terms ) && ! is_wp_error( $event_terms ) ) {
        // Start building the output
        $output = '<ul class="registration-event">';
        
        // Loop through each term and display it
        foreach ( $event_terms as $term ) {
            $output .= '<li><a class="event-term" href="' . get_term_link( $term ) . '">' . $term->name . '</a></li>';
        }
        
        $output .= '</ul>';
    } else {
        // If no terms are found, display a message
        $output = 'No event found.';
    }

    // Return the output
    return $output;
}
add_shortcode( 'display_event_terms', 'display_event_taxonomy_terms' );


// Event Term change automatically
function update_event_taxonomy_terms() {
    $today = current_time('Ymd'); // Get today's date in 'YYYYMMDD' format.
    $args = array(
        'post_type' => 'event', // Custom post type
        'posts_per_page' => -1, // Process every event
        'meta_query' => array(
            array(
                'key' => 'event_start_date',
                'value' => $today,
                'compare' => '<',
                'type' => 'DATE'
            )
        ),
        'tax_query' => array(
            array(
                'taxonomy' => 'event_category',
                'field' => 'slug',
                'terms' => 'upcoming-events',
            )
        )
    );

    $events = new WP_Query($args);
    if ($events->have_posts()) {
        while ($events->have_posts()) {
            $events->the_post();
            $event_id = get_the_ID();
            // Remove from 'Upcoming Events'
            wp_remove_object_terms($event_id, 'upcoming-events', 'event_category');
            // Add to 'Past Events'
            wp_set_object_terms($event_id, 'past-events', 'event_category', true);
        }
    }
    wp_reset_postdata();
}

if (!wp_next_scheduled('update_event_taxonomy_terms_hook')) {
    wp_schedule_event(time(), 'daily', 'update_event_taxonomy_terms_hook');
}

add_action('update_event_taxonomy_terms_hook', 'update_event_taxonomy_terms');



// Add custom field data to cart item for specific product ID

add_filter('woocommerce_add_cart_item_data', 'add_custom_fields_to_cart_item', 10, 2);
function add_custom_fields_to_cart_item($cart_item_data, $product_id) {
    // Only apply for product ID 44102
    if ($product_id == 44102 || $product_id == 48589) {
        if (isset($_POST['donate_to'])) {
            $cart_item_data['donate_to'] = sanitize_text_field($_POST['donate_to']);
        }

        if (isset($_POST['donate_country'])) {
            $cart_item_data['donate_country'] = sanitize_text_field($_POST['donate_country']);
        }

        // Generate a unique key to prevent merging of cart items with different custom fields
        $cart_item_data['unique_key'] = md5(microtime().rand());
    }

    return $cart_item_data;
}

// Display custom field data in the cart and checkout pages
add_filter('woocommerce_get_item_data', 'display_custom_fields_cart_checkout', 10, 2);
function display_custom_fields_cart_checkout($item_data, $cart_item) {
    // Only display for product ID 44102
    if ($cart_item['product_id'] == 44102 || $cart_item['product_id'] == 48589) {
        if (isset($cart_item['donate_to'])) {
            $item_data[] = array(
                'name' => 'Donate To',
                'value' => wc_clean($cart_item['donate_to'])
            );
        }

        if (isset($cart_item['donate_country'])) {
            $item_data[] = array(
                'name' => 'Country',
                'value' => wc_clean($cart_item['donate_country'])
            );
        }
    }

    return $item_data;
}

// Add custom field data to the order on checkout
add_action('woocommerce_add_order_item_meta', 'save_custom_fields_order_meta', 10, 2);
function save_custom_fields_order_meta($item_id, $values) {
    // Only save for product ID 44102
    if ($values['product_id'] == 44102 || $values['product_id'] == 48589) {
        if (isset($values['donate_to'])) {
            wc_add_order_item_meta($item_id, 'Donate To', $values['donate_to']);
        }

        if (isset($values['donate_country'])) {
            wc_add_order_item_meta($item_id, 'Country', $values['donate_country']);
        }
    }
}
// custom redirect
add_action('template_redirect', function() {
    if (is_page('events')) {
        wp_redirect(home_url('/upcoming-events/'), 301);
        exit;
    }
});

add_filter('woocommerce_available_payment_gateways', function ($gateways) {
    if (is_admin()) {
        return $gateways;
    }

    $only_product_in_cart = true;
    
    foreach (WC()->cart->get_cart() as $cart_item) {
        if ($cart_item['product_id'] != 47086) {
            $only_product_in_cart = false;
            break;
        }
    }

    if ($only_product_in_cart) {
        // Allow only COD for this product
        foreach ($gateways as $gateway_id => $gateway) {
            if ($gateway_id !== 'cod') {
                unset($gateways[$gateway_id]);
            }
        }
    } else {
        // Remove COD for all other products
        unset($gateways['cod']);
    }

    return $gateways;
});

function sort_all_custom_post_types_admin_by_date( $query ) {
    global $pagenow;

    if ( is_admin() && $pagenow === 'edit.php' && ! isset( $_GET['orderby'] ) ) {
        // Only apply if a specific post type is set (to avoid affecting other admin pages)
        if ( isset( $_GET['post_type'] ) ) {
            $query->set( 'orderby', 'date' );
            $query->set( 'order', 'DESC' );
        } else {
            // Also apply for the default 'post' type
            $query->set( 'orderby', 'date' );
            $query->set( 'order', 'DESC' );
        }
    }
}
add_action( 'pre_get_posts', 'sort_all_custom_post_types_admin_by_date' );
add_action( 'elementor/query/sort_events_by_date', function( $query ) {
    $query->set( 'meta_key', 'event_start_date' );
    $query->set( 'orderby', 'meta_value' );
    $query->set( 'order', 'ASC' );
});

function format_event_start_date() {
    $raw_date = get_field('event_start_date');
    if ($raw_date) {
        $date_obj = DateTime::createFromFormat('Ymd', $raw_date);
        return $date_obj->format('F j, Y'); // June 16, 2025
    }
    return '';
}
add_shortcode('event_start_date_formatted', 'format_event_start_date');

add_filter('gform_field_validation', 'validate_uk_phone_number_11_digits', 10, 4);
function validate_uk_phone_number_11_digits($result, $value, $form, $field) {
    // Apply only to phone fields
    if ($field->type === 'phone') {
        // Strip all non-digits
        $digits = preg_replace('/\D/', '', $value);

        // Check if it’s exactly 11 digits
        if (strlen($digits) !== 11) {
            $result['is_valid'] = false;
            $result['message'] = 'Phone number must be exactly 11 digits.';
        }
    }

    return $result;
}


// Auto-select donation amount button based on location
add_action( 'givewp_donation_form_enqueue_scripts', function () {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectField = document.querySelector("select[name='handpump_donate_to']");
            const amountButtons = document.querySelectorAll(".givewp-fields-amount__level");

            if (selectField && amountButtons.length >= 2) {
                function updateAmount() {
                    if (selectField.value === "Bangladesh (Sylhet)") {
                        // Click the second button (£220.00)
                        amountButtons[1].click();
                    } else {
                        // Click the first button (£190.00)
                        amountButtons[0].click();
                    }
                }

                // Run on load
                updateAmount();

                // Run on change
                selectField.addEventListener("change", updateAmount);
            }
        });
    </script>
<?php
});

add_action( 'givewp_donation_form_enqueue_scripts', function () {
	?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
			
			// 1. Polling timer (Safeguard against React loading 50ms too slow)
			const checkExist = setInterval(function () {
				const selectField = document.querySelector("select[name='select_a_project']");
				const amountButtons = document.querySelectorAll(".givewp-fields-amount__level, button[class*='amount']");

				if (selectField && amountButtons.length > 0) {
					clearInterval(checkExist); // Form found! Stop checking.

					function matchDropdownToButton() {
						const targetAmount = parseFloat(selectField.value);

						amountButtons.forEach(btn => {
							// Strips "£1,000.00" down to a pure number: 1000
							const btnAmount = parseFloat(btn.textContent.replace(/[^0-9.]/g, ''));

							if (btnAmount === targetAmount) {
								btn.click();
							}
						});
					}

					// Run on initial page load
					matchDropdownToButton();

					// Run whenever donor changes dropdown
					selectField.addEventListener("change", matchDropdownToButton);

					// BONUS: Reverse Sync (If donor manually clicks the £1,000 button, update dropdown)
					amountButtons.forEach(btn => {
						btn.addEventListener("click", function () {
							const clickedAmount = parseFloat(this.textContent.replace(/[^0-9.]/g, ''));
							if (!isNaN(clickedAmount)) {
								selectField.value = clickedAmount;
							}
						});
					});
				}
			}, 150);

			// Kill-switch: Stop checking after 6 seconds so it doesn't run forever on non-form pages
			setTimeout(() => clearInterval(checkExist), 6000);

		});
	</script>
	<?php
});

/**
 * Synchronize shared inventory for Cow Shares
 * Hooks into WooCommerce order stock reduction
 */
add_action( 'woocommerce_reduce_order_stock', 'webecraft_sync_cow_share_inventory' );

function webecraft_sync_cow_share_inventory( $order ) {
    // Target Parent Product
    $parent_product_id = 54557;

    // --- UPDATE THESE WITH YOUR ACTUAL VARIATION IDs ---
    // Look inside the "Variations" tab of product 54557 to find these IDs
    $share_variation_id = 54558; // Variation ID for "1/7 Cow Share"
    $full_cow_variation_id = 54559; // Variation ID for "Full Cow"

    $share_variation = wc_get_product( $share_variation_id );
    if ( ! $share_variation ) return;

    $shares_to_deduct = 0;
    $order_has_our_product = false;

    // 1. Loop through order items to inspect purchases
    foreach ( $order->get_items() as $item ) {
        if ( $item->get_product_id() == $parent_product_id ) {
            $order_has_our_product = true;
            $variation_id = $item->get_variation_id();
            $qty = $item->get_quantity();

            // If a "Full Cow" is purchased, WooCommerce natively reduced the Full Cow stock.
            // We must manually deduct the equivalent shares (7 per Full Cow) from the Share pool.
            if ( $variation_id == $full_cow_variation_id ) {
                $shares_to_deduct += ( $qty * 7 );
            }
            // If a "1/7 Share" is purchased, WooCommerce already reduced its stock natively.
            // No manual deduction is needed for the Share pool here.
        }
    }

    // 2. Apply sync logic if the product was in the order
    if ( $order_has_our_product ) {
        
        // Deduct manual shares if Full Cows were bought
        if ( $shares_to_deduct > 0 ) {
            $current_share_stock = $share_variation->get_stock_quantity();
            $new_share_stock = max( 0, $current_share_stock - $shares_to_deduct );
            wc_update_product_stock( $share_variation_id, $new_share_stock, 'set' );
        }

        // 3. Recalculate Full Cow stock based on the new absolute Source of Truth
        // Reload the share variation to get the absolute latest stock (accounting for WC's native deductions)
        $latest_share_stock = wc_get_product( $share_variation_id )->get_stock_quantity();
        
        // The floor() function ensures that 13 shares = 1 Full Cow, 6 shares = 0 Full Cows.
        $calculated_full_cow_stock = floor( $latest_share_stock / 7 );

        // Hard set the Full Cow stock to match the math
        wc_update_product_stock( $full_cow_variation_id, $calculated_full_cow_stock, 'set' );
    }
}
require_once get_stylesheet_directory() . '/inc/appeal-landing/appeal-landing.php';
