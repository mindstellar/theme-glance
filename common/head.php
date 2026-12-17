<?php
/*
 * Glance — a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

if (!defined('ABS_PATH')) {
    exit('Direct access is not allowed.');
}
?>
<script>var d=document.documentElement;d.classList.add('js');if(window.HTMLDialogElement)d.classList.add('can-dialog');try{var t=localStorage.getItem('glance-theme');if(t==='light'||t==='dark')d.dataset.theme=t;localStorage.setItem('glance-probe','1');localStorage.removeItem('glance-probe');d.classList.add('can-save')}catch(e){}</script>
<?php osc_head(); ?>
<link rel="preload" href="<?php echo osc_esc_html(osc_current_web_theme_url('fonts/schibsted-grotesk-latin-wght-normal.woff2')); ?>" as="font" type="font/woff2" crossorigin>
<?php echo glance_late_styles(); ?>
<?php echo glance_accent_style(); ?>
<meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#161a24" media="(prefers-color-scheme: dark)">
