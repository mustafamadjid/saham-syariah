<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Companies extends Model
{
    protected $primaryKey = 'id_company';
    protected $table = "companies";
    public $timestamps = true;

    protected $fillable = [
        'ticker',
        'company_name',
        'total_assets',
        'total_debt',
        'is_sharia'
    ];
}
