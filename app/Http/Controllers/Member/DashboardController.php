<?php

namespace App\Http\Controllers\Member;

use App\Models\Tutorial;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $tutorials = Tutorial::where('status', 1)->orderBy('order', 'ASC')->get();

        return view('member.dashboard', compact(
            'tutorials'
        ));
    }
}
