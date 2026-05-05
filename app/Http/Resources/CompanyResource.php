<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
        'id' => $this->id_company,
        'ticker' => $this->ticker,
        'company_name' => $this->company_name,
        'total_assets' => $this->total_assets,
        'total_debt' => $this->total_debt,
        'is_sharia' => $this->is_sharia,
    ];
    }
}
