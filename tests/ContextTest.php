<?php

namespace Safqi\AppsSdk\Tests;

use Safqi\AppsSdk\Context;
use PHPUnit\Framework\TestCase;

class ContextTest extends TestCase
{
    public function test_exposes_tenant_id_and_settings(): void
    {
        $ctx = new Context(7, ['pixel_id' => 'G-123', 'enabled' => true]);

        $this->assertSame(7, $ctx->tenantId());
        $this->assertSame('G-123', $ctx->setting('pixel_id'));
        $this->assertTrue($ctx->setting('enabled'));
        $this->assertSame(['pixel_id' => 'G-123', 'enabled' => true], $ctx->settings());
    }

    public function test_setting_returns_default_for_missing_key(): void
    {
        $ctx = new Context(1);

        $this->assertNull($ctx->setting('missing'));
        $this->assertSame('fallback', $ctx->setting('missing', 'fallback'));
        $this->assertSame([], $ctx->settings());
    }
}
