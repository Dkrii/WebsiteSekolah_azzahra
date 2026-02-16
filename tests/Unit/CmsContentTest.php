<?php

namespace Tests\Unit;

use App\Support\CmsContent;
use PHPUnit\Framework\TestCase;

class CmsContentTest extends TestCase
{
    public function test_it_decodes_escaped_html_from_editor(): void
    {
        $raw = '&lt;p&gt;Halo Dunia&lt;/p&gt;';

        $result = CmsContent::toSafeHtml($raw);

        $this->assertSame('<p>Halo Dunia</p>', $result);
    }

    public function test_it_removes_script_and_event_attributes(): void
    {
        $raw = '<p onclick="alert(1)">Klik</p><script>alert(2)</script><a href="javascript:alert(3)">link</a>';

        $result = CmsContent::toSafeHtml($raw);

        $this->assertStringNotContainsString('<script', $result);
        $this->assertStringNotContainsString('onclick=', $result);
        $this->assertStringNotContainsString('javascript:', $result);
        $this->assertStringContainsString('<p>Klik</p>', $result);
    }
}

