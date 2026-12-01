<?php

namespace Give\SharedStyles;

use Give\ServiceProviders\ServiceProvider as ServiceProviderInterface;

/**
 * Loads the shared design-system stylesheet package (shared/) on GiveWP admin screens, behind the
 * `givewp_shared_styles` option, which is off by default.
 *
 * @since TBD
 */
class ServiceProvider implements ServiceProviderInterface
{
    /**
     * @since TBD
     */
    public const OPTION = 'givewp_shared_styles';

    /**
     * @since TBD
     */
    public const TOKENS_HANDLE = 'givewp-shared-undercurrent';

    /**
     * @since TBD
     */
    public const MAPPING_HANDLE = 'givewp-shared-mapping';

    /**
     * @since TBD
     */
    public function register()
    {
    }

    /**
     * Admin only: no wp_enqueue_scripts and no body_class filter, so the front end never changes.
     *
     * Priority 15 on admin_print_styles runs after the plugin's own admin_print_styles enqueues
     * (priority 10, form builder) and after every admin_enqueue_scripts enqueue, and before
     * WordPress prints the queue at priority 20.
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
     * @action admin_print_styles
     */
    public function enqueueStyles()
    {
        if (get_option(self::OPTION, '0') !== '1') {
            return;
        }

        if (!$this->isGiveAdminScreen()) {
            return;
        }

        wp_enqueue_style(
            self::TOKENS_HANDLE,
            GIVE_PLUGIN_URL . 'shared/undercurrent.css',
            [],
            GIVE_VERSION
        );

        wp_enqueue_style(
            self::MAPPING_HANDLE,
            GIVE_PLUGIN_URL . 'shared/mapping.css',
            [self::TOKENS_HANDLE],
            GIVE_VERSION
        );
    }

    /**
     * @since TBD
     *
     * @filter admin_body_class
     *
     * @param string $classes Space-separated class names.
     *
     * @return string
     */
    public function addBodyClass($classes)
    {
        if (get_option(self::OPTION, '0') !== '1') {
            return $classes;
        }

        if (!$this->isGiveAdminScreen()) {
            return $classes;
        }

        return $classes . ' uc-themed ';
    }

    /**
     * True on GiveWP's own admin screens (give_* post types and give pages), never in the block editor.
     *
     * @since TBD
     */
    private function isGiveAdminScreen(): bool
    {
        if (!function_exists('get_current_screen')) {
            return false;
        }

        $screen = get_current_screen();

        if (!$screen) {
            return false;
        }

        if (method_exists($screen, 'is_block_editor') && $screen->is_block_editor()) {
            return false;
        }

        return strpos((string)$screen->post_type, 'give_') === 0
            || strpos((string)$screen->id, 'give') !== false;
    }
}
