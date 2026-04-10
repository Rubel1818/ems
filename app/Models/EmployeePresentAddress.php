<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePresentAddress extends Model
{
    protected $table = 'employee_presentaddresses';

    protected $fillable = [
        'user_id',
        'address_bn',
        'address_en',
        'district_id',
        'upazila_id'
    ];
    public function presentAddresses()
    {
        return $this->hasMany(EmployeePresentAddress::class);
    }
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }
    public function upazilas()
    {
        return $this->belongsTo(upazilas::class, 'upazila_id', 'id');
    }
}
