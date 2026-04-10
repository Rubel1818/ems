<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Section extends Model
{
    use HasFactory;
    protected $fillable = [
        'section_name_bn',
        'section_name_en',
        'parent_id',
    ];

    // One Section has many Employees
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
    public function EmployeeJobPositions(): HasMany
    {
        return $this->hasMany(EmployeeJobPosition::class, 'section_id', 'id');
    }
    public function EmployeeJobInfos(): HasMany
    {
        return $this->hasMany(EmployeeJobInfo::class, 'cr_sections_id', 'id');
    }

    // Hierarchical relationships
    public function parent()
    {
        return $this->belongsTo(Section::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Section::class, 'parent_id');
    }

    // Get depth level
    public function getDepth()
    {
        $depth = 0;
        $parent = $this->parent;
        while ($parent) {
            $depth++;
            $parent = $parent->parent;
        }
        return $depth;
    }
}
