<?php

namespace Tests\Unit;

use App\Services\MeasurementService;
use PHPUnit\Framework\TestCase;

class MeasurementServiceTest extends TestCase
{
    public function test_example_1320_by_1520_mm(): void
    {
        $result = MeasurementService::calculate(1320, 1520);

        $this->assertSame(54, $result['rounded_width']);
        $this->assertSame(60, $result['rounded_height']);
        $this->assertSame(3240, $result['total_sq_inches']);
        $this->assertSame(22.50, $result['final_sqft']);
    }

    public function test_1500_by_1500_mm_rounds_each_dimension_independently(): void
    {
        $result = MeasurementService::calculate(1500, 1500);

        $this->assertSame(60, $result['rounded_width']);
        $this->assertSame(60, $result['rounded_height']);
        $this->assertSame(3600, $result['total_sq_inches']);
        $this->assertSame(25.00, $result['final_sqft']);
    }

    public function test_1000_by_1000_mm_rounds_each_dimension_independently(): void
    {
        $result = MeasurementService::calculate(1000, 1000);

        $this->assertSame(42, $result['rounded_width']);
        $this->assertSame(42, $result['rounded_height']);
        $this->assertSame(1764, $result['total_sq_inches']);
        $this->assertSame(12.25, $result['final_sqft']);
    }

    public function test_exact_six_inch_multiples_remain_unchanged(): void
    {
        $this->assertSame(6, MeasurementService::roundUpToSixInches(152.4));
        $this->assertSame(12, MeasurementService::roundUpToSixInches(304.8));
        $this->assertSame(24, MeasurementService::roundUpToSixInches(609.6));
        $this->assertSame(60, MeasurementService::roundUpToSixInches(1524.0));

        $result = MeasurementService::calculate(152.4, 304.8);
        $this->assertSame(6, $result['rounded_width']);
        $this->assertSame(12, $result['rounded_height']);
        $this->assertSame(72, $result['total_sq_inches']);
        $this->assertSame(0.50, $result['final_sqft']);
    }
}
