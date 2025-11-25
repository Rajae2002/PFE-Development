<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Imports\PersonnesImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    /**
     * POST /api/v1/import/personnes
     * Expects a multipart/form-data upload: 'file' => .xlsx
     */
    public function importPersonnes(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        // This will read the sheet and run model() for each row
        Excel::import(new PersonnesImport, $request->file('file'));

        return response()->json(['message' => 'Import successful']);
    }
}

