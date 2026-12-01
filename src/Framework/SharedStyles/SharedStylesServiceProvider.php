<?php

namespace Give\Framework\SharedStyles;

use Give\ServiceProviders\ServiceProvider;

/**
 * Loads the shared design-system stylesheet package (shared/) on GiveWP admin screens, behind the
 * `givewp_shared_styles` option (off by default).
 *
 * @since TBD
 */
class SharedStylesServiceProvider implements ServiceProvider
{
    /**
     * @since TBD
     */
    public function register()
    {
        // This section intentionally left blank.
    }

    /**
     * The latest stylesheet enqueue on GiveWP screens is the form builder's, on admin_print_styles at
     * priority 10 (RegisterFormBuilderPageRoute). Priority 15 runs after it and before WordPress prints
     * the queue at priority 20.
     *
     * @since TBD
     */
    public function boot()
    {
        add_action('admin_print_styles', [$this, 'enqueueStyles'], 15);
        add_filter('admin_body_class', [$this, 'addBodyClass']);
    }

    /**
     * @since TBD
     *
     * @return void
     */
    public function enqueueStyles()
    {
        if (get_option('givewp_shared_styles', '0') !== '1') {
            return;
        }

        if (!$this->isGiveAdminScreen()) {
            return;
        }

        wp_enqueue_style(
            'givewp-shared-undercurrent',
            GIVE_PLUGIN_URL . 'shared/undercurrent.css',
            [],
            GIVE_VERSION
        );

        wp_enqueue_style(
            'givewp-shared-mapping',
            GIVE_PLUGIN_URL . 'shared/mapping.css',
            ['givewp-shared-undercurrent'],
            GIVE_VERSION
        );
    }

    /**
     * @since TBD
     *
     * @param string $classes
     *
     * @return string
     */
    public function addBodyClass($classes)
    {
        if (get_option('givewp_shared_styles', '0') !== '1') {
            return $classes;
        }

        if (!$this->isGiveAdminScreen()) {
            return $classes;
        }

        return $classes . ' uc-themed ';
    }

    /**
     * GiveWP's own admin screens: the give_forms post type and the give-* / givewp-* pages. Never the
     * block editor.
     *
     * @since TBD
     */
    private function isGiveAdminScreen(): bool
    {
        if (!is_admin() || !function_exists('get_current_screen')) {
            return false;
        }

        $screen = get_current_screen();

        if (!$screen) {
            return false;
        }

        if (method_exists($screen, 'is_block_editor') && $screen->is_block_editor()) {
            return false;
        }

        if (in_array($screen->post_type, ['give_forms', 'give_payment'], true)) {
            return true;
        }

        return strpos((string)$screen->id, 'give') !== false;
    }
}
