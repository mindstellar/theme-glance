<?php
/*
 * Glance — a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 *
 * Helpers for the post and edit ad form (item-post.php).
 */

if (!defined('ABS_PATH')) {
    exit('Direct access is not allowed.');
}

/**
 * One labelled field for the few controls core's field helpers do not print. $input prints core's control.
 * Options: class, optional (adds the "optional" tag to the label).
 */
function glance_post_field(string $for, string $label, callable $input, array $opt = array()): void
{
    $class = 'post-field' . (empty($opt['class']) ? '' : ' ' . $opt['class']);

    echo '<div class="' . osc_esc_html($class) . '">';
    echo '<label for="' . osc_esc_html($for) . '">' . osc_esc_html($label);
    if (!empty($opt['optional'])) {
        echo ' <span class="post-opt">' . osc_esc_html(__('optional', 'glance')) . '</span>';
    }
    echo '</label>';
    $input();
    echo '</div>';
}
