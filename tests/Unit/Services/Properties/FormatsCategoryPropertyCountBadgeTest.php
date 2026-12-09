<?php

namespace Tests\Unit\Services\Properties;

use App\Services\Properties\FormatsCategoryPropertyCountBadge;
use PHPUnit\Framework\TestCase;

class FormatsCategoryPropertyCountBadgeTest extends TestCase
{
    public function test_formats_counts_per_carousel_rules(): void
    {
        $this->assertNull(FormatsCategoryPropertyCountBadge::format(0));
        $this->assertSame('7 Properties', FormatsCategoryPropertyCountBadge::format(7));
        $this->assertSame('10 Properties', FormatsCategoryPropertyCountBadge::format(10));
        $this->assertSame('10+ Properties', FormatsCategoryPropertyCountBadge::format(11));
        $this->assertSame('15+ Properties', FormatsCategoryPropertyCountBadge::format(16));
        $this->assertSame('200+ Properties', FormatsCategoryPropertyCountBadge::format(233));
        $this->assertSame('5 Facilities', FormatsCategoryPropertyCountBadge::format(5, 'Facilities'));
    }
}