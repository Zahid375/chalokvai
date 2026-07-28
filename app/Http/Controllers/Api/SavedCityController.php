<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SavedCity;

class SavedCityController extends Controller
{
    /**
     * Return list of saved cities with bbox and minimal metadata for client-side use.
     */
    public function index(Request $request)
    {
        $cities = SavedCity::orderBy('name')->get(['id', 'name', 'bbox']);
        return response()->json($cities);
    }
}


