<?php

namespace App\Data;

use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Session;

/**
 * Pure PHP sample data and session storage helper.
 * No database is used: 333 sample staff are generated in code,
 * and added, edited, or deleted records are saved in the session.
 */
class StaffData
{
    /**
     * Session keys used to persist changes without a database.
     */
    private const SESSION_ADDED = 'staff_added';
    private const SESSION_UPDATED = 'staff_updated';
    private const SESSION_DELETED = 'staff_deleted';

    /**
     * 12 departments with their sample staff counts (total = 333),
     * positions, icon class, badge color, and short description.
     */
    public static function departmentMeta(): array
    {
        return [
            'Engineering' => [
                'count' => 52,
                'icon' => 'bi-code-slash',
                'color' => '#6366f1',
                'description' => 'Software development, architecture, QA, and platform engineering.',
                'positions' => ['Software Engineer', 'Senior Engineer', 'Backend Developer', 'Frontend Developer', 'QA Engineer'],
            ],
            'Sales' => [
                'count' => 40,
                'icon' => 'bi-graph-up-arrow',
                'color' => '#0ea5e9',
                'description' => 'Client acquisition, enterprise accounts, and revenue growth.',
                'positions' => ['Sales Executive', 'Account Manager', 'Business Developer', 'Sales Lead'],
            ],
            'Marketing' => [
                'count' => 32,
                'icon' => 'bi-megaphone',
                'color' => '#ec4899',
                'description' => 'Brand strategy, digital campaigns, content, and analytics.',
                'positions' => ['Marketing Specialist', 'Content Strategist', 'SEO Analyst', 'Brand Manager'],
            ],
            'Human Resources' => [
                'count' => 22,
                'icon' => 'bi-people',
                'color' => '#8b5cf6',
                'description' => 'Recruitment, onboarding, culture, and employee welfare.',
                'positions' => ['HR Officer', 'Talent Recruiter', 'HR Generalist', 'People Partner'],
            ],
            'Finance' => [
                'count' => 28,
                'icon' => 'bi-wallet2',
                'color' => '#10b981',
                'description' => 'Accounting, payroll, budgeting, and financial reporting.',
                'positions' => ['Accountant', 'Financial Analyst', 'Payroll Specialist', 'Auditor'],
            ],
            'Operations' => [
                'count' => 36,
                'icon' => 'bi-gear',
                'color' => '#f59e0b',
                'description' => 'Daily business operations, logistics, and process improvement.',
                'positions' => ['Operations Officer', 'Logistics Coordinator', 'Process Analyst', 'Ops Supervisor'],
            ],
            'Customer Support' => [
                'count' => 34,
                'icon' => 'bi-headset',
                'color' => '#14b8a6',
                'description' => 'Customer care, technical helpdesk, and satisfaction tracking.',
                'positions' => ['Support Specialist', 'Helpdesk Agent', 'Client Success Rep', 'Support Lead'],
            ],
            'Product' => [
                'count' => 20,
                'icon' => 'bi-box-seam',
                'color' => '#3b82f6',
                'description' => 'Product roadmap, discovery research, and feature delivery.',
                'positions' => ['Product Manager', 'Product Owner', 'Business Analyst', 'Product Analyst'],
            ],
            'Design' => [
                'count' => 18,
                'icon' => 'bi-palette',
                'color' => '#a855f7',
                'description' => 'UI/UX design, brand visuals, and interactive prototyping.',
                'positions' => ['UI/UX Designer', 'Graphic Designer', 'Product Designer', 'Design Lead'],
            ],
            'Legal' => [
                'count' => 12,
                'icon' => 'bi-shield-check',
                'color' => '#64748b',
                'description' => 'Contracts, regulatory compliance, and corporate governance.',
                'positions' => ['Legal Counsel', 'Compliance Officer', 'Contract Specialist'],
            ],
            'IT Support' => [
                'count' => 24,
                'icon' => 'bi-pc-display',
                'color' => '#06b6d4',
                'description' => 'Hardware, networks, cloud access, and security operations.',
                'positions' => ['IT Technician', 'System Administrator', 'Network Engineer', 'Security Analyst'],
            ],
            'Administration' => [
                'count' => 15,
                'icon' => 'bi-building',
                'color' => '#f97316',
                'description' => 'Office management, procurement, and executive assistance.',
                'positions' => ['Admin Officer', 'Office Coordinator', 'Executive Assistant', 'Receptionist'],
            ],
        ];
    }

