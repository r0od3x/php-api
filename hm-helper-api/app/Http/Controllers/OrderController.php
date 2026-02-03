<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderSearchRequest;
use App\Services\OrderMockService;

class OrderController extends Controller
{
    public function search(OrderSearchRequest $request)
    {
        return response()->json(
            OrderMockService::search(
                $request->input('sites', []),
                $request->only(['email', 'key', 'order_ref'])
            )
        );
    }
}
