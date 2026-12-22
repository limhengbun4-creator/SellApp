<?php

namespace App\Http\Controllers;

use App\Data\StaffData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Show staff grouped by attendance status (Active, On Leave, Inactive).
     */
    public function index(Request $request): View
    {
        $allStaff = StaffData::all();
        $stats = StaffData::stats($allStaff);

        // Group staff by status dynamically.
        $grouped = [
            'Active' => [],
            'On Leave' => [],
            'Inactive' => [],
        ];

        foreach ($allStaff as $member) {
            $status = $member['status'];
            if (isset($grouped[$status])) {
                $grouped[$status][] = $member;
            }
        }

        // Paginate the Active group so the page stays fast and easy to browse.
        $activeTab = $request->query('tab', 'on-leave');
        if (! in_array($activeTab, ['active', 'on-leave', 'inactive'], true)) {
            $activeTab = 'on-leave';
        }

        $activeStaff = StaffData::paginate($grouped['Active'], 10, 'active_page')
            ->appends(['tab' => 'active']);
        $onLeaveStaff = StaffData::paginate($grouped['On Leave'], 10, 'leave_page')
            ->appends(['tab' => 'on-leave']);
        $inactiveStaff = StaffData::paginate($grouped['Inactive'], 10, 'inactive_page')
            ->appends(['tab' => 'inactive']);

        return view('attendance.index', [
            'pageTitle' => 'Attendance',
            'greeting' => StaffData::greeting(),
            'stats' => $stats,
            'activeTab' => $activeTab,
            'activeStaff' => $activeStaff,
            'onLeaveStaff' => $onLeaveStaff,
            'inactiveStaff' => $inactiveStaff,
        ]);
    }
}
