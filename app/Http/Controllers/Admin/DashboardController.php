<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Event;
use App\Models\Pqrs;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_documents' => Document::query()->count(),
            'total_events' => Event::query()->count(),
            'total_pqrs' => Pqrs::query()->count(),
        ]);
    }
}
