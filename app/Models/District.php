<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $fillable = [
        'district_name_bn',
        'district_name_en',
    ];

    // Relationship: District has many employees
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
    public function presentEmployeeDetails()
    {
        return $this->hasMany(EmployeePersonalDetail::class, 'present_district_id');
    }
    public function permanentEmployeeDetails()
    {
        return $this->hasMany(EmployeePersonalDetail::class, 'permanent_district_id');
    }
    public function upazilas()
    {
        return $this->hasMany(upazilas::class, 'district_id');
    }
    public function EmployeePresentAddress()
    {
        return $this->hasMany(EmployeePresentAddress::class);
    }
}
