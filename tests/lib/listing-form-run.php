<?php
/*
 * Glance — a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

/**
 * Runs Glance's item-post.php against the real core field helpers on a scratch database and prints the page as JSON.
 * Usage: SHOPCLASS_CORE=/path/to/shopclass/ php tests/lib/listing-form-run.php '<json>'
 *   json: words {field: {label, help}}, rules {field: {mode, width}}, order [field names], logged (true for a signed-in poster)
 */

error_reporting(E_ALL & ~E_DEPRECATED);

$case = (array) json_decode((string) ($argv[1] ?? '{}'), true);
$core = rtrim((string) (getenv('SHOPCLASS_CORE') ?: dirname(__DIR__, 3) . '/shopclass'), '/') . '/';
$root = dirname(__DIR__, 2);

require_once $core . 'tests/lib/harness.php';
require_once $core . 'tests/lib/api-admin-kit.php';

ob_start();
$admin = api_admin_boot('glance_listing_form');
require_once $root . '/inc/helpers.php';
foreach (['hSettings', 'hAdminUi', 'hPlugins', 'hWidgets', 'hFields', 'hForms', 'hItems', 'hCategories'] as $helper) {
    require_once ABS_PATH . 'oc-includes/osclass/helpers/' . $helper . '.php';
}
foreach ([
    'osc_language_field'            => 'return "<input type=hidden name=lang value=es>";',
    'osc_home_url'                  => 'return "/es/";',
    'osc_is_edit_page'              => 'return false;',
    'osc_get_currencies'            => 'return array();',
    'osc_current_user_locale'       => "return 'en_US';",
    'osc_current_ui_locale'         => "return 'en_US';",
    'osc_max_characters_per_title'  => 'return 80;',
    'osc_prepare_price'             => 'return $args[0];',
    'osc_form_error'                => "return '';",
    'osc_place_field'               => 'echo "<input name=place>";',
    '_e'                            => 'echo $args[0];',
    'osc_enqueue_script'            => '',
    'osc_enqueue_style'             => '',
    'osc_keep_original_image'       => 'return false;',
    'osc_normal_dimensions'         => "return '640x480';",
    'osc_allowed_extension'         => "return 'jpg,png';",
    'osc_max_size_kb'               => 'return 1024;',
    'osc_max_images_for_user'       => 'return 5;',
    'osc_current_web_theme_path'    => '',
    'glance_enqueue'                => '',
    'osc_recaptcha_items_enabled'   => 'return false;',
    'osc_captcha_enabled'           => 'return false;',
    'osc_show_captcha'              => '',
    'osc_item_post_submit_label'    => "return 'Publish';",
] as $name => $body) {
    if (!function_exists($name)) {
        eval('function ' . $name . '(...$args) { ' . $body . ' }');
    }
}

seed_locale($admin);
scratchdb_forget_cache();
osc_reset_preferences();
osc_set_preference('language', 'en_US');
osc_set_preference('enableField#f_price@items', '1');
osc_set_preference('enableField#images@items', '1');
if (!empty($case['logged'])) {
    // A signed-in poster: core leaves out name and e-mail.
    View::getInstance()->_exportVariableToView('_loggedUser', ['pk_i_id' => 1, 'b_enabled' => 1, 'b_active' => 1, 's_name' => 'Ann', 's_email' => 'ann@example.test']);
}
ob_end_clean();
require_once ABS_PATH . 'oc-includes/osclass/helpers/hItems.php';
\mindstellar\listing\form\ListingForm::declare();
View::getInstance()->_exportVariableToView('item', []);
View::getInstance()->_exportVariableToView('resources', []);

$store = new \mindstellar\form\FormSettings();
foreach ((array) ($case['words'] ?? []) as $field => $words) {
    $store->saveRules('listing', $field, [], ['en_US' => $words]);
}
foreach ((array) ($case['rules'] ?? []) as $field => $rules) {
    $store->saveRules('listing', $field, $rules);
}
if (!empty($case['order'])) {
    $store->saveOrder('listing', $case['order']);
}

require_once $root . '/inc/post.php';

ob_start();
include $root . '/item-post.php';
$html = ob_get_clean();

echo json_encode(['html' => $html]);
