<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CodPoint;
use Illuminate\Support\Facades\Cache;

class CodPointController extends Controller
{
    public function index()
    {
        $points = Cache::remember('api:cod_points', 600, function () {
            return CodPoint::where('is_active', true)->get();
        });

        return response()->json($points);
    }
}
