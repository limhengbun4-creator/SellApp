@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="row g-4">
        <!-- Staff Totals by Status -->
        <div class="col-12 col-xl-4">
            <div class="app-card p-3 p-md-4 h-100">
                <h3 class="h6 fw-bold mb-1">Staff by Status</h3>
                <small class="text-muted d-block mb-4">Calculated dynamically from {{ $stats['total'] }} records</small>

                @foreach ($statusSummary as $item)
                    <div class="p-3 rounded-3 bg-light mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold text-{{ $item['color'] }}">
                                <i class="bi {{ $item['icon'] }} me-2"></i>{{ $item['label'] }}
                            </span>
                            <span class="fw-bold fs-5">{{ $item['count'] }}</span>
                        </div>
                        <div class="progress mb-1">
                            <div class="progress-bar bg-{{ $item['color'] }}" role="progressbar"
                                 style="width: {{ $item['percent'] }}%;"
                                 aria-valuenow="{{ $item['percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="small text-muted">{{ $item['percent'] }}% of total workforce</div>
                    </div>
                @endforeach

                <div class="border-top pt-3 mt-3 d-flex justify-content-between align-items-center">
                    <span class="fw-semibold text-muted">Grand Total</span>
                    <span class="fw-bold fs-5 text-dark">{{ $stats['total'] }}</span>
                </div>
            </div>
        </div>

        <!-- Staff Totals by Department -->
        <div class="col-12 col-xl-8">
            <div class="app-card p-3 p-md-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h3 class="h6 fw-bold mb-0">Staff by Department</h3>
                        <small class="text-muted">{{ $stats['departments'] }} departments ranked in workforce report</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary px-3 py-2">
                        Total: {{ $stats['total'] }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table staff-table mb-0">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th class="text-center">Active</th>
                                <th class="text-center">On Leave</th>
                                <th class="text-center">Inactive</th>
                                <th class="text-end">Total</th>
                                <th style="width: 180px;">Distribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($departmentSummary as $dept)
                                @php
                                    $barWidth = round(($dept['total'] / $maxDepartmentCount) * 100, 1);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: {{ $dept['color'] }};"></span>
                                            <span class="fw-semibold">{{ $dept['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center text-success fw-medium">{{ $dept['active'] }}</td>
                                    <td class="text-center text-warning fw-medium">{{ $dept['on_leave'] }}</td>
                                    <td class="text-center text-danger fw-medium">{{ $dept['inactive'] }}</td>
                                    <td class="text-end fw-bold">{{ $dept['total'] }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1">
                                                <div class="progress-bar" role="progressbar"
                                                     style="width: {{ $barWidth }}%; background-color: {{ $dept['color'] }};"></div>
                                            </div>
                                            <span class="small text-muted" style="width: 42px;">{{ $dept['percent'] }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td>Total ({{ $stats['departments'] }} Departments)</td>
                                <td class="text-center text-success">{{ $stats['active'] }}</td>
                                <td class="text-center text-warning">{{ $stats['on_leave'] }}</td>
                                <td class="text-center text-danger">{{ $stats['inactive'] }}</td>
                                <td class="text-end">{{ $stats['total'] }}</td>
                                <td>100%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
