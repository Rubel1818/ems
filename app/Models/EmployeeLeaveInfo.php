<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLeaveInfo extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'leave_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
