<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Cache::remember('api:categories', 300, function () {
            return Category::select(['id', 'name', 'slug', 'icon'])
                ->withCount('products')
                ->get();
        });

        return response()->json($categories);
    }
}
