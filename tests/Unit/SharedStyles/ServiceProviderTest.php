<?php

namespace Give\Tests\Unit\SharedStyles;

use Give\SharedStyles\ServiceProvider;
use Give\Tests\TestCase;

/**
 * @since TBD
 */
final class ServiceProviderTest extends TestCase
{
    /**
     * @since TBD
     */
    public function testFlagOffRegistersNothingAndAddsNoClass()
    {
        delete_option(ServiceProvider::OPTION);

        $provider = new ServiceProvider();
        $provider->enqueueStyles();

        $this->assertFalse(wp_style_is(ServiceProvider::TOKENS_HANDLE, 'registered'));
        $this->assertFalse(wp_style_is(ServiceProvider::TOKENS_HANDLE, 'enqueued'));
        $this->assertFalse(wp_style_is(ServiceProvider::MAPPING_HANDLE, 'registered'));
        $this->assertFalse(wp_style_is(ServiceProvider::MAPPING_HANDLE, 'enqueued'));
        $this->assertSame('foo bar', $provider->addBodyClass('foo bar'));
    }

    /**
     * @since TBD
     */
    public function testFlagZeroAddsNoClass()
    {
        update_option(ServiceProvider::OPTION, '0');

        $provider = new ServiceProvider();

        $this->assertSame('foo', $provider->addBodyClass('foo'));
    }
}
