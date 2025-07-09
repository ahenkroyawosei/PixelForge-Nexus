<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
     protected $fillable = [
        'name',
        'description',
        'deadline',
        'file',
        'lead_id',
    ];
      public function lead()
    {
        return $this->belongsTo(User::class,'lead_id');
    }

    public function developers()
{
    return $this->belongsToMany(User::class, 'project_assigns', 'project_id', 'developer_id');
}

}
