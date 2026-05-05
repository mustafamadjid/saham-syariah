<?php

namespace App\Http\Controllers;

use App\Contracts\ShariaStockInterface;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ShariaStockController extends Controller
{
    private ShariaStockInterface $service;

    public function __construct(ShariaStockInterface $service)
    {
        $this->service = $service;
    }

    public function getShariaStockByDebtRatio() {
        try {
            $data = $this->service->getShariaStockByDebtRatio();
            return response()-> json([
                'message' => "Sharia stocks data retrieved successfully",
                'data' => CompanyResource::collection($data)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
            'message' => 'Failed retrieving sharia stocks data',
        ], 500);
        }
        
        
    }
}
