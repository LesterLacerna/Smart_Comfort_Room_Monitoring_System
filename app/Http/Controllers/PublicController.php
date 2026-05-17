<?php

namespace App\Http\Controllers;

use App\Models\CRLog;

class PublicController extends Controller
{
    public function parkMap()
    {
        return view('public.park-map');
    }

    public function crStatus()
    {
        $cr1 = CRLog::where('cr_number', 'CR1')->latest('logged_at')->first();
        $cr2 = CRLog::where('cr_number', 'CR2')->latest('logged_at')->first();

        return response()->json([
            'CR1' => $cr1 ? $cr1->status : 'AVAILABLE',
            'CR2' => $cr2 ? $cr2->status : 'AVAILABLE',
        ]);
    }
}