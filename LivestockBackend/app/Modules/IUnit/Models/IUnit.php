<?php

namespace App\Modules\IUnit\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IUnit extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IUnit';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "CreateUser",
        "UpdateUser",
        "CodeAr",
        "CodeEn",

    ];
}
