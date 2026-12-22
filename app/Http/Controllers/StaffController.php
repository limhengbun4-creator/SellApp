<?php

namespace App\Http\Controllers;

use App\Data\StaffData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    /**
     * Show the full staff directory with search, filters, and pagination.
     */
    public function index(Request $request): View
    {
        $allStaff = StaffData::all();
        $stats = StaffData::stats($allStaff);
        $departments = StaffData::departments();
        $statuses = StaffData::statuses();
        $greeting = StaffData::greeting();

        $search = $request->query('search', '');
        $selectedDepartment = $request->query('department', '');
        $selectedStatus = $request->query('status', '');

        $filteredStaff = StaffData::filter($allStaff, $search, $selectedDepartment, $selectedStatus);
        $staff = StaffData::paginate($filteredStaff, 10)->withQueryString();

        return view('staff.index', [
            'pageTitle' => 'Staff Directory',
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

    /**
     * Show the form to add a new staff member.
     */
    public function create(): View
    {
        return view('staff.create', [
            'pageTitle' => 'Add Staff Member',
            'greeting' => StaffData::greeting(),
            'departments' => StaffData::departments(),
            'statuses' => StaffData::statuses(),
            'suggestedStaffId' => StaffData::nextStaffId(),
        ]);
    }

    /**
     * Validate and save a newly added staff member into the session.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStaff($request);
        $created = StaffData::create($validated);

        return redirect()
            ->route('staff.show', $created['id'])
            ->with('success', "Staff member {$created['name']} ({$created['staff_id']}) has been added.");
    }

    /**
     * View details of a single staff member.
     */
    public function show(int $id): View
    {
        $member = StaffData::find($id);
        abort_if($member === null, 404, 'Staff member not found.');

        return view('staff.show', [
            'pageTitle' => 'Staff Details',
            'greeting' => StaffData::greeting(),
            'member' => $member,
        ]);
    }

    /**
     * Show the form to edit an existing staff member.
     */
    public function edit(int $id): View
    {
        $member = StaffData::find($id);
        abort_if($member === null, 404, 'Staff member not found.');

        return view('staff.edit', [
            'pageTitle' => 'Edit Staff Member',
            'greeting' => StaffData::greeting(),
            'member' => $member,
            'departments' => StaffData::departments(),
            'statuses' => StaffData::statuses(),
        ]);
    }

    /**
     * Validate and update a staff member in the session.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $existing = StaffData::find($id);
        abort_if($existing === null, 404, 'Staff member not found.');

        $validated = $this->validateStaff($request, $id);
        $updated = StaffData::update($id, $validated);

        return redirect()
            ->route('staff.show', $updated['id'])
            ->with('success', "Staff member {$updated['name']} has been updated.");
    }

    /**
     * Delete a staff member from the session.
     */
    public function destroy(int $id): RedirectResponse
    {
        $existing = StaffData::find($id);
        abort_if($existing === null, 404, 'Staff member not found.');

        StaffData::delete($id);

        return redirect()
            ->route('staff.index')
            ->with('success', "Staff member {$existing['name']} ({$existing['staff_id']}) has been removed.");
    }

    /**
     * Shared validation rules for adding and editing staff members.
     */
    private function validateStaff(Request $request, ?int $ignoreId = null): array
    {
        $allStaff = StaffData::all();

        return $request->validate([
            'staff_id' => [
                'required',
                'string',
                'max:20',
                function (string $attribute, mixed $value, \Closure $fail) use ($allStaff, $ignoreId) {
                    foreach ($allStaff as $member) {
                        if ((int) $member['id'] === $ignoreId) {
                            continue;
                        }
                        if (strcasecmp($member['staff_id'], trim((string) $value)) === 0) {
                            $fail('This Staff ID is already in use.');
                            return;
                        }
                    }
                },
            ],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:120',
                function (string $attribute, mixed $value, \Closure $fail) use ($allStaff, $ignoreId) {
                    foreach ($allStaff as $member) {
                        if ((int) $member['id'] === $ignoreId) {
                            continue;
                        }
                        if (strcasecmp($member['email'], trim((string) $value)) === 0) {
                            $fail('This email address is already in use.');
                            return;
                        }
                    }
                },
            ],
            'department' => ['required', Rule::in(StaffData::departments())],
            'position' => ['required', 'string', 'min:2', 'max:100'],
            'join_date' => ['required', 'date'],
            'status' => ['required', Rule::in(StaffData::statuses())],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:200'],
        ]);
    }
}
