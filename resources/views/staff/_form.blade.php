<!-- Shared Form Fields for Creating and Editing Staff -->
<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="staff_id" class="form-label fw-semibold small">Staff ID <span class="text-danger">*</span></label>
        <input type="text" id="staff_id" name="staff_id"
               value="{{ old('staff_id', $member['staff_id'] ?? $suggestedStaffId ?? '') }}"
               class="form-control @error('staff_id') is-invalid @enderror"
               placeholder="e.g. EMP-0334" required>
        @error('staff_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-8">
        <label for="name" class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $member['name'] ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Enter full name" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email"
               value="{{ old('email', $member['email'] ?? '') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="name@company.test" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="phone" class="form-label fw-semibold small">Phone Number</label>
        <input type="text" id="phone" name="phone"
               value="{{ old('phone', $member['phone'] ?? '') }}"
               class="form-control @error('phone') is-invalid @enderror"
               placeholder="+855 12 345 678">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="department" class="form-label fw-semibold small">Department <span class="text-danger">*</span></label>
        <select id="department" name="department" class="form-select @error('department') is-invalid @enderror" required>
            <option value="">-- Select Department --</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept }}" @selected(old('department', $member['department'] ?? '') === $dept)>
                    {{ $dept }}
                </option>
            @endforeach
        </select>
        @error('department')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="position" class="form-label fw-semibold small">Position <span class="text-danger">*</span></label>
        <input type="text" id="position" name="position"
               value="{{ old('position', $member['position'] ?? '') }}"
               class="form-control @error('position') is-invalid @enderror"
               placeholder="e.g. Software Engineer" required>
        @error('position')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="join_date" class="form-label fw-semibold small">Join Date <span class="text-danger">*</span></label>
        <input type="date" id="join_date" name="join_date"
               value="{{ old('join_date', $member['join_date'] ?? now('Asia/Phnom_Penh')->toDateString()) }}"
               class="form-control @error('join_date') is-invalid @enderror" required>
        @error('join_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="status" class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption }}" @selected(old('status', $member['status'] ?? 'Active') === $statusOption)>
                    {{ $statusOption }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label fw-semibold small">Address</label>
        <input type="text" id="address" name="address"
               value="{{ old('address', $member['address'] ?? '') }}"
               class="form-control @error('address') is-invalid @enderror"
               placeholder="City, Country">
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
