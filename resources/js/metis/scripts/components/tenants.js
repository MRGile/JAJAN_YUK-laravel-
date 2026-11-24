import Alpine from 'alpinejs';
import { Modal } from 'bootstrap';

document.addEventListener('alpine:init', () => {
  Alpine.data('tenantManager', () => ({
    tenants: [],
    owners: [],
    searchQuery: '',
    isLoading: true,
    isSaving: false,
    loadError: '',
    formError: '',
    actionMessage: '',
    editingTenantId: null,
    form: {},

    init() {
      this.resetForm();
      this.loadTenants();
    },

    get filteredTenants() {
      const query = this.searchQuery.trim().toLowerCase();
      return this.tenants.filter(tenant => !query || [tenant.name, tenant.owner?.name, tenant.owner?.email]
        .some(value => String(value || '').toLowerCase().includes(query)));
    },

    get availableOwners() {
      return this.owners.filter(owner => !owner.tenant_id || owner.tenant_id === this.editingTenantId);
    },

    tenantNumber(id) {
      return `TN-${String(id).padStart(4, '0')}`;
    },

    async request(url, method = 'GET', body = null) {
      const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
      };
      if (body) headers['Content-Type'] = 'application/json';

      const response = await fetch(url, {
        method,
        headers,
        body: body ? JSON.stringify(body) : undefined,
      });
      const payload = response.status === 204 ? null : await response.json().catch(() => null);
      if (!response.ok) {
        const validationMessage = payload?.errors ? Object.values(payload.errors).flat()[0] : null;
        throw new Error(validationMessage || payload?.message || 'The request could not be completed.');
      }
      return payload;
    },

    async loadTenants() {
      this.isLoading = true;
      this.loadError = '';
      try {
        const [tenants, owners] = await Promise.all([
          this.request(this.$el.dataset.apiUrl),
          this.request(this.$el.dataset.ownerUrl),
        ]);
        this.tenants = tenants;
        this.owners = owners;
      } catch (error) {
        this.loadError = error.message || 'Could not load tenants. Refresh the page to try again.';
      } finally {
        this.isLoading = false;
      }
    },

    resetForm() {
      this.form = { name: '', owner_id: '' };
      this.editingTenantId = null;
      this.formError = '';
    },

    openCreateModal() {
      this.resetForm();
      Modal.getOrCreateInstance(document.querySelector('#tenantModal')).show();
    },

    editTenant(tenant) {
      this.form = { name: tenant.name, owner_id: String(tenant.owner_id) };
      this.editingTenantId = tenant.id;
      this.formError = '';
      Modal.getOrCreateInstance(document.querySelector('#tenantModal')).show();
    },

    async saveTenant() {
      this.isSaving = true;
      this.formError = '';
      const url = this.editingTenantId
        ? `${this.$el.dataset.resourceUrl}/${this.editingTenantId}`
        : this.$el.dataset.storeUrl;

      try {
        const saved = await this.request(url, this.editingTenantId ? 'PATCH' : 'POST', this.form);
        const wasEditing = Boolean(this.editingTenantId);
        await this.loadTenants();
        if (this.loadError) throw new Error(this.loadError);
        this.actionMessage = `${saved.name} ${wasEditing ? 'was updated' : 'was added'}.`;
        Modal.getInstance(document.querySelector('#tenantModal'))?.hide();
        this.resetForm();
      } catch (error) {
        this.formError = error.message || 'Could not save this tenant.';
      } finally {
        this.isSaving = false;
      }
    },

    async deleteTenant(tenant) {
      if (!window.confirm(`Remove ${tenant.name} from tenant management?`)) return;
      this.loadError = '';
      try {
        await this.request(`${this.$el.dataset.resourceUrl}/${tenant.id}`, 'DELETE');
        await this.loadTenants();
        this.actionMessage = `${tenant.name} was removed.`;
      } catch (error) {
        this.loadError = error.message || 'Could not remove this tenant.';
      }
    },

    exportTenants() {
      const columns = ['Tenant Number', 'Tenant Name', 'Owner Name', 'Owner Email'];
      const rows = this.filteredTenants.map(tenant => [
        this.tenantNumber(tenant.id), tenant.name, tenant.owner?.name || '', tenant.owner?.email || '',
      ]);
      const csv = [columns, ...rows]
        .map(row => row.map(value => `"${String(value).replaceAll('"', '""')}"`).join(','))
        .join('\r\n');
      const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
      const link = document.createElement('a');
      link.href = url;
      link.download = 'school-canteen-tenants.csv';
      document.body.appendChild(link);
      link.click();
      link.remove();
      window.setTimeout(() => URL.revokeObjectURL(url), 0);
    },
  }));
});
