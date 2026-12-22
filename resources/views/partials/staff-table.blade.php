<!-- Reusable Staff Table Partial -->
<div class="table-responsive">
    <table class="table staff-table mb-0">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Staff ID</th>
                <th>Department</th>
                <th>Position</th>
                <th>Join Date</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($staff as $member)
                @php
                    $statusClass = match ($member['status']) {
                        'Active' => 'status-active',
                        'On Leave' => 'status-on-leave',
                        default => 'status-inactive',
                    };
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-circle" style="background-color: {{ $member['avatar_color'] }};">
                                {{ \App\Data\StaffData::initials($member['name']) }}
                            </span>
                            <div>
                                <div class="fw-semibold text-dark">{{ $member['name'] }}</div>
                                <div class="text-muted small">{{ $member['email'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border fw-medium">{{ $member['staff_id'] }}</span>
                    </td>
                    <td>{{ $member['department'] }}</td>
                    <td>{{ $member['position'] }}</td>
                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($member['join_date'])->format('M d, Y') }}</td>
                    <td>
                        <span class="status-badge {{ $statusClass }}">{{ $member['status'] }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('staff.show', $member['id']) }}" class="btn btn-sm btn-outline-primary rounded-2" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('staff.edit', $member['id']) }}" class="btn btn-sm btn-outline-secondary rounded-2" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('staff.destroy', $member['id']) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete {{ addslashes($member['name']) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-search fs-3 d-block mb-2 opacity-50"></i>
                        No staff members matched your search or filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($staff->hasPages())
    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 pt-3 mt-2 border-top">
        <div class="text-muted small">
            Showing {{ $staff->firstItem() }} to {{ $staff->lastItem() }} of {{ $staff->total() }} staff members
        </div>
        <div>
            {{ $staff->links() }}
        </div>
    </div>
@endif
