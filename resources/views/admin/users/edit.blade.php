@extends('admin.layout')

@section('content')
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit User</h1>
            <p class="page-subtitle">
                Update account details, assignment, and status without changing the existing access flow.
            </p>
        </div>
        <a href="/admin/users" class="btn-edit">Back to Users</a>
    </div>

    <div class="panel-card">
        <form method="POST" action="/admin/users/{{ $user->id }}/update">
            @csrf

            <div class="detail-grid">
                <div>
                    <label>Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <div>
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number', $user->contact_number) }}" required>
                </div>
                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>

            @if($user->role === 'unit')
                <div class="detail-grid" style="margin-top:18px;">
                    <div>
                        <label>College</label>
                        <select name="department_unit_id" id="departmentSelect" required>
                            <option value="">Select College</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string) old('department_unit_id', $user->department_unit_id) === (string) $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Fund Source</label>
                        <select name="fund_source_id" id="fundSourceSelect" required>
                            <option value="">Select Fund Source</option>
                        </select>
                        <div class="helper-text" style="margin-top:8px;">
                            Only one unit user can be assigned to each fund source.
                        </div>
                    </div>
                </div>
            @endif

            <div class="action-row">
                <button type="submit" class="btn-primary">Update User</button>
            </div>
        </form>
    </div>
</div>

@if($user->role === 'unit')
<script>
document.addEventListener('DOMContentLoaded', function () {

    let deptSelect = document.getElementById('departmentSelect');
    let fundSelect = document.getElementById('fundSourceSelect');
    let selectedFund = "{{ old('fund_source_id', $user->fund_source_id) }}";

    function loadFunds(deptId) {
        if (!deptId) {
            fundSelect.innerHTML = '<option value="">Select Fund Source</option>';
            return;
        }

        fetch('/admin/fund-sources/' + deptId)
            .then(response => response.json())
            .then(data => {

                fundSelect.innerHTML = '<option value="">Select Fund Source</option>';

                data.forEach(fund => {
                    let selected = fund.id == selectedFund ? 'selected' : '';
                    fundSelect.innerHTML +=
                        `<option value="${fund.id}" ${selected}>${fund.name}</option>`;
                });
            });
    }

    loadFunds(deptSelect.value);

    deptSelect.addEventListener('change', function () {
        selectedFund = null;
        loadFunds(this.value);
    });
});
</script>
@endif

@endsection