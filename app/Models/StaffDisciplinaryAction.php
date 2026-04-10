<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffDisciplinaryAction extends Model
{
    use HasFactory;

    // ১. যে ফিল্ডগুলো ডাটাবেসে সেভ করা যাবে
    protected $fillable = [
        'user_id',
        'has_case',  // যোগ করা হয়েছে
        'judgment_date',
        'punishment_type',
        'case_subject',
        'punishment_details',
        'case_file'
    ];

    /**
     * ২. রিলেশনশিপ: এই মামলার রেকর্ডটি কোন কর্মচারীর?
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
