<?php

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

if (false === defined('ABSPATH')) {
    exit();
}

/**
 * Bitcart payment method integration for WooCommerce Blocks Checkout.
 */
final class WC_Gateway_Bitcart_Blocks_Support extends AbstractPaymentMethodType
{
    /**
     * Payment method name/id/slug. Must match WC_Gateway_Bitcart::$id.
     *
     * @var string
     */
    protected $name = 'bitcart';

    /**
     * Initializes the payment method settings.
     */
    public function initialize()
    {
        $this->settings = get_option('woocommerce_bitcart_settings', array());
    }

    /**
     * Returns whether this payment method is active for checkout.
     *
     * @return bool
     */
    public function is_active()
    {
        $enabled = $this->get_setting('enabled', 'no');
        if ($enabled !== 'yes') {
            return false;
        }

        // Mirror WC_Gateway_Bitcart::is_valid_for_use()
        $api_url = $this->get_setting('api_url', null);
        $store_id = $this->get_setting('store_id', null);
        $admin_url = $this->get_setting('admin_url', null);

        if (is_null($api_url) || is_null($store_id) || is_null($admin_url)) {
            return false;
        }

        return true;
    }

    /**
     * Returns the handles of scripts to be registered for this payment method.
     *
     * @return array
     */
    public function get_payment_method_script_handles()
    {
        $script_url = plugins_url('assets/js/bitcart-blocks.js', dirname(__FILE__));
        $version = BITCART_VERSION;

        wp_register_script(
            'wc-bitcart-blocks-integration',
            $script_url,
            array(
                'wc-blocks-registry',
                'wc-settings',
                'wp-element',
                'wp-html-entities',
                'wp-i18n',
            ),
            $version,
            true
        );

        return array('wc-bitcart-blocks-integration');
    }

    /**
     * Returns key/value data made available to the payment method script.
     *
     * @return array
     */
    public function get_payment_method_data()
    {
        $plugin_url = plugin_dir_url(dirname(__FILE__));

        return array(
            'title' => $this->get_setting('title', __('Bitcoin', 'bitcart')),
            'description' => $this->get_setting(
                'description',
                __('You will be redirected to Bitcart to complete your purchase.', 'bitcart')
            ),
            'icon' => $plugin_url . 'assets/img/icon.png',
            'placeOrderButtonLabel' => __('Proceed to Bitcart', 'bitcart'),
            'supports' => array('products'),
        );
    }
}
