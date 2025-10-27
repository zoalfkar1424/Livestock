<?php

namespace App\Modules\IChildbirth\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IChildbirth extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IChildbirth';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "Notes",
        "CreateUser",
        "UpdateUser",

    ];
}
