<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeJobInfo extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'joining_date' => 'date',
        'current_post_joining_date' => 'date',
        'current_office_posting_date' => 'date',
        'permanent_date' => 'date',
    ];

    // public function employee()
    // {
    //     return $this->belongsTo(Employee::class);
    // }
    // First designation
    public function firstStuffDesignation()
    {
        return $this->belongsTo(StuffDesignation::class, 'fr_stuff_designation_id');
    }

    // First pay scale
    public function firstPayScale()
    {
        return $this->belongsTo(PayScale::class, 'fr_payscale_id');
    }
    // Current designation
    public function currentStuffDesignation()
    {
        return $this->belongsTo(StuffDesignation::class, 'cr_stuff_designation_id');
    }

    // Current pay scale
    public function currentPayScale()
    {
        return $this->belongsTo(PayScale::class, 'cr_payscale_id');
    }
    // Current section
    public function currentSection()
    {
        return $this->belongsTo(Section::class, 'cr_sections_id');
    }
    public function user()
    {
        // 'user_id' হলো ফরেন কি যা এই টেবিলে আছে
        return $this->belongsTo(User::class, 'user_id');
    }
}
