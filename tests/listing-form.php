<?php
/*
 * Glance — a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

/**
 * Glance's real item-post.php on real Shopclass core: one call prints core's groups with their legends; labels, Required
 * marks, order, widths and help come from core's saved field settings, and a field or group with nothing to ask prints nothing.
 * Needs a scratch database (core's test helpers).
 * Usage:  SHOPCLASS_CORE=/path/to/shopclass/ php tests/listing-form.php
 */

$root = dirname(__DIR__);
$fail = [];
$pin  = static function (string $what, $want, $got) use (&$fail): void {
    if ($want !== $got) {
        $fail[] = $what . "\n    want " . json_encode($want) . "\n    got  " . json_encode($got);
    }
};
$run = static function (array $case = []) use ($root): string {
    $cmd = [PHP_BINARY, $root . '/tests/lib/listing-form-run.php', json_encode($case)];
    $out = (string) shell_exec(implode(' ', array_map('escapeshellarg', $cmd)) . ' 2>&1');
    $r   = json_decode(substr($out, (int) strpos($out, '{"html"')), true);
    if (!is_array($r)) {
        fwrite(STDERR, "FAIL\n  the page run crashed:\n" . $out . "\n");
        exit(1);
    }

    return $r['html'];
};
/** Group legends and field wrappers, in page order. */
$seq = static function (string $html): array {
    preg_match_all('#<legend class="oe-item-form__legend">(.*?)</legend>|class="oe-item-field oe-item-field--([a-z_]+)#', $html, $m, PREG_SET_ORDER);

    return array_map(static fn (array $x): string => ($x[2] ?? '') !== '' ? $x[2] : 'h:' . $x[1], $m);
};
$labels = static function (string $html): array {
    preg_match_all('#<label class="oe-item-field__label"[^>]*>([^<]*)#', $html, $m);

    return $m[1];
};
/** The wrapper of one field, from its opening class to the next field's. */
$wrap = static function (string $html, string $name): string {
    $part = explode('oe-item-field--' . $name . ' ', $html)[1] ?? '';

    return explode('class="oe-item-field ', $part)[0];
};

$html = $run();
$pin('the listing form keeps the language once', 1, substr_count($html, 'name=lang value=es'));
$pin('one call prints core groups, legends and fields in core order', [
    'h:General information', 'title', 'description', 'price', 'photos',
    'h:Listing location', 'location', 'city_area', 'address',
    'h:Your contact information', 'contact_name', 'contact_email', 'contact_phone',
], $seq($html));
$pin('the theme prints no heading of its own in the form', 0, preg_match_all('#<h[2-6]#', explode('id="item-post"', $html)[1] ?? ''));
$pin('labels come from core', ['Title', 'Description', 'Price'], array_slice($labels($html), 0, 3));
preg_match_all('#<label(?![^>]*(?:oe-item-field|osc-uploader))[^>]*>(.*?)</label>#s', $html, $own);
$pin('the theme prints a label only for Category', ['Category'], array_map('strip_tags', $own[1]));
$pin('wrappers carry the theme class', true, str_contains($html, 'oe-item-field--title oe-item-field--full post-field"'));
$pin('Title is Required, Price is not', [true, false], [str_contains($wrap($html, 'title'), 'oe-item-field__req post-req'), str_contains($wrap($html, 'price'), 'oe-item-field__req')]);
$pin('Price is half width, Title full', [true, true], [str_contains($html, 'oe-item-field--price oe-item-field--half'), str_contains($html, 'oe-item-field--title oe-item-field--full')]);

$html = $run(['rules' => ['contact_phone' => ['mode' => 'off'], 'price' => ['mode' => 'required', 'width' => 'full']]]);
$pin('a field set Off prints no label and no input', [false, false], [str_contains($html, 'oe-item-field--contact_phone'), str_contains($html, 'name="contactPhone"')]);
$pin('Required follows the mode', true, str_contains($wrap($html, 'price'), 'oe-item-field__req post-req'));
$pin('width follows the setting', true, str_contains($html, 'oe-item-field--price oe-item-field--full'));

$html = $run(['logged' => true, 'rules' => ['contact_phone' => ['mode' => 'off']]]);
$pin('no contact field printed: no contact group', [false, false], [in_array('h:Your contact information', $seq($html), true), str_contains($html, 'oe-item-form__group--contact')]);
$html = $run(['logged' => true]);
$pin('a signed-in poster still sees Phone, so the group shows', ['h:Your contact information', 'contact_phone'], array_slice($seq($html), -2));

$html = $run(['order' => ['description', 'title', 'photos', 'price', 'address', 'location', 'city_area', 'contact_phone', 'contact_name', 'contact_email'], 'rules' => ['city_area' => ['mode' => 'off']]]);
$pin('a saved order is followed within each group; City area set Off is not printed', [
    'h:General information', 'description', 'title', 'photos', 'price',
    'h:Listing location', 'address', 'location',
    'h:Your contact information', 'contact_phone', 'contact_name', 'contact_email',
], $seq($html));

$html = $run(['words' => ['title' => ['label' => 'Headline'], 'description' => ['help' => 'Say what it is.']]]);
$pin('the saved label replaces the default', ['Headline', 'Description'], array_slice($labels($html), 0, 2));
$pin('the help line is printed', true, str_contains($html, 'id="descriptionen_US-help">Say what it is.'));

if ($fail) {
    fwrite(STDERR, "FAIL\n  " . implode("\n  ", $fail) . "\n");
    exit(1);
}
echo "ok\n";
