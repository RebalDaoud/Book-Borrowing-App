<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function getUserReport(Request $request) {
        $user = $request->user();
        if($user->isAdmin() || $user->isSuperAdmin()) {
            return redirect("/api/reports/admins");
        }
    }
}
