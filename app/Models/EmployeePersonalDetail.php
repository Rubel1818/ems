<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\upazilas;
use App\Models\District;


class EmployeePersonalDetail extends Model
{
    use HasFactory;

    // টেবিলের নাম নির্দিষ্ট করে দেওয়া (যেহেতু নাম একটু বড়)
    protected $table = 'employee_personal_details';

    // যে ফিল্ডগুলো সরাসরি ইনসার্ট করা যাবে
    protected $fillable = [
        'user_id',
        'father_name_bn',
        'father_name_en',
        'mother_name_bn',
        'mother_name_en',
        'birth_date',
        'nid',
        'photo',

        'permanent_address_bn',
        'permanent_address_en',
        'permanent_district_id',
        'upazila_id',
        'blood_group',
        'alternate_mobile',
        'etin_number',
        'religion',
        'gender',
        'email',
        'status'
    ];

    /**
     * এই ডিটেইলসটি যে ইউজারের আন্ডারে
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * বর্তমান ঠিকানার জেলা
     */
    public function presentDistrict()
    {
        return $this->belongsTo(District::class, 'present_district_id');
    }

    /**
     * স্থায়ী ঠিকানার জেলা
     */
    public function permanentDistrict()
    {
        return $this->belongsTo(District::class, 'permanent_district_id', 'id');
    }
    public function upazila()
    {
        return $this->belongsTo(upazilas::class, 'upazila_id', 'id');
    }
}
