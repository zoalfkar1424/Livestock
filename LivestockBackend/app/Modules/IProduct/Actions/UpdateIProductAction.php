<?php


namespace App\Modules\IProduct\Actions;

use App\Helpers\Helper;
use App\Modules\IProduct\DTO\StoreIProductDTO;
use App\Modules\IProduct\DTO\UpdateIProductDTO;
use App\Modules\IProduct\Models\IProduct;
use Illuminate\Support\Facades\Auth;

class UpdateIProductAction
{
    public static function execute(IProduct $IProduct, UpdateIProductDTO $updateIProductDTO)
    {
        $IProduct->update($updateIProductDTO->toArray());
        return Helper::createSuccessResponse(['IProduct' => $IProduct], 'Updated Successfully');
    }

}
