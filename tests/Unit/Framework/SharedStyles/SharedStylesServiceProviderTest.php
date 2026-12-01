<?php

namespace Give\Tests\Unit\Framework\SharedStyles;

use Give\Framework\SharedStyles\SharedStylesServiceProvider;
use Give\Tests\TestCase;

/**
 * @since TBD
 */
final class SharedStylesServiceProviderTest extends TestCase
{
    /**
     * @since TBD
     */
    public function testNothingChangesWhenOptionIsOff()
    {
        delete_option('givewp_shared_styles');
        set_current_screen('give_forms');

        $provider = new SharedStylesServiceProvider();

        $this->assertSame('foo', $provider->addBodyClass('foo'));

        $provider->enqueueStyles();

        $this->assertFalse(wp_style_is('givewp-shared-undercurrent', 'enqueued'));
        $this->assertFalse(wp_style_is('givewp-shared-mapping', 'enqueued'));
        $this->assertFalse(wp_style_is('givewp-shared-undercurrent', 'registered'));
    }
}
