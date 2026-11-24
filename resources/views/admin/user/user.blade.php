@extends('layouts.app')

@section('title', 'Users | Jajanyuk')
@section('page', 'users')

@section('content')
<section class="container-fluid p-3 p-md-4 user-management" x-data="userTable" data-api-url="{{ route('users.data') }}" data-store-url="{{ route('users.store') }}" data-resource-url="{{ url('/users') }}" aria-labelledby="users-heading">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-semibold text-primary mb-1">School Canteen Administration</p>
            <h1 class="h3 mb-1" id="users-heading">User Management</h1>
            <p class="text-muted mb-0">Manage school canteen administrators, operators, cashiers, and students.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary" type="button" @click="exportUsers()" :disabled="filteredUsers.length === 0">
                <i class="bi bi-download me-2" aria-hidden="true"></i>Export CSV
            </button>
            <button class="btn btn-primary" type="button" @click="openCreateModal()">
                <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Add User
            </button>
        </div>
    </div>

    <div class="alert alert-success" role="status" aria-live="polite" x-cloak x-show="actionMessage" x-text="actionMessage"></div>
    <div class="alert alert-danger" role="alert" x-cloak x-show="loadError" x-text="loadError"></div>

    <div class="card">
        <div class="card-header bg-transparent py-3">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div><h2 class="h5 mb-1">School accounts</h2><p class="small text-muted mb-0">User details and role-specific assignments</p></div>
                <div class="d-flex flex-column flex-sm-row gap-2 user-management__filters">
                    <label class="visually-hidden" for="userSearch">Search users</label>
                    <input id="userSearch" class="form-control" type="search" placeholder="Search name, email, class, or tenant" x-model="searchQuery" @input.debounce.200ms="filterUsers()">
                    <label class="visually-hidden" for="userRoleFilter">Filter by role</label>
                    <select id="userRoleFilter" class="form-select" x-model="roleFilter" @change="filterUsers()">
                        <option value="">All roles</option><option value="admin">Admin</option><option value="owner">Owner</option><option value="cashier">Kasir</option><option value="student">Siswa</option>
                    </select>
                    <label class="visually-hidden" for="userStatusFilter">Filter by status</label>
                    <select id="userStatusFilter" class="form-select" x-model="statusFilter" @change="filterUsers()">
                        <option value="">All statuses</option><option value="active">Active</option><option value="pending">Pending</option><option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">Name and contact</th><th scope="col">Role</th><th scope="col">Assignment</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
                <tbody>
                    <template x-if="isLoading"><tr><td colspan="5" class="text-center py-5"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Loading users…</td></tr></template>
                    <template x-if="!isLoading && filteredUsers.length === 0"><tr><td colspan="5" class="text-center py-5">
                        <i class="bi bi-person-lines-fill fs-2 text-muted" aria-hidden="true"></i>
                        <p class="fw-semibold mt-2 mb-1" x-text="users.length ? 'No users match these filters' : 'No users registered yet'"></p>
                        <p class="small text-muted mb-0" x-text="users.length ? 'Try another search or role.' : 'Add a user to start managing school accounts.'"></p>
                    </td></tr></template>
                    <template x-for="user in filteredUsers" :key="user.id"><tr>
                        <td><span class="fw-semibold d-block" x-text="user.name"></span><small class="text-muted d-block" x-text="user.email"></small><small class="text-muted" x-text="user.phone || 'No phone provided'"></small></td>
                        <td><span class="badge" :class="{'bg-primary-subtle text-primary': user.role === 'admin', 'bg-success-subtle text-success': user.role === 'owner', 'bg-warning-subtle text-warning': user.role === 'cashier', 'bg-secondary-subtle text-secondary': user.role === 'student'}" x-text="roleName(user.role)"></span></td>
                        <td><template x-if="user.role === 'cashier'"><span x-text="user.tenant?.name || 'Tenant not assigned'"></span></template><template x-if="user.role === 'student'"><span><span x-text="user.class_name || 'Class not provided'"></span><small class="d-block text-muted" x-text="user.nisn ? `NIS/NISN: ${user.nisn}` : 'NIS/NISN not provided'"></small></span></template><template x-if="!['cashier', 'student'].includes(user.role)"><span class="text-muted">—</span></template></td>
                        <td><span class="badge text-capitalize" :class="{'bg-success-subtle text-success': user.status === 'active', 'bg-warning-subtle text-warning': user.status === 'pending', 'bg-secondary-subtle text-secondary': user.status === 'inactive'}" x-text="user.status"></span></td>
                        <td class="text-end text-nowrap"><button class="btn btn-sm btn-outline-secondary me-1" type="button" @click="editUser(user)" :aria-label="`Edit ${user.name}`"><i class="bi bi-pencil me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Edit</span></button><button class="btn btn-sm btn-outline-danger" type="button" @click="deleteUser(user)" :aria-label="`Remove ${user.name}`"><i class="bi bi-person-x me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Remove</span></button></td>
                    </tr></template>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
            <div class="modal-header"><div><p class="small text-primary text-uppercase fw-semibold mb-1">School account</p><h2 class="modal-title fs-5" id="userModalTitle" x-text="editingUserId ? 'Edit user' : 'Add user'"></h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body" x-data="userForm">
                <div class="alert alert-danger" role="alert" x-cloak x-show="formError" x-text="formError"></div>
                <form @submit.prevent="saveUser()">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="userName">Nama Lengkap</label><input id="userName" class="form-control" x-model="form.name" autocomplete="name" maxlength="255" required></div>
                        <div class="col-md-6"><label class="form-label" for="userEmail">Email</label><input id="userEmail" type="email" class="form-control" x-model="form.email" autocomplete="email" maxlength="255" required></div>
                        <div class="col-md-6"><label class="form-label" for="userPassword">Password <span class="text-muted" x-show="editingUserId">(kosongkan jika tidak diubah)</span></label><input id="userPassword" type="password" class="form-control" x-model="form.password" autocomplete="new-password" minlength="8" :required="!editingUserId"></div>
                        <div class="col-md-6"><label class="form-label" for="userPasswordConfirmation">Konfirmasi Password</label><input id="userPasswordConfirmation" type="password" class="form-control" x-model="form.password_confirmation" autocomplete="new-password" minlength="8" :required="!editingUserId || Boolean(form.password)"></div>
                        <div class="col-md-6"><label class="form-label" for="userRole">Role</label><select id="userRole" class="form-select" x-model="form.role" @change="handleRoleChange()" required><option value="admin">Admin</option><option value="owner">Owner</option><option value="cashier">Kasir</option><option value="student">Siswa</option></select></div>
                        <div class="col-md-6"><label class="form-label" for="userGender">Jenis Kelamin</label><select id="userGender" class="form-select" x-model="form.gender" required><option value="">Pilih jenis kelamin</option><option value="male">Laki-laki</option><option value="female">Perempuan</option></select></div>
                        <div class="col-md-6"><label class="form-label" for="userPhone">Nomor HP</label><input id="userPhone" type="tel" class="form-control" x-model="form.phone" autocomplete="tel" maxlength="30" required></div>
                        <div class="col-md-6" x-cloak x-show="isCashier"><label class="form-label" for="userTenant">Tenant</label><select id="userTenant" class="form-select" x-model="form.tenant_id" :required="isCashier"><option value="">Pilih tenant</option>@foreach ($tenants as $tenant)<option value="{{ $tenant->id }}">{{ $tenant->name }}</option>@endforeach</select>@if ($tenants->isEmpty())<small class="text-danger">Belum ada tenant. Tambahkan tenant sebelum membuat akun kasir.</small>@endif</div>
                        <div class="col-md-6" x-cloak x-show="isStudent"><label class="form-label" for="userNisn">NIS/NISN</label><input id="userNisn" class="form-control" x-model="form.nisn" maxlength="30" :required="isStudent"></div>
                        <div class="col-md-6" x-cloak x-show="isStudent"><label class="form-label" for="userClass">Kelas</label><input id="userClass" class="form-control" x-model="form.class_name" maxlength="80" placeholder="Contoh: 8A" :required="isStudent"></div>
                        <div class="col-md-6" x-cloak x-show="editingUserId"><label class="form-label" for="userStatus">Account status</label><select id="userStatus" class="form-select" x-model="form.status"><option value="active">Active</option><option value="pending">Pending</option><option value="inactive">Inactive</option></select></div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 pt-4"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary" :disabled="isSaving"><span x-show="!isSaving" x-text="editingUserId ? 'Simpan perubahan' : 'Tambah user'"></span><span x-show="isSaving">Menyimpan…</span></button></div>
                </form>
            </div>
        </div></div>
    </div>
</section>
@endsection
