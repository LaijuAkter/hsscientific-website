<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Auth;

use Session;
use Carbon\Carbon;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Input;

class DashboardController extends Controller
{
    public function dashboard()
    {
        try {
            return view('backend.pages.dashboard');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to load the Dashboard. Please try again later.');
        }
    }
}
