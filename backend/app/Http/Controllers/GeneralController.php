<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\SystemSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GeneralController extends Controller
{
    public function maintenanceManager(){

        $setting = SystemSettings::find(1);
        $setting->enabled = !$setting->enabled;
        $setting->save();


        return redirect()->back();


    }
}
