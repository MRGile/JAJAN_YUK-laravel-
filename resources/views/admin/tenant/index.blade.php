@extends('layouts.app')

@section('title', 'Tenants | Jajanyuk')
@section('page', 'tenants')

@section('content')
<section class="container-fluid p-3 p-md-4 tenant-management" x-data="tenantManager" data-api-url="{{ route('tenants.data') }}" data-owner-url="{{ route('tenants.owners') }}" data-store-url="{{ route('tenants.store') }}" data-resource-url="{{ url('/tenants') }}" aria-labelledby="tenants-heading">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-semibold text-primary mb-1">School Canteen Administration</p>
            <h1 class="h3 mb-1" id="tenants-heading">Tenant Management</h1>
            <p class="text-muted mb-0">Manage tenant names and assign one existing Owner to each tenant.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary" type="button" @click="exportTenants()" :disabled="tenants.length === 0">
                <i class="bi bi-download me-2" aria-hidden="true"></i>Export CSV
            </button>
            <button class="btn btn-primary" type="button" @click="openCreateModal()" :disabled="!owners.some(owner => !owner.tenant_id)">
                <i class="bi bi-shop-window me-2" aria-hidden="true"></i>Add Tenant
            </button>
        </div>
    </div>

    {{-- <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                <span class="stats-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-shop" aria-hidden="true"></i></span>
                <div><p class="small text-muted mb-1">Total Tenants</p><p class="h4 mb-0" x-text="tenants.length" aria-live="polite"></p></div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-8 d-flex align-items-center">
            <p class="small text-muted mb-0">Tenant numbers are generated automatically. Each Owner account can be assigned to one tenant.</p>
        </div>
    </div> --}}

    <div class="alert alert-info" role="status" x-cloak x-show="owners.length === 0">There are no Owner accounts yet. Add an account with the Owner role before creating a tenant.</div>
    <div class="alert alert-warning" role="status" x-cloak x-show="owners.length > 0 && !owners.some(owner => !owner.tenant_id)">All Owner accounts already have a tenant assigned.</div>
    <div class="alert alert-success" role="status" aria-live="polite" x-cloak x-show="actionMessage" x-text="actionMessage"></div>
    <div class="alert alert-danger" role="alert" x-cloak x-show="loadError" x-text="loadError"></div>

    <div class="card">
        <div class="card-header bg-transparent py-3">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div><h2 class="h5 mb-1">Tenants</h2><p class="small text-muted mb-0">Tenant number, tenant name, and assigned Owner</p></div>
                <div class="tenant-management__filters">
                    <label class="visually-hidden" for="tenantSearch">Search tenants or owners</label>
                    <input id="tenantSearch" class="form-control" type="search" placeholder="Search tenant or owner" x-model="searchQuery">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">Tenant No.</th><th scope="col">Tenant Name</th><th scope="col">Owner</th><th scope="col" class="text-end">Actions</th></tr></thead>
                <tbody>
                    <template x-if="isLoading"><tr><td colspan="4" class="text-center py-5"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Loading tenants…</td></tr></template>
                    <template x-if="!isLoading && filteredTenants.length === 0"><tr><td colspan="4" class="text-center py-5">
                        <i class="bi bi-shop fs-2 text-muted" aria-hidden="true"></i>
                        <p class="fw-semibold mt-2 mb-1" x-text="tenants.length ? 'No tenants match this search' : 'No tenants registered yet'"></p>
                        <p class="small text-muted mb-0" x-text="tenants.length ? 'Try another tenant or owner name.' : 'Add a tenant after choosing an available Owner.'"></p>
                    </td></tr></template>
                    <template x-for="tenant in filteredTenants" :key="tenant.id"><tr>
                        <td><span class="badge bg-primary-subtle text-primary font-monospace" x-text="tenantNumber(tenant.id)"></span></td>
                        <td class="fw-semibold" x-text="tenant.name"></td>
                        <td><span class="d-block" x-text="tenant.owner?.name || 'Owner not assigned'"></span><small class="text-muted" x-text="tenant.owner?.email || ''"></small></td>
                        <td class="text-end text-nowrap"><button class="btn btn-sm btn-outline-secondary me-1" type="button" @click="editTenant(tenant)" :aria-label="`Edit ${tenant.name}`"><i class="bi bi-pencil me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Edit</span></button><button class="btn btn-sm btn-outline-danger" type="button" @click="deleteTenant(tenant)" :aria-label="`Remove ${tenant.name}`"><i class="bi bi-trash me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Remove</span></button></td>
                    </tr></template>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="tenantModal" tabindex="-1" aria-labelledby="tenantModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <div class="modal-header"><div><p class="small text-primary text-uppercase fw-semibold mb-1">School canteen</p><h2 class="modal-title fs-5" id="tenantModalTitle" x-text="editingTenantId ? 'Edit tenant' : 'Add tenant'"></h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="alert alert-danger" role="alert" x-cloak x-show="formError" x-text="formError"></div>
                <form @submit.prevent="saveTenant()">
                    <div class="mb-3"><label class="form-label" for="tenantName">Tenant name</label><input id="tenantName" class="form-control" x-model="form.name" maxlength="120" required></div>
                    <div class="mb-3"><label class="form-label" for="tenantOwner">Owner</label><select id="tenantOwner" class="form-select" x-model="form.owner_id" required><option value="">Choose an available Owner</option><template x-for="owner in availableOwners" :key="owner.id"><option :value="owner.id" x-text="`${owner.name} (${owner.email})`"></option></template></select><small class="form-text">An Owner can only be assigned to one tenant.</small></div>
                    <div class="d-flex justify-content-end gap-2 pt-2"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" :disabled="isSaving || availableOwners.length === 0"><span x-show="!isSaving" x-text="editingTenantId ? 'Save changes' : 'Add tenant'"></span><span x-show="isSaving">Saving…</span></button></div>
                </form>
            </div>
        </div></div>
    </div>
</section>
@endsection
