<?php
/*
 * Glance — a Shopclass public theme.
 * Copyright (c) 2026 Navjot Tomer (Mindstellar) and contributors
 * SPDX-License-Identifier: GPL-3.0-or-later
 *
 * Post and edit share this view; core's ItemForm supplies the fields, the
 * hidden route fields and the edit state.
 */

if (!defined('ABS_PATH')) {
    exit('Direct access is not allowed.');
}

$glance_edit   = osc_is_edit_page();
$glance_back   = $glance_edit ? osc_item_url() : glance_home_url();

// Core prints the built-in fields in the admin's order, with its words, marks and help.
$glance_args = array('class' => 'post-field', 'req_class' => 'post-req', 'hint_class' => 'post-hint', 'item' => $glance_edit ? osc_item() : null);
// Queued before the header so the place field's scripts print with the page.
osc_enqueue_style('osc-ui-common');
osc_enqueue_script('osc-place-field');

View::getInstance()->_exportVariableToView('meta_noindex', true);
glance_enqueue('post');
osc_current_web_theme_path('common/header.php');
?>
<div class="wrap post-wrap">
    <header class="post-head">
        <h1><?php echo $glance_edit ? osc_esc_html(__('Edit your ad', 'glance')) : osc_esc_html(__('Post an ad', 'glance')); ?></h1>
        <p><?php
        if ($glance_edit) {
            echo osc_esc_html(sprintf(__('Changing “%s”.', 'glance'), osc_item_title()));
        } else {
            _e('Clear photos and exact details help buyers compare your ad with others.', 'glance');
        }
        ?></p>
    </header>

    <form class="post-form" name="item" id="item-post" action="<?php echo osc_esc_html(osc_base_url(true)); ?>" method="post" enctype="multipart/form-data" data-post-form
          data-msg-required="<?php echo osc_esc_html(__('This is required.', 'glance')); ?>"
          data-msg-email="<?php echo osc_esc_html(__('Enter a valid email address.', 'glance')); ?>"
          data-msg-short="<?php echo osc_esc_html(__('Write a little more.', 'glance')); ?>"
          data-msg-over="<?php echo osc_esc_html(__('This is over the length limit.', 'glance')); ?>"
          data-msg-number="<?php echo osc_esc_html(__('Enter a number, like 1200 or 1200.50.', 'glance')); ?>"
          data-msg-currency="<?php echo osc_esc_html(__('Currency', 'glance')); ?>"
          data-msg-subcat="<?php echo osc_esc_html(__('Subcategory', 'glance')); ?>"
          data-msg-subcat-pick="<?php echo osc_esc_html(__('Choose a subcategory', 'glance')); ?>"
          data-msg-fields="<?php echo osc_esc_html(__('Details for %s are ready below.', 'glance')); ?>"
          data-msg-nofields="<?php echo osc_esc_html(__('%s has no extra details to fill in.', 'glance')); ?>">
        <?php echo glance_language_field(); ?>
        <?php ItemForm::route_hidden(); ?>
        <ul id="error_list" class="post-errors" role="alert"></ul>

        <?php glance_post_field('catId', __('Category', 'glance'), static function () {
            ItemForm::category_select(null, null, __('Choose a category', 'glance'));
        }, array('class' => 'post-cat')); ?>
        <p class="visually-hidden" aria-live="polite" data-post-details-live></p>
        <?php osc_item_form_fields($glance_args); ?>

        <?php if (osc_recaptcha_items_enabled() && osc_captcha_enabled()) { ?>
            <div class="post-captcha"><?php osc_show_captcha('item_post'); ?></div>
        <?php } ?>

        <div class="post-submit">
            <a class="btn btn-quiet" href="<?php echo osc_esc_html($glance_back); ?>"><?php _e('Cancel', 'glance'); ?></a>
            <button class="btn btn-primary post-send" type="submit"><?php echo $glance_edit ? osc_esc_html(__('Save changes', 'glance')) : osc_esc_html(osc_item_post_submit_label()); ?></button>
        </div>
    </form>
</div>
<?php osc_current_web_theme_path('common/footer.php'); ?>
