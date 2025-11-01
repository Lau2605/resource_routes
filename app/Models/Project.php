<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $fillable = [
    'project_code',
    'name',
    'status',
    'start_date',
];
}
