<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function adminDashboard()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $totalWorkHours = WorkHour::sum('hours');
        $recentWorkHours = WorkHour::with(['user', 'addedBy'])
                                    ->orderBy('created_at', 'desc')
                                    ->limit(10)
                                    ->get();

        return view('dashboards.admin', compact('totalUsers', 'activeUsers', 'totalWorkHours', 'recentWorkHours'));
    }

    /**
     * Display manager dashboard
     */
    public function managerDashboard()
    {
        $employees = User::where('role', 'employee')
                        ->where('is_active', true)
                        ->withCount('workHours')
                        ->get();
        
        $recentWorkHours = WorkHour::with(['user', 'addedBy'])
                                    ->orderBy('created_at', 'desc')
                                    ->limit(10)
                                    ->get();

        $monthlyTotal = WorkHour::whereYear('work_date', now()->year)
                                ->whereMonth('work_date', now()->month)
                                ->sum('hours');

        return view('dashboards.manager', compact('employees', 'recentWorkHours', 'monthlyTotal'));
    }

    /**
     * Display employee dashboard
     */
    public function employeeDashboard()
    {
        $user = Auth::user();
        
        $myWorkHours = WorkHour::where('user_id', $user->id)
                              ->with(['addedBy', 'comments'])
                              ->orderBy('work_date', 'desc')
                              ->limit(10)
                              ->get();

        $monthlyTotal = WorkHour::where('user_id', $user->id)
                                ->whereYear('work_date', now()->year)
                                ->whereMonth('work_date', now()->month)
                                ->sum('hours');

        $totalHours = WorkHour::where('user_id', $user->id)->sum('hours');

        return view('dashboards.employee', compact('myWorkHours', 'monthlyTotal', 'totalHours'));
    }
}
