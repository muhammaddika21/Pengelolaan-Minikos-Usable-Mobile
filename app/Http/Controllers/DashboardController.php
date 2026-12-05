<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', Room::STATUS_OCCUPIED)->count();
        $availableRooms = Room::where('status', Room::STATUS_AVAILABLE)->count();

        return view('dashboard', compact(
            'totalRooms',
            'occupiedRooms',
            'availableRooms'
        ));
    }
}
