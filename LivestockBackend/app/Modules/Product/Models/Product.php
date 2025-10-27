<?php

namespace App\Modules\Product\Models;

use App\Modules\IProduct\Models\IProduct;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Product';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Animal",
        "IProduct",
        "ControlDate",
        "Amount",
        "AmountUnit",
        "SeasonNum",
        "CreateUser",
        "UpdateUser",

    ];

    public function product_type()
    {
        return $this->belongsTo(IProduct::class, 'IProduct', 'Id');
    }
}
