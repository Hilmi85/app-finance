<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    // Fillable atau guarded
    protected $guarded = ['id', 'created_by', 'approve_by'];


    // Casts
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function projectRequest()
    {
        return $this->belongsTo(ProjectRequest::class, 'project_request_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approve_by');
    }
}
