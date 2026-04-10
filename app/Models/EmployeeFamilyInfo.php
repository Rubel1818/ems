<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeFamilyInfo extends Model
{
    protected $fillable = [
        'user_id',
        'maritalStatus',
        'spouse_name_bn',
        'spouse_name_en',
        'spouse_dob',
        'marriage_certificate',
        'spouse_nid_birth_reg',
        'blood_group',
        'alternate_mobile',
        'etin_number',
        'religion',
        'gender',
        'email',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
