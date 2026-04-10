<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeChildDetail extends Model
{
    use HasFactory;

    /**
     * টেবিলের নাম যদি লারাভেল কনভেনশন (plural) না হয়, তবে নিচের লাইনটি প্রয়োজন
     */
    protected $table = 'employee_children_details';

    /**
     * Mass assignable attributes.
     * এই ফিল্ডগুলো ডাটাবেসে সরাসরি ইনসার্ট হবে।
     */
    protected $fillable = [
        'user_id',
        'name_bn',
        'name_en',
        'dob',
        'nid_birth_reg',
        'remarks',
    ];

    /**
     * Relationship: This child belongs to a user.
     * প্রতিটি সন্তানের তথ্য একজন নির্দিষ্ট ইউজারের অধীনে থাকে।
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
