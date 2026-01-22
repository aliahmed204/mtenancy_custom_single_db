<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $users = User::myTenant()->get();

        return view('dashboard', get_defined_vars());
    }
}
