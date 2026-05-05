<?php
namespace App\Services;

use App\Contracts\ShariaStockInterface;
use App\Models\Companies;
use Illuminate\Support\Facades\Log;
    class ShariaStockService implements ShariaStockInterface
    {
        public function getShariaStockByDebtRatio()
        {
            try {
                $shariaStock = Companies::query()
                          ->where('is_sharia', true)
                          ->whereRaw('(total_debt * 1.0) / total_assets < CAST(? AS DECIMAL(10, 4))', [0.45])
                          ->get();
                return $shariaStock;
            }catch(\Throwable $th) {
                Log::error("Failed retrieving data from database", ['error' => $th]);
                throw $th;
            }
        }
    }

?>
