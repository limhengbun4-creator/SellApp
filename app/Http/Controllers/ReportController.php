<?php

namespace App\Http\Controllers;

use App\Data\StaffData;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Show summary reports: staff totals by department and by status.
     */
    public function index(): View
    {
        $allStaff = StaffData::all();
        $stats = StaffData::stats($allStaff);
        $departmentSummary = StaffData::departmentSummary($allStaff);

        $statusSummary = [
            [
                'label' => 'Active',
                'count' => $stats['active'],
                'percent' => $stats['active_percent'],
                'color' => 'success',
                'hex' => '#10b981',
                'icon' => 'bi-check-circle-fill',
            ],
            [
                'label' => 'On Leave',
                'count' => $stats['on_leave'],
                'percent' => $stats['on_leave_percent'],
                'color' => 'warning',
                'hex' => '#f59e0b',
                'icon' => 'bi-calendar-minus-fill',
            ],
            [
                'label' => 'Inactive',
                'count' => $stats['inactive'],
                'percent' => $stats['inactive_percent'],
                'color' => 'danger',
                'hex' => '#ef4444',
                'icon' => 'bi-x-circle-fill',
            ],
        ];

        // Find the largest department total so bar widths scale neatly.
        $maxDepartmentCount = 1;
        foreach ($departmentSummary as $dept) {
            if ($dept['total'] > $maxDepartmentCount) {
                $maxDepartmentCount = $dept['total'];
            }
        }

        return view('reports.index', [
            'pageTitle' => 'Reports',
            'greeting' => StaffData::greeting(),
            'stats' => $stats,
            'departmentSummary' => $departmentSummary,
            'statusSummary' => $statusSummary,
            'maxDepartmentCount' => $maxDepartmentCount,
        ]);
    }
}
