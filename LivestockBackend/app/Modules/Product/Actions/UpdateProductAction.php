<?php


namespace App\Modules\Product\Actions;

use App\Helpers\Helper;
use App\Modules\Product\DTO\StoreProductDTO;
use App\Modules\Product\DTO\UpdateProductDTO;
use App\Modules\Product\Models\Product;
use Illuminate\Support\Facades\Auth;

class UpdateProductAction
{
    public static function execute(Product $Product, UpdateProductDTO $updateProductDTO)
    {
        $Product->update($updateProductDTO->toArray());
        return Helper::createSuccessResponse(['Product' => $Product], 'Updated Successfully');
    }

}
