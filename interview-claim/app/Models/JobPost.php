<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    protected $fillable = [
    'hr_id',
    'title',
    'job_description',
    'company',
    'location',
    'status',
];

}
