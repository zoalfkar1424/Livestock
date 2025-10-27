<?php

namespace App\Modules\Movement\Models;

use App\Modules\IMovement\Models\IMovement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Movement';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Animal",
        "IMovement",
        "Date",
        "EntryPoint",
        "CreateUser",
        "UpdateUser",
        "Notes",

    ];

    public function movement_type()
    {
        return $this->belongsTo(IMovement::class, 'IMovement', 'Id');
    }
}
