<?php

namespace App\Http\Middleware;


use App\Models\SystemSettings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;


class CheckMaintenance
{
    public function handle(Request $request, Closure $next)
    {

        $isMaintenance =  SystemSettings::where('id',1)->first()->enabled;

       if ($isMaintenance) {

            $compte = $request->user();

           if ($request->is('api/v1/login')){ //1. tt peut fait login
               return $next($request);
           }

           $compte = $request->user();  //2. check role
           if (! $compte) {        //or get compte id from bearer token
               if ($token = $request->bearerToken()) {
                   if ($access = PersonalAccessToken::findToken($token)) {
                       $compte = $access->tokenable; // <-- Compte model (object)
                   }
               }
           }


           if ($compte && $compte->role === 'admin') {
               return $next($request);
           }



            if ($request->expectsJson() || $request->is('api/*')) {  // pour react
                return response()
                    ->json(['status' => 'maintenance', 'message' => 'Mode de maintenance ON'], 503)
                    ->header('Retry-After', 60);
            }
        }

        return $next($request);
    }
}
