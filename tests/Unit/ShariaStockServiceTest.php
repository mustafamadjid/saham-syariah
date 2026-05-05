<?php

namespace Tests\Unit;

use App\Models\Companies;
use App\Services\ShariaStockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShariaStockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_sharia_stock_by_debt_ratio_returns_only_sharia_companies_below_threshold(): void
    {
        Companies::create([
            'ticker' => 'HALAL',
            'company_name' => 'Halal Growth Tbk',
            'total_assets' => 1000,
            'total_debt' => 400,
            'is_sharia' => true,
        ]);

        Companies::create([
            'ticker' => 'LIMIT',
            'company_name' => 'Limit Debt Tbk',
            'total_assets' => 1000,
            'total_debt' => 450,
            'is_sharia' => true,
        ]);

        Companies::create([
            'ticker' => 'HIGH',
            'company_name' => 'High Debt Tbk',
            'total_assets' => 1000,
            'total_debt' => 600,
            'is_sharia' => true,
        ]);

        Companies::create([
            'ticker' => 'NONSH',
            'company_name' => 'Non Sharia Tbk',
            'total_assets' => 1000,
            'total_debt' => 300,
            'is_sharia' => false,
        ]);

        $stocks = (new ShariaStockService())->getShariaStockByDebtRatio();

        $this->assertCount(1, $stocks);
        $this->assertSame(['HALAL'], $stocks->pluck('ticker')->all());
    }
}
