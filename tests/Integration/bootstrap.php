<?php

declare(strict_types=1);

// Integration tests run inside a real WordPress with WooCommerce (see CONTRIBUTING: `npm run test:integration`),
// against the site's own database. Each test makes its own orders and products.

$wpLoad = getenv('WP_LOAD_PATH') ?: '/var/www/html/wp-load.php';
if (!is_file($wpLoad)) {
    fwrite(STDERR, "WordPress not found at $wpLoad. Run the integration tests with `npm run test:integration`.\n");
    exit(1);
}

require dirname(__DIR__, 2) . '/vendor/autoload.php';
require $wpLoad;

// Both must be active in the tests site: with only WooCommerce, every gateway test fails on a
// missing gateway instead of saying why. wp-env's afterStart activates them (.wp-env.json).
$active = (array) get_option('active_plugins', []);
foreach (['woocommerce/woocommerce.php' => 'WooCommerce', 'ketapay-woocommerce/ketapay-woocommerce.php' => 'The KetaPay plugin'] as $file => $name) {
    if (!in_array($file, $active, true)) {
        fwrite(STDERR, "$name is not active in the tests site. Run `npx wp-env run tests-cli wp plugin activate woocommerce ketapay-woocommerce`.\n");
        exit(1);
    }
}
