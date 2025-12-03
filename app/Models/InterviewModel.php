<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewModel extends Model
{
    use HasFactory;

    protected $table = 'interviews';

    protected $fillable = [
        'employee_id',
        'candidate_name',
        'position',
        'interview_date',
        'status',
    ];

    // Relationship with User
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
