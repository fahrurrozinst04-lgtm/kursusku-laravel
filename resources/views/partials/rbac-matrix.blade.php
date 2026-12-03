@php
    $role = $role ?? auth()->user()->role;
    $rows = [
        ['Lihat dashboard & data operasional', true,  true],
        ['Tambah / edit Course & Participant',  true,  true],
        ['Tambah Enrollment',                   true,  true],
        ['Delete Course & Participant',         true,  false],
        ['Kelola akun Admin / Operator',        true,  false],
        ['Edit profil & password sendiri',      true,  true],
    ];
@endphp
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
            <div>
                <div class="eyebrow">Role Based Access Control</div>
                <h2 class="h5 fw-bold mb-0">Hak akses {{ ucfirst($role) }}</h2>
            </div>
            @can('admin')
                <a href="{{ route('staff.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Kelola Akun Staff</a>
            @endcan
        </div>
        <div class="table-responsive">
            <table class="table rbac-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Fitur</th>
                        <th class="{{ $role === 'admin' ? 'col-active' : '' }}">Admin</th>
                        <th class="{{ $role === 'operator' ? 'col-active' : '' }}">Operator</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($rows as [$label, $admin, $operator])
                    <tr>
                        <td>{{ $label }}</td>
                        <td class="{{ $role === 'admin' ? 'col-active' : '' }}">
                            <span class="{{ $admin ? 'rbac-yes' : 'rbac-no' }}">{{ $admin ? 'Ya' : 'Tidak' }}</span>
                        </td>
                        <td class="{{ $role === 'operator' ? 'col-active' : '' }}">
                            <span class="{{ $operator ? 'rbac-yes' : 'rbac-no' }}">{{ $operator ? 'Ya' : 'Tidak' }}</span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
