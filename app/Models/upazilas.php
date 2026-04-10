<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class upazilas extends Model
{
    protected $table = 'upazila';

    protected $fillable = [
        'district_id',
        'name_bn',
        'name_en',
    ];

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
