<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\InstallationFees;
use Illuminate\View\View;

/** Admin → Installation fees: the installation fee of each complete package, from one rule (staff only). */
class InstallationFeeController extends Controller
{
    public function index(): View
    {
        return view('admin.installation-fees.index', InstallationFees::data());
    }
}
