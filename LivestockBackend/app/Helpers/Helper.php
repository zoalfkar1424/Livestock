<?php // Code within app\Helpers\Helper.php
namespace App\Helpers;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class Helper
{
    public static function createSuccessResponse($data = [], $msg = "", $code = 0, $success = true, $status = 200)
    {
        $response = ['success' => $success, 'message' => $msg, 'status' => $status, 'code' => $code];
        if ($data) {
            $response['data'] = $data;
        }
        return $response;
    }

    public static function createDt($query, Request $request, Closure $callback, $addColumns = [], $editColumns = [])
    {
        $data = null;
        try {
            $query2 = clone $query;

            $request['start'] = ((int)$request['page'] - 1) * (int)$request['limit'];
            $request['length'] = (int)$request['limit'];

            $data = self::fetchDatatable($query, $request, $callback, $addColumns, $editColumns);

            if (count($data->getData()->data) == 0 && (int)$request['page'] != 1) {
                // Page is empty and it's not the first page
                // Reset request to fetch the first page
                $request->merge([
                    'start' => 0,
                    'page' => 1
                ]);

                // Fetch data again for the first page
                $data = self::fetchDatatable($query2, $request, $callback, $addColumns, $editColumns);
            }
            return self::createSuccessDTResponse($data, '');
        } catch (\Exception $e) {
            return self::createFailResponse($data, $e->getMessage());
        }
    }

    private static function fetchDatatable($query, Request $request, Closure $callback, $addColumns = [], $editedColumns = [])
    {
        $data = Datatables::of($query)
            ->filter($callback);
        if (count($addColumns) > 0) {
            foreach ($addColumns as $addColumn) {
                $data->addColumn($addColumn["name"], $addColumn['callback']);
            }
        }
        return $data->toJson();
    }

    public static function createSuccessDTResponse($data = [], $msg = "", $code = 0)
    {
        $response = ['success' => true, 'message' => $msg, 'status' => 200, 'code' => $code];
        $finalData = [];
        $finalData['list'] = $data->original['data'];
        //dd($data);
        $finalData['pagination'] = [
            'current_page' => (int)$data->original['input']['page'],
            'limit' => (int)$data->original['input']['limit'],
            'total' => (int)$data->original['recordsFiltered'],
            'total_pages' => ceil($data->original['recordsFiltered'] / $data->original['input']['limit'])
        ];

        if ($data) {
            $response['data'] = $finalData;
        }
        return $response;
    }

    public static function createFailResponse($data = [], $msg = "", $code = 0, $status = 500)
    {
        $response = ['success' => false, 'message' => $msg, 'data' => $data, 'code' => $code, 'status' => $status];
        return $response;
    }

    public static function createResponse($tempResponse)
    {
        $response = [
            'success' => $tempResponse['success'] ?? true,
            'data' => $tempResponse['data'] ?? null,
            'message' => $tempResponse['message'] ?? '',
            'status' => $tempResponse['status'] ?? 200,
            'code' => $tempResponse['code'] ?? 0
        ];
        return $response;
    }

    public static function response($tempResponse)
    {
        $response = [
            'success' => $tempResponse['success'] ?? true,
            'data' => $tempResponse['data'] ?? null,
            'message' => $tempResponse['message'] ?? '',
            'status' => $tempResponse['status'] ?? 200,
            'code' => $tempResponse['code'] ?? 0
        ];
        return response()->json($response, $response['status']);
    }


    public static function generateKey($prefix)
    {
        $uniqueCode = bin2hex(random_bytes(8)); // Generate a unique code
        return $prefix . '-' . $uniqueCode; // Return the key in the format "{prefix}-{UniqueCode}"
    }
}