    /**
     * List of department names.
     */
    public static function departments(): array
    {
        return array_keys(self::departmentMeta());
    }

    /**
     * Allowed staff attendance statuses.
     */
    public static function statuses(): array
    {
        return ['Active', 'On Leave', 'Inactive'];
    }

    /**
     * Greeting and formatted current date/time for Asia/Phnom_Penh.
     */
    public static function greeting(): array
    {
        $now = Carbon::now('Asia/Phnom_Penh');
        $hour = $now->hour;

        if ($hour >= 5 && $hour < 12) {
            $message = 'Good Morning';
        } elseif ($hour >= 12 && $hour < 17) {
            $message = 'Good Afternoon';
        } elseif ($hour >= 17 && $hour < 21) {
            $message = 'Good Evening';
        } else {
            $message = 'Good Night';
        }

        return [
            'message' => $message,
            'time' => $now->format('h:i A'),
            'date' => $now->format('l, M j, Y'),
        ];
    }

    /**
     * Generate the 333 deterministic sample staff records:
     * 321 Active, 12 On Leave (1 per department), 0 Inactive.
     */
    public static function baseStaff(): array
    {
        $firstNames = [
            'Sokha', 'Dara', 'Sreymom', 'Vicheka', 'Rattanak', 'Channary', 'Sopheak', 'Bopha',
            'Kosal', 'Maly', 'Narith', 'Piseth', 'Rachana', 'Samnang', 'Thida', 'Vannak',
            'Sreyneath', 'Bunthoeun', 'Chantha', 'Kimseng', 'Lina', 'Makara', 'Nita', 'Oudom',
            'Phea', 'Rithy', 'Sina', 'Tola', 'Vibol', 'Yana', 'David', 'Sophia',
            'Daniel', 'Emma', 'Michael', 'Olivia', 'James', 'Emily', 'Ethan', 'Hannah',
        ];

        $lastNames = [
            'Sok', 'Chan', 'Ly', 'Heng', 'Lim', 'Chea', 'Meas', 'Pich',
            'Keo', 'Chhorn', 'Touch', 'Mao', 'Nhem', 'Phon', 'Rath', 'Seng',
            'Tep', 'Um', 'Vong', 'Yim', 'Kim', 'Tan', 'Smith', 'Johnson',
            'Brown', 'Lee', 'Garcia', 'Miller', 'Wilson', 'Taylor',
        ];

        $avatarColors = [
            '#6366f1', '#8b5cf6', '#0ea5e9', '#10b981',
            '#f59e0b', '#ec4899', '#14b8a6', '#3b82f6',
        ];

        $addresses = [
            'Phnom Penh, Cambodia',
            'Siem Reap, Cambodia',
            'Battambang, Cambodia',
            'Sihanoukville, Cambodia',
            'Kandal, Cambodia',
            'Kampot, Cambodia',
        ];

        $staff = [];
        $id = 1;
        $firstCount = count($firstNames);
        $lastCount = count($lastNames);
        $colorCount = count($avatarColors);
        $addrCount = count($addresses);

        foreach (self::departmentMeta() as $department => $meta) {
            $positions = $meta['positions'];
            $positionCount = count($positions);

            for ($i = 0; $i < $meta['count']; $i++) {
                // Use coprime-style index offsets so names stay well varied.
                $first = $firstNames[($id * 7 + $i * 3) % $firstCount];
                $last = $lastNames[($id * 5 + $i * 11) % $lastCount];
                $fullName = $first . ' ' . $last;

                // Mark 1 staff member per department as On Leave (12 total).
                // Remaining 321 are Active, and 0 are Inactive.
                $status = ($i === 1) ? 'On Leave' : 'Active';

                // Deterministic join date spread across 2020-01 to 2026-11.
                $daysAgo = ($id * 17) % 2450;
                $joinDate = Carbon::create(2026, 12, 1)->subDays($daysAgo)->toDateString();

                $email = strtolower($first . '.' . $last . '.' . $id . '@company.test');
                $phone = sprintf('+855 %02d %03d %03d', 10 + ($id % 89), ($id * 37) % 900 + 100, ($id * 53) % 900 + 100);

                $staff[] = [
                    'id' => $id,
                    'staff_id' => sprintf('EMP-%04d', $id),
                    'name' => $fullName,
                    'email' => $email,
                    'department' => $department,
                    'position' => $positions[$i % $positionCount],
                    'join_date' => $joinDate,
                    'status' => $status,
                    'phone' => $phone,
                    'address' => $addresses[$id % $addrCount],
                    'avatar_color' => $avatarColors[$id % $colorCount],
                    'is_custom' => false,
                ];

                $id++;
            }
        }

        return $staff;
    }

