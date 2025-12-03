<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Request;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'salary',                // optional, keep if used
        'interview_location',    // admin-only field
        'interview_time',        // admin-only field
        'interview_status',      // admin-only field (0=Cancel,1=Pending,2=Completed)
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get paginated records with optional filters.
     */
    static public function getRecord()
    {
        $query = self::query();

        // Search filters
        if (!empty(Request::get('id'))) {
            $query->where('id', Request::get('id'));
        }

        if (!empty(Request::get('name'))) {
            $query->where('name', 'like', '%' . Request::get('name') . '%');
        }

        if (!empty(Request::get('last_name'))) {
            $query->where('last_name', 'like', '%' . Request::get('last_name') . '%');
        }

        if (!empty(Request::get('email'))) {
            $query->where('email', 'like', '%' . Request::get('email') . '%');
        }

        return $query->orderBy('id', 'desc')->paginate(20);
    }

    // Relationships
    public function get_job_single()
    {
        return $this->belongsTo(JobsModel::class, "job_id");
    }

    public function get_manager_name_single()
    {
        return $this->belongsTo(ManagerModel::class, "manager_id");
    }

    public function get_departments_name_single()
    {
        return $this->belongsTo(DepartmentsModel::class, "department_id");
    }

    public function get_position_name_single()
    {
        return $this->belongsTo(PositionModel::class, "position_id");
    }

    /**
     * Accessor for human-readable interview status
     */
    public function getInterviewStatusTextAttribute()
    {
        return match($this->interview_status) {
            0 => 'Cancel',
            1 => 'Pending',
            2 => 'Completed',
            default => 'Unknown',
        };
    }
}
