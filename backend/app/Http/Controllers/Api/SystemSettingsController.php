<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SystemSettings;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class SystemSettingsController extends Controller
{
    public function status(): JsonResponse
    {
        $enabled = (bool) optional(SystemSettings::find(1))->enabled;
        return response()->json(['enabled' => $enabled]);
    }

    public function toggle(): JsonResponse
    {
        $row = SystemSettings::firstOrCreate(['id' => 1], ['enabled' => false]);
        $row->enabled = !$row->enabled;
        $row->save();

        return response()->json([
            'enabled' => (bool) $row->enabled,
            'message' => $row->enabled ? 'Maintenance activé' : 'Maintenance désactivé'
        ]);
    }

}
