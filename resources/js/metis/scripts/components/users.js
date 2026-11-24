import Alpine from 'alpinejs';
import { Modal } from 'bootstrap';

document.addEventListener('alpine:init', () => {
  Alpine.data('userTable', () => ({
    users: [],
    filteredUsers: [],
    searchQuery: '',
    roleFilter: '',
    statusFilter: '',
    isLoading: true,
    loadError: '',
    actionMessage: '',

    init() {
      this.loadUsers();
    },

    async request(url, method = 'GET', body = null) {
      const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
      };
      if (body) headers['Content-Type'] = 'application/json';
      const response = await fetch(url, { method, headers, body: body ? JSON.stringify(body) : undefined });
      const payload = await response.json().catch(() => null);
      if (!response.ok) {
        const validationMessage = payload?.errors ? Object.values(payload.errors).flat()[0] : null;
        throw new Error(validationMessage || payload?.message || 'The request could not be completed.');
      }
      return payload;
    },

    async loadUsers() {
      this.isLoading = true;
      this.loadError = '';
      try {
        this.users = await this.request(this.$el.dataset.apiUrl);
        this.filterUsers();
      } catch (error) {
        this.loadError = error.message || 'Could not load users. Refresh the page to try again.';
      } finally {
        this.isLoading = false;
      }
    },

    filterUsers() {
      const query = this.searchQuery.trim().toLowerCase();
      this.filteredUsers = this.users.filter(user => {
        const searchable = [user.name, user.email, user.phone, user.nisn, user.class_name, user.tenant?.name]
          .some(value => String(value || '').toLowerCase().includes(query));
        return (!query || searchable) && (!this.roleFilter || user.role === this.roleFilter)
          && (!this.statusFilter || user.status === this.statusFilter);
      });
    },

    roleName(role) {
      return ({ admin: 'Admin', owner: 'Owner', cashier: 'Kasir', student: 'Siswa' })[role] || role;
    },

    openCreateModal() {
      const form = Alpine.$data(document.querySelector('[x-data="userForm"]'));
      form?.resetForm();
      Modal.getOrCreateInstance(document.querySelector('#userModal')).show();
    },

    editUser(user) {
      const form = Alpine.$data(document.querySelector('[x-data="userForm"]'));
      if (!form) return;
      form.form = {
        name: user.name,
        email: user.email,
        password: '',
        password_confirmation: '',
        role: user.role,
        gender: user.gender || '',
        phone: user.phone || '',
        tenant_id: user.tenant_id || '',
        nisn: user.nisn || '',
        class_name: user.class_name || '',
        status: user.status,
      };
      form.editingUserId = user.id;
      form.formError = '';
      Modal.getOrCreateInstance(document.querySelector('#userModal')).show();
    },

    async saveUser(form) {
      form.isSaving = true;
      form.formError = '';
      const editing = Boolean(form.editingUserId);
      const url = editing ? `${this.$el.dataset.resourceUrl}/${form.editingUserId}` : this.$el.dataset.storeUrl;
      const payload = { ...form.form };
      if (editing && !payload.password) {
        delete payload.password;
        delete payload.password_confirmation;
      }
      if (payload.role !== 'cashier') payload.tenant_id = null;
      if (payload.role !== 'student') {
        payload.nisn = null;
        payload.class_name = null;
      }

      try {
        const saved = await this.request(url, editing ? 'PATCH' : 'POST', payload);
        await this.loadUsers();
        if (this.loadError) throw new Error(this.loadError);
        this.actionMessage = `${saved.name} ${editing ? 'was updated' : 'was added'}.`;
        Modal.getInstance(document.querySelector('#userModal'))?.hide();
        form.resetForm();
      } catch (error) {
        form.formError = error.message || 'Could not save this user.';
      } finally {
        form.isSaving = false;
      }
    },

    async deleteUser(user) {
      if (!window.confirm(`Remove ${user.name} from user management?`)) return;
      try {
        await this.request(`${this.$el.dataset.resourceUrl}/${user.id}`, 'DELETE');
        this.users = this.users.filter(item => item.id !== user.id);
        this.filterUsers();
        this.actionMessage = `${user.name} was removed.`;
      } catch (error) {
        this.loadError = error.message || 'Could not remove this user.';
      }
    },

    exportUsers() {
      const columns = ['Full Name', 'Email', 'Role', 'Gender', 'Phone', 'Tenant', 'NIS/NISN', 'Class', 'Status'];
      const rows = this.filteredUsers.map(user => [
        user.name, user.email, this.roleName(user.role), user.gender || '', user.phone || '',
        user.tenant?.name || '', user.nisn || '', user.class_name || '', user.status,
      ]);
      const csv = [columns, ...rows]
        .map(row => row.map(value => `"${String(value).replaceAll('"', '""')}"`).join(','))
        .join('\r\n');
      const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
      const link = document.createElement('a');
      link.href = url;
      link.download = 'jajanyuk-users.csv';
      document.body.appendChild(link);
      link.click();
      link.remove();
      window.setTimeout(() => URL.revokeObjectURL(url), 0);
    },
  }));

  Alpine.data('userForm', () => ({
    form: {},
    editingUserId: null,
    isSaving: false,
    formError: '',

    get isCashier() { return this.form.role === 'cashier'; },
    get isStudent() { return this.form.role === 'student'; },

    resetForm() {
      this.form = {
        name: '', email: '', password: '', password_confirmation: '', role: 'student',
        gender: '', phone: '', tenant_id: '', nisn: '', class_name: '', status: 'active',
      };
      this.editingUserId = null;
      this.formError = '';
    },

    handleRoleChange() {
      if (!this.isCashier) this.form.tenant_id = '';
      if (!this.isStudent) {
        this.form.nisn = '';
        this.form.class_name = '';
      }
    },

    saveUser() {
      Alpine.$data(document.querySelector('[x-data="userTable"]'))?.saveUser(this);
    },
  }));
});
