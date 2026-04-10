<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffServiceBook extends Model
{
    use HasFactory;

    // ১. যে ফিল্ডগুলো ডাটাবেসে সেভ হবে
    protected $fillable = [
        'user_id',
        'file_path',
        'uploaded_by'
    ];

    /**
     * ২. রিলেশনশিপ ফাংশন: এই সার্ভিস বুকটি কোন ইউজারের?
     * (Inverse of hasOne)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ৩. রিলেশনশিপ ফাংশন: কোন অ্যাডমিন/AO এটি আপলোড করেছেন?
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