    /**
     * Get all current staff by combining sample data with session changes.
     */
    public static function all(): array
    {
        $added = Session::get(self::SESSION_ADDED, []);
        $updated = Session::get(self::SESSION_UPDATED, []);
        $deleted = Session::get(self::SESSION_DELETED, []);

        $result = [];

        // Show newly added staff first (most recently added at the top).
        foreach (array_reverse($added) as $record) {
            $result[] = $record;
        }

        // Add base sample staff, skipping deleted IDs and applying edits.
        foreach (self::baseStaff() as $record) {
            $id = $record['id'];

            if (in_array($id, $deleted, true)) {
                continue;
            }

            if (isset($updated[$id])) {
                $result[] = $updated[$id];
            } else {
                $result[] = $record;
            }
        }

        return $result;
    }

    /**
     * Find a single staff member by numeric ID.
     */
    public static function find(int $id): ?array
    {
        foreach (self::all() as $record) {
            if ((int) $record['id'] === $id) {
                return $record;
            }
        }

        return null;
    }

    /**
     * Generate the next available numeric ID.
     */
    public static function nextId(): int
    {
        $max = 0;

        foreach (self::baseStaff() as $record) {
            if ($record['id'] > $max) {
                $max = $record['id'];
            }
        }

        foreach (Session::get(self::SESSION_ADDED, []) as $record) {
            if ($record['id'] > $max) {
                $max = $record['id'];
            }
        }

        return $max + 1;
    }

    /**
     * Generate the next suggested Staff ID string (e.g. EMP-0334).
     */
    public static function nextStaffId(): string
    {
        return sprintf('EMP-%04d', self::nextId());
    }

    /**
     * Save a newly added staff member into the session.
     */
    public static function create(array $data): array
    {
        $colors = ['#6366f1', '#8b5cf6', '#0ea5e9', '#10b981', '#f59e0b', '#ec4899'];
        $id = self::nextId();

        $record = [
            'id' => $id,
            'staff_id' => trim($data['staff_id']),
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'department' => $data['department'],
            'position' => trim($data['position']),
            'join_date' => $data['join_date'],
            'status' => $data['status'],
            'phone' => trim($data['phone'] ?? '') ?: 'N/A',
            'address' => trim($data['address'] ?? '') ?: 'Phnom Penh, Cambodia',
            'avatar_color' => $colors[$id % count($colors)],
            'is_custom' => true,
        ];

        $added = Session::get(self::SESSION_ADDED, []);
        $added[] = $record;
        Session::put(self::SESSION_ADDED, $added);

        return $record;
    }

    /**
     * Update an existing staff member (sample or session-added) in the session.
     */
    public static function update(int $id, array $data): ?array
    {
        $existing = self::find($id);

        if ($existing === null) {
            return null;
        }

        $updatedRecord = array_merge($existing, [
            'staff_id' => trim($data['staff_id']),
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'department' => $data['department'],
            'position' => trim($data['position']),
            'join_date' => $data['join_date'],
            'status' => $data['status'],
            'phone' => trim($data['phone'] ?? '') ?: 'N/A',
            'address' => trim($data['address'] ?? '') ?: 'Phnom Penh, Cambodia',
        ]);

        // If this record was newly added, update it inside staff_added.
        if (! empty($existing['is_custom'])) {
            $added = Session::get(self::SESSION_ADDED, []);
            foreach ($added as $index => $item) {
                if ((int) $item['id'] === $id) {
                    $added[$index] = $updatedRecord;
                    break;
                }
            }
            Session::put(self::SESSION_ADDED, $added);
        } else {
            // Otherwise store an override for the sample record in staff_updated.
            $updated = Session::get(self::SESSION_UPDATED, []);
            $updated[$id] = $updatedRecord;
            Session::put(self::SESSION_UPDATED, $updated);
        }

        return $updatedRecord;
    }

