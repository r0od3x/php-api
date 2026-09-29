<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientSearchRequest;
use App\Services\ClientService;

class ClientController extends Controller
{
    public function __construct(private readonly ClientService $clients)
    {
    }

    public function search(ClientSearchRequest $request)
    {
        return response()->json(
            $this->clients->search(
                $request->sites(),
                $request->input('email'),
                $request->input('key'),
            )
        );
    }
}
