<?php

namespace App\Http\Controllers\Api;
use  App\Http\Controllers\Controller;

use App\Models\Pack;

class PackController extends Controller
{
    /**
     * return all packs
     * keep in mind just 3 packs cus the frontend handle just 3
     */
    public function index()
    {
        $packs = Pack::all();
        return response()->json($packs);
    }
}
