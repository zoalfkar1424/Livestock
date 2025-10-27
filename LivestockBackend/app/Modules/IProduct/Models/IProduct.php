<?php

namespace App\Modules\IProduct\Models;

use App\Modules\IUnit\Models\IUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IProduct extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IProduct';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "Unit",
        "CreateUser",
        "UpdateUser",

    ];

    public function unit_type()
    {
        return $this->belongsTo(IUnit::class, 'Unit', 'Id');
    }
}
