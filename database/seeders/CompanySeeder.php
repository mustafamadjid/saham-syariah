<?php

namespace Database\Seeders;

use App\Models\Companies;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            [
                'ticker' => 'TLKM',
                'company_name' => 'Telkom Indonesia (Persero) Tbk',
                'total_assets' => 275000000000.00,
                'total_debt' => 99000000000.00,
                'is_sharia' => true,
            ],
            [
                'ticker' => 'UNVR',
                'company_name' => 'Unilever Indonesia Tbk',
                'total_assets' => 20000000000.00,
                'total_debt' => 9000000000.00,
                'is_sharia' => true,
            ],
            [
                'ticker' => 'ICBP',
                'company_name' => 'Indofood CBP Sukses Makmur Tbk',
                'total_assets' => 65000000000.00,
                'total_debt' => 25350000000.00,
                'is_sharia' => true,
            ],
            [
                'ticker' => 'KLBF',
                'company_name' => 'Kalbe Farma Tbk',
                'total_assets' => 28000000000.00,
                'total_debt' => 8400000000.00,
                'is_sharia' => true,
            ],
            [
                'ticker' => 'ANTM',
                'company_name' => 'Aneka Tambang Tbk',
                'total_assets' => 43000000000.00,
                'total_debt' => 21500000000.00,
                'is_sharia' => false,
            ],
            [
                'ticker' => 'INDF',
                'company_name' => 'Indofood Sukses Makmur Tbk',
                'total_assets' => 180000000000.00,
                'total_debt' => 81000000000.00,
                'is_sharia' => true,
            ],
            [
                'ticker' => 'MDKA',
                'company_name' => 'Merdeka Copper Gold Tbk',
                'total_assets' => 72500000000.00,
                'total_debt' => 34800000000.00,
                'is_sharia' => false,
            ],
            [
                'ticker' => 'SIDO',
                'company_name' => 'Industri Jamu dan Farmasi Sido Muncul Tbk',
                'total_assets' => 4000000000.00,
                'total_debt' => 800000000.00,
                'is_sharia' => true,
            ],
            [
                'ticker' => 'PTBA',
                'company_name' => 'Bukit Asam Tbk',
                'total_assets' => 33000000000.00,
                'total_debt' => 13200000000.00,
                'is_sharia' => true,
            ],
            [
                'ticker' => 'ADRO',
                'company_name' => 'Adaro Energy Indonesia Tbk',
                'total_assets' => 120000000000.00,
                'total_debt' => 66000000000.00,
                'is_sharia' => false,
            ],
        ];

        $now = now();

        $companies = array_map(fn ($company) => array_merge($company, [
            'created_at' => $now,
            'updated_at' => $now,
        ]), $companies);

        Companies::insert($companies);
    }
}
