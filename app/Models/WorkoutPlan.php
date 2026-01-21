<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkoutPlan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * This allows us to use WorkoutPlan::create() with these fields
     */
    protected $fillable = [
        'plan_name',
        'description',
    ];

    /**
     * Get all members enrolled in this workout plan
     * Relationship: One workout plan has many members
     */
    public function members()
    {
        return $this->hasMany(Member::class, 'workout_plan_id');
    }
}
