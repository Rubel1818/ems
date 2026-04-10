<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\EmployeeHigherScale;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name_ban',
        'name_eng',
        'mobile',
        'email',
        'status',
        'nid',
        'password',
        'is_approved',
        'remember_token',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // public function employee()
    // {
    //     return $this->hasOne(Employee::class, 'user_id', 'id');
    // }
    public function jobPositions()
    {
        return $this->hasMany(EmployeeJobPosition::class, 'user_id');
    }
    public function promotions()
    {
        return $this->hasMany(EmployeePromotion::class, 'user_id');
    }
    public function higherScales()
    {
        return $this->hasMany(EmployeeHigherScale::class, 'user_id');
    }
    public function leaveInfos()
    {
        return $this->hasMany(EmployeeLeaveInfo::class, 'user_id');
    }
    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class, 'user_id');
    }
    public function jobInfo()
    {
        return $this->hasOne(EmployeeJobInfo::class, 'user_id');
    }
    public function personalDetails()
    {
        return $this->hasOne(EmployeePersonalDetail::class, 'user_id');
    }
    public function children()
    {
        // 'user_id' হলো ফরেন কি যা employee_children_details টেবিলে আছে
        return $this->hasMany(EmployeeChildDetail::class, 'user_id');
    }
    public function familyInfo()
    {
        return $this->hasOne(EmployeeFamilyInfo::class, 'user_id');
    }
    public function payscale()
    {
        return $this->hasOne(EmployeeJobInfo::class, 'user_id')->with('currentPayScale');
    }
    public function firstPayScale()
    {
        return $this->hasOne(EmployeeJobInfo::class, 'user_id')->with('firstPayScale');
    }
    public function currentPayScale()
    {
        return $this->hasOne(EmployeeJobInfo::class, 'user_id')->with('currentPayScale');
    }
    public function presentAddress()
    {
        return $this->hasOne(EmployeePresentAddress::class, 'user_id');
    }
    public function serviceBook()
    {
        return $this->hasOne(StaffServiceBook::class);
    }
    // একজন কর্মচারীর একাধিক মামলার রেকর্ড থাকতে পারে
    public function disciplinaryActions()
    {
        return $this->hasMany(StaffDisciplinaryAction::class);
    }
}
