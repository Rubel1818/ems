<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StuffDesignation extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation_name_bn',
        'designation_name_en',
    ];
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
    public function promotions()
    {
        return $this->hasMany(EmployeePromotion::class, 'stuff_designation_id', 'id');
    }
    public function employeeJobInfos()
    {
        return $this->hasMany(EmployeeJobInfo::class, 'fr_stuff_designation_id', 'id')
            ->orWhere('cr_stuff_designation_id', 'id');
    }
}
