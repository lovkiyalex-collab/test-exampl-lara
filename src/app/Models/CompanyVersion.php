<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CompanyVersion extends Pivot
{
    protected $table = 'company_versions';
    protected $fillable = [
        'company_id',
        'data',
        'version',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
