<?php

namespace App\Http\Controllers;

use App\Models\ApiRecord;
use Illuminate\Http\JsonResponse;

class ApiRecordController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            ApiRecord::query()
                ->latest('fetched_at')
                ->get([
                    'id',
                    'source',
                    'external_id',
                    'type',
                    'setup',
                    'punchline',
                    'payload',
                    'fetched_at',
                    'created_at',
                ]),
        );
    }
}
