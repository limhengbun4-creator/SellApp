<?php

namespace App\Http\Controllers;

use App\Data\StaffData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the main dashboard with summary cards, staff directory table,
     * and attendance summary.
     */
    public function index(Request $request): View
    {
        $allStaff = StaffData::all();
        $stats = StaffData::stats($allStaff);
        $departments = StaffData::departments();
        $statuses = StaffData::statuses();
        $greeting = StaffData::greeting();

        // Read search and filter inputs from the URL query string.
        $search = $request->query('search', '');
        $selectedDepartment = $request->query('department', '');
        $selectedStatus = $request->query('status', '');

        $filteredStaff = StaffData::filter($allStaff, $search, $selectedDepartment, $selectedStatus);

        // Paginate 10 records per page and keep query string on page links.
        $staff = StaffData::paginate($filteredStaff, 10)->withQueryString();

        return view('dashboard', [
            'pageTitle' => 'Dashboard',
            'greeting' => $greeting,
            'stats' => $stats,
            'departments' => $departments,
            'statuses' => $statuses,
            'staff' => $staff,
            'search' => $search,
            'selectedDepartment' => $selectedDepartment,
            'selectedStatus' => $selectedStatus,
        ]);
    }
}
