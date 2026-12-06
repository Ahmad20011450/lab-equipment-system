<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $usable = Device::where('status', Device::OK)->sum('quantity');

        $usableLoaned = Loan::active()
            ->whereHas('device', fn ($query) => $query->where('status', Device::OK))
            ->sum('quantity');

        return view('dashboard', [
            'total' => Device::sum('quantity'),
            'available' => $usable - $usableLoaned,
            'loaned' => Loan::active()->sum('quantity'),
            'repair' => Device::where('status', Device::REPAIR)->sum('quantity'),
            'overdue' => Loan::active()
                ->with('device')
                ->orderBy('due_date')
                ->get(),
        ]);
    }
}
