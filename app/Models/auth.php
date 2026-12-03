<?php

namespace App\Models;

use Database\Factories\AuthFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class auth extends Model
{
    /** @use HasFactory<AuthFactory> */
    use HasFactory;
}
