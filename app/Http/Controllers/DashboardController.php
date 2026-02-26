<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
class DashboardController extends Controller
{
 public function index()
{
    $team =User::where('company_id', auth()->user()->company_id)->paginate(3);

    $company =Company::paginate(3);

    return view('dashboard', compact('team','company'));
}

}
