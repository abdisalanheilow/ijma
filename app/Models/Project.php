<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Added this line
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory; // Added this line

    protected $guarded = [];
}
