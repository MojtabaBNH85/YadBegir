<?php

namespace App\Http\Controllers;

use App\Core\Http\Response\ApiResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $code = 200
    )
    {
        return ApiResponse::success($data, $message , $code);
    }

    protected function error(
        mixed $data = null,
        string $message = 'Error',
        int $code = 400
    ){
        return ApiResponse::error($data, $message , $code);
    }
}
