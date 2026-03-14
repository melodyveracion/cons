@extends('admin.layout')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Create User Account</h1>
            <p class="page-subtitle">
                Create a new unit or BAC account. Unit accounts must be linked to one college and one unique fund source.
            </p>
        </div>
        <a href="/admin/users" class="btn-edit">Back to Users</a>
    </div>

    <div class="panel-card">
        <form method="POST" action="/admin/users/store">
            @csrf

            <div class="detail-grid">
                <div>
                    <label for="roleSelect">Select Role</label>
                    <select name="role" id="roleSelect" required>
                        <option value="">-- Select Role --</option>
                        <option value="unit" {{ old('role') === 'unit' ? 'selected' : '' }}>Unit / College</option>
                        <option value="bac" {{ old('role') === 'bac' ? 'selected' : '' }}>BAC</option>
                    </select>
                </div>
            </div>

            <div id="commonFields" style="display:none; margin-top:18px;">
                <div class="detail-grid">
                    <div>
                        <label>Name</label>
                        <input type="text" name="name" value="{{ old('name') }}">
                    </div>
                    <div>
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}">
                    </div>
                    <div>
                        <label>Contact Number</label>
                        <input type="text" name="contact_number" value="{{ old('contact_number') }}">
                    </div>
                    <div>
                        <label>Account Status</label>
                        <select name="status">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="unitFields" style="display:none; margin-top:18px;">
                <div class="detail-grid">
                    <div>
                        <label>College / Unit</label>
                        <select name="department_unit_id" id="departmentSelect">
                            <option value="">Select College</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string) old('department_unit_id') === (string) $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Fund Source</label>
                        <select name="fund_source_id" id="fundSourceSelect">
                            <option value="">Select Fund Source</option>
                        </select>
                        <div class="helper-text" style="margin-top:8px;">
                            Only one unit user can be assigned to each fund source.
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <button type="submit" class="btn-primary">Create Account</button>
            </div>
        </form>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('roleSelect');
    const unitFields = document.getElementById('unitFields');
    const commonFields = document.getElementById('commonFields');
    const departmentSelect = document.getElementById('departmentSelect');
    const fundSelect = document.getElementById('fundSourceSelect');
    let selectedFundSource = "{{ old('fund_source_id') }}";

    function syncRoleFields() {

        if (roleSelect.value === 'unit') {
            commonFields.style.display = 'block';
            unitFields.style.display = 'block';
        }
        else if (roleSelect.value === 'bac') {
            commonFields.style.display = 'block';
            unitFields.style.display = 'none';
        }
        else {
            commonFields.style.display = 'none';
            unitFields.style.display = 'none';
        }
    }

    roleSelect.addEventListener('change', syncRoleFields);
    syncRoleFields();

    // LOAD FUND SOURCES
    departmentSelect.addEventListener('change', function() {
        let deptId = this.value;

        if (!deptId) {
            fundSelect.innerHTML = '<option value="">Select Fund Source</option>';
            return;
        }

        fundSelect.innerHTML = '<option>Loading...</option>';

        fetch('/admin/fund-sources/' + deptId)
            .then(response => response.json())
            .then(data => {

                fundSelect.innerHTML = '<option value="">Select Fund Source</option>';

                data.forEach(fund => {
                    fundSelect.innerHTML +=
                        `<option value="${fund.id}" ${String(fund.id) === String(selectedFundSource) ? 'selected' : ''}>${fund.name}</option>`;
                });
            });
    });

    if (departmentSelect.value) {
        departmentSelect.dispatchEvent(new Event('change'));
    }
</script>

@endsection