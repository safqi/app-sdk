<?php

namespace Safqi\AppsSdk\Tests;

use Safqi\AppsSdk\App;
use Safqi\AppsSdk\Context;
use PHPUnit\Framework\TestCase;

class AppTest extends TestCase
{
    public function test_base_hooks_have_safe_no_op_defaults(): void
    {
        $app = new class extends App {};
        $ctx = new Context(1, []);

        $this->assertNull($app->head($ctx));
        $this->assertSame([], $app->listeners());

        // Void hooks simply must not throw.
        $app->onInstall($ctx);
        $app->onUninstall($ctx);
        $app->onUpgrade($ctx, '1.0.0', '1.1.0');
        $app->boot($ctx);

        $this->addToAssertionCount(1);
    }

    public function test_subclass_can_override_head_and_listeners(): void
    {
        $app = new class extends App
        {
            public function head(Context $ctx): ?string
            {
                return '<meta name="x" content="'.$ctx->setting('id').'">';
            }

            public function listeners(): array
            {
                return ['SomeEvent' => 'SomeListener'];
            }
        };

        $this->assertSame('<meta name="x" content="42">', $app->head(new Context(1, ['id' => '42'])));
        $this->assertSame(['SomeEvent' => 'SomeListener'], $app->listeners());
    }
}
