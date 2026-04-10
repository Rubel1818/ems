<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayScale extends Model
{
    protected $fillable = [
        'grade',
        'basic',
        'start_salary',
        'end_salary',
    ];
    public function employeeJobInfosAsFirstPayScale()
    {
        return $this->hasMany(EmployeeJobInfo::class, 'fr_payscale_id', 'id');
    }
    public function employeeJobInfosAsCurrentPayScale()
    {
        return $this->hasMany(EmployeeJobInfo::class, 'cr_payscale_id', 'id');
    }
    public function higherScaleGrades()
    {
        return $this->hasMany(EmployeeHigherScale::class, 'pay_grade_id');
    }

    public function higherScaleScales()
    {
        return $this->hasMany(EmployeeHigherScale::class, 'pay_scale_id');
    }
    public function promotions()
    {
        return $this->hasMany(EmployeePromotion::class, 'pay_scale_id', 'id');
    }
    public function gradePromotions()
    {
        return $this->hasMany(EmployeePromotion::class, 'pay_grade_id');
    }

    public function scalePromotions()
    {
        return $this->hasMany(EmployeePromotion::class, 'pay_scale_id');
    }
}
