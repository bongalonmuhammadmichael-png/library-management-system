<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'member_number',
    'full_name',
    'email',
    'phone',
    'address',
    'is_active',
])]
class Member extends Model
{
    //
}