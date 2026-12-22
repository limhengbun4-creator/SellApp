<?php

namespace App\Http\Controllers;

use App\Data\StaffData;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Show all 12 departments with their dynamically calculated staff counts.
     */
    public function index(): View
    {
        $allStaff = StaffData::all();
        $stats = StaffData::stats($allStaff);
        $departments = StaffData::departmentSummary($allStaff);

        return view('departments.index', [
            'pageTitle' => 'Departments',
            'greeting' => StaffData::greeting(),
            'stats' => $stats,
            'departments' => $departments,
        ]);
    }
}
