<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeHigherScale extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'receive_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function payGrade()
    {
        return $this->belongsTo(PayScale::class, 'pay_grade_id');
    }

    public function payScale()
    {
        return $this->belongsTo(PayScale::class, 'pay_scale_id');
    }
}
