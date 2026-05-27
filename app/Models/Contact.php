<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        "name",
        "email",
        "subject",
        "message",
        "status",
        "phone",
        "amount",
        "carton_type",
        "print_type",
    ];
}