    /**
     * Delete a staff member (sample or session-added) using session storage.
     */
    public static function delete(int $id): bool
    {
        $existing = self::find($id);

        if ($existing === null) {
            return false;
        }

        if (! empty($existing['is_custom'])) {
            $added = array_values(array_filter(
                Session::get(self::SESSION_ADDED, []),
                fn (array $item) => (int) $item['id'] !== $id
            ));
            Session::put(self::SESSION_ADDED, $added);
        } else {
            $deleted = Session::get(self::SESSION_DELETED, []);
            if (! in_array($id, $deleted, true)) {
                $deleted[] = $id;
            }
            Session::put(self::SESSION_DELETED, $deleted);

            $updated = Session::get(self::SESSION_UPDATED, []);
            unset($updated[$id]);
            Session::put(self::SESSION_UPDATED, $updated);
        }

        return true;
    }

    /**
     * Filter staff array by search text (name, email, staff ID), department, and status.
     */
    public static function filter(array $staff, ?string $search, ?string $department, ?string $status): array
    {
        $search = trim((string) $search);
        $department = trim((string) $department);
        $status = trim((string) $status);

        $filtered = array_filter($staff, function (array $member) use ($search, $department, $status) {
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $matchesSearch = str_contains(mb_strtolower($member['name']), $needle)
                    || str_contains(mb_strtolower($member['email']), $needle)
                    || str_contains(mb_strtolower($member['staff_id']), $needle);

                if (! $matchesSearch) {
                    return false;
                }
            }

            if ($department !== '' && $member['department'] !== $department) {
                return false;
            }

            if ($status !== '' && $member['status'] !== $status) {
                return false;
            }

            return true;
        });

        return array_values($filtered);
    }

    /**
     * Paginate a plain PHP array with Laravel's LengthAwarePaginator.
     */
    public static function paginate(array $items, int $perPage = 10, string $pageName = 'page'): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage($pageName);
        $total = count($items);
        $slice = array_slice($items, ($currentPage - 1) * $perPage, $perPage);

        return new LengthAwarePaginator(
            $slice,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => $pageName,
            ]
        );
    }

    /**
     * Calculate all summary statistics dynamically from the staff list.
     */
    public static function stats(array $staff): array
    {
        $total = count($staff);
        $active = 0;
        $onLeave = 0;
        $inactive = 0;

        foreach ($staff as $member) {
            if ($member['status'] === 'Active') {
                $active++;
            } elseif ($member['status'] === 'On Leave') {
                $onLeave++;
            } elseif ($member['status'] === 'Inactive') {
                $inactive++;
            }
        }

        // Count unique departments defined in our system.
        $departmentsCount = count(self::departments());

        return [
            'total' => $total,
            'active' => $active,
            'on_leave' => $onLeave,
            'inactive' => $inactive,
            'departments' => $departmentsCount,
            'active_percent' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
            'on_leave_percent' => $total > 0 ? round(($onLeave / $total) * 100, 1) : 0,
            'inactive_percent' => $total > 0 ? round(($inactive / $total) * 100, 1) : 0,
        ];
    }

    /**
     * Calculate staff totals and status breakdown for every department.
     */
    public static function departmentSummary(array $staff): array
    {
        $meta = self::departmentMeta();
        $totalStaff = count($staff);
        $summary = [];

        foreach ($meta as $name => $info) {
            $summary[$name] = [
                'name' => $name,
                'icon' => $info['icon'],
                'color' => $info['color'],
                'description' => $info['description'],
                'total' => 0,
                'active' => 0,
                'on_leave' => 0,
                'inactive' => 0,
                'percent' => 0,
            ];
        }

        foreach ($staff as $member) {
            $dept = $member['department'];
            if (! isset($summary[$dept])) {
                continue;
            }

            $summary[$dept]['total']++;

            if ($member['status'] === 'Active') {
                $summary[$dept]['active']++;
            } elseif ($member['status'] === 'On Leave') {
                $summary[$dept]['on_leave']++;
            } elseif ($member['status'] === 'Inactive') {
                $summary[$dept]['inactive']++;
            }
        }

        foreach ($summary as $name => $row) {
            $summary[$name]['percent'] = $totalStaff > 0
                ? round(($row['total'] / $totalStaff) * 100, 1)
                : 0;
        }

        return array_values($summary);
    }

    /**
     * Get 1-2 uppercase initials from a full name for the avatar circle.
     */
    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $initials = '';

        foreach (array_slice($parts ?: [], 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'U';
    }
}
