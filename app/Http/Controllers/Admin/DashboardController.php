<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with analytics overview.
     */
    public function index(): View
    {
        $stats = [
            'totalPatients'      => User::where('role', UserRole::Patient)->count(),
            'totalDoctors'       => User::where('role', UserRole::Doctor)->count(),
            'totalMedicines'     => Medicine::count(),
            'totalOrders'        => Order::count(),
            'recentAppointments' => Appointment::with(['patient', 'doctor'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentOrders'       => Order::with('patient')
                ->latest()
                ->limit(5)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
