<?php

namespace Tests\Unit;

use App\Models\Customer;
use PHPUnit\Framework\TestCase;

class CustomerMapQueryTest extends TestCase
{
    private function q(string $address, ?string $area = 'Selangor'): string
    {
        return (new Customer(['address' => $address, 'area' => $area]))->mapQuery();
    }

    public function test_line_breaks_become_one_line_with_area_and_country(): void
    {
        $this->assertSame(
            '12, Jalan SS2/24, Taman Bahagia, 47300 Petaling Jaya, Selangor, Malaysia',
            $this->q("12, Jalan SS2/24,\r\nTaman Bahagia\n\n 47300   Petaling Jaya"),
        );
    }

    public function test_area_and_country_are_not_repeated(): void
    {
        $this->assertSame('7, Jalan Kenari 3, Puchong, Selangor, Malaysia', $this->q('7, Jalan Kenari 3, Puchong, Selangor'));
        $this->assertSame('1, Jalan Ampang, Kuala Lumpur, MALAYSIA', $this->q('1, Jalan Ampang, Kuala Lumpur, MALAYSIA', 'Kuala Lumpur'));
    }

    public function test_outside_area_and_empty_address(): void
    {
        $this->assertSame('3, Jalan Besar, Seremban, Malaysia', $this->q('3, Jalan Besar, Seremban', 'Luar kawasan'));
        $this->assertSame('', $this->q("  \n "));
    }
}
