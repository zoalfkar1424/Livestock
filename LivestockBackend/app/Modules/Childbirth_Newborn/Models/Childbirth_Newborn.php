<?php

namespace App\Modules\Childbirth_Newborn\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Childbirth_Newborn extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "ChildbirthId",
        "AnimalId",
        "Weight",
        "Gender",
        "NewbornStatus",
        "Notes",

    ];
}
