<!--
  HALAMAN MANAJEMEN USER - ADMIN
  Sesuai Figma node 241-5703.
  Kelola akses dan peran pengguna sistem ARIA.
  
  TODO (Backend):
  - Fetch daftar user dari API /api/admin/users
  - CRUD user: POST/PUT/DELETE /api/admin/users
  - Filter role dan export data
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Manajemen User</h1>
        <p class="text-sm text-gray-text mt-1">Kelola akses dan peran pengguna sistem ARIA.</p>
      </div>
      <button 
        @click="showAddModal = true"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap"
      >
        <Plus class="w-5 h-5" />
        Tambah User
      </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Total User</p>
          <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
            <UsersRound class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ statTotal }}</p>
      </div>

      <div class="bg-mint rounded-2xl p-5 border border-primary/10 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Admin Aktif</p>
          <div class="w-10 h-10 rounded-xl bg-action/10 flex items-center justify-center">
            <ShieldCheck class="w-5 h-5 text-action" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ statAdmin }}</p>
        <span class="text-xs text-gray-text font-medium">Sistem Admin & Manajer</span>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Dokter</p>
          <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
            <Stethoscope class="w-5 h-5 text-amber-600" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ statDokter }}</p>
        <span class="text-xs text-gray-text font-medium">Spesialis & Umum</span>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Petugas Medis</p>
          <div class="w-10 h-10 rounded-xl bg-surface flex items-center justify-center">
            <ClipboardList class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ statPerawat }}</p>
        <span class="text-xs text-gray-text font-medium">Perawat & Staf Klinis</span>
      </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <!-- Search + Filter Bar -->
      <div class="p-5 border-b border-light-border flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">
        <div class="relative flex-1 lg:flex-none">
          <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Cari nama, email, atau unit..." 
            class="w-full lg:w-80 pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50"
          />
        </div>
        <div class="flex gap-2">
          <button 
            @click="showFilterDropdown = !showFilterDropdown"
            class="flex items-center gap-2 px-4 py-2.5 border border-light-border rounded-xl text-sm font-medium text-gray-text hover:bg-gray-50 transition-colors"
          >
            <SlidersHorizontal class="w-4 h-4" />
            Filter Role
          </button>
          <button class="flex items-center gap-2 px-4 py-2.5 border border-light-border rounded-xl text-sm font-medium text-gray-text hover:bg-gray-50 transition-colors">
            <Download class="w-4 h-4" />
            Export
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama & Email</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Role</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Unit/Departemen</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Terakhir Login</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="user in paginatedUsers" :key="user.id" class="hover:bg-mint/30 transition-colors group">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm shrink-0" :class="user.avatarBg">
                    {{ user.initials }}
                  </div>
                  <div class="min-w-0">
                    <p class="font-semibold text-dark truncate">{{ user.name }}</p>
                    <p class="text-xs text-gray-text truncate">{{ user.email }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold" :class="roleClass(user.role)">
                  {{ roleLabels[user.role] || user.role }}
                </span>
              </td>
              <td class="px-5 py-4">
                <p class="font-medium text-dark">{{ user.role === 'dokter' ? 'Dokter' : user.role === 'admin' ? 'Sistem Admin' : user.role === 'perawat' ? 'Perawat' : 'Pasien' }}</p>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                  <span class="w-2 h-2 rounded-full" :class="user.is_active ? 'bg-action' : 'bg-amber-500'"></span>
                  {{ user.is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="px-5 py-4">
                <p class="text-sm text-gray-text">{{ user.lastLogin }}</p>
              </td>
              <td class="px-5 py-4 text-center">
                <div class="relative">
                  <button @click="toggleMenu(user.id)" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                    <MoreVertical class="w-4 h-4 text-gray-text" />
                  </button>
                  <div v-if="openMenuId === user.id" class="absolute right-0 top-full mt-1 bg-white border border-light-border rounded-xl shadow-lg z-10 w-44 py-1 animate-fade-in">
                    <button @click="editUser(user)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-dark hover:bg-gray-50">
                      <Pencil class="w-4 h-4 text-gray-text" /> Edit User
                    </button>
                    <button @click="resetPassword(user)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-dark hover:bg-gray-50">
                      <KeyRound class="w-4 h-4 text-gray-text" /> Reset Password
                    </button>
                    <button @click="deleteUser(user.id)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-error hover:bg-red-50">
                      <Trash2 class="w-4 h-4" /> Hapus
                    </button>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="filteredUsers.length > 0" class="px-5 py-4 border-t border-light-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-text">Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredUsers.length }} user</p>
        <div class="flex items-center gap-1.5">
          <button @click="currentPage > 1 && currentPage--" :disabled="currentPage === 1" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
            <ChevronLeft class="w-4 h-4" />
          </button>
          <button v-for="page in totalPages" :key="page" @click="currentPage = page" class="w-9 h-9 rounded-lg text-sm font-semibold transition-all" :class="currentPage === page ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-text hover:bg-gray-100 border border-light-border'">
            {{ page }}
          </button>
          <button @click="currentPage < totalPages && currentPage++" :disabled="currentPage === totalPages" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
            <ChevronRight class="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Teleport to="body">
      <div v-if="showAddModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg animate-fade-in-up overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-light-border">
            <h3 class="text-lg font-bold text-dark">{{ editingUser ? 'Edit User' : 'Tambah User Baru' }}</h3>
            <button @click="closeModal" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><X class="w-5 h-5 text-gray-text" /></button>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Nama Lengkap</label>
              <input v-model="form.name" type="text" placeholder="Masukkan nama lengkap..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Email</label>
              <input v-model="form.email" type="email" placeholder="email@rsrahmanrahim.com" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Role</label>
                <select v-model="form.role" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Role</option>
                  <option value="admin">Sistem Admin</option>
                  <option value="dokter">Dokter</option>
                  <option value="perawat">Perawat</option>
                  <option value="pasien">Pasien</option>
                </select>
              </div>
              <div v-if="!editingUser">
                <label class="block text-sm font-semibold text-dark mb-1.5">Password</label>
                <input v-model="form.password" type="password" placeholder="Min. 8 karakter" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 p-6 border-t border-light-border bg-gray-50/50">
            <button @click="closeModal" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">Batal</button>
            <button @click="saveUser" class="px-5 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
              {{ editingUser ? 'Simpan Perubahan' : 'Tambah User' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <div v-if="openMenuId !== null" class="fixed inset-0 z-[5]" @click="openMenuId = null"></div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import {
  Search, Plus, SlidersHorizontal, Download, MoreVertical,
  Pencil, Trash2, KeyRound, ChevronLeft, ChevronRight, X,
  UsersRound, ShieldCheck, Stethoscope, ClipboardList
} from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const searchQuery = ref('')
const currentPage = ref(1)
const perPage = 4
const openMenuId = ref(null)
const showAddModal = ref(false)
const showFilterDropdown = ref(false)
const editingUser = ref(null)
const loading = ref(false)
const form = ref({ name: '', email: '', role: '', password: '' })

const users = ref([])

const roleLabels = {
  admin: 'Sistem Admin',
  dokter: 'Dokter',
  perawat: 'Perawat',
  pasien: 'Pasien',
}

const roleClass = (role) => {
  switch (role) {
    case 'admin': return 'bg-action/10 text-action'
    case 'dokter': return 'bg-primary/10 text-primary'
    case 'perawat': return 'bg-amber-50 text-amber-600'
    case 'pasien': return 'bg-gray-100 text-gray-text'
    default: return 'bg-gray-100 text-gray-text'
  }
}

const fetchUsers = async () => {
  loading.value = true
  try {
    const result = await api.get('/api/admin/users')
    users.value = (result?.data || result?.users || []).map(u => ({
      id: u.id,
      name: u.name,
      email: u.email,
      role: u.role,
      is_active: u.is_active,
      lastLogin: u.updated_at ? new Date(u.updated_at).toLocaleDateString('id-ID') : '-',
      initials: u.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase(),
      avatarBg: u.role === 'dokter' ? 'bg-primary/10 text-primary'
        : u.role === 'admin' ? 'bg-action/10 text-action'
        : u.role === 'perawat' ? 'bg-amber-50 text-amber-600'
        : 'bg-surface text-primary',
    }))
  } catch (e) {
    console.error('Gagal fetch users:', e)
  } finally {
    loading.value = false
  }
}

const filteredUsers = computed(() => {
  const query = searchQuery.value.toLowerCase()
  return users.value.filter(u =>
    u.name.toLowerCase().includes(query) ||
    u.email.toLowerCase().includes(query) ||
    u.role.toLowerCase().includes(query)
  )
})

const totalPages = computed(() => Math.ceil(filteredUsers.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredUsers.value.length))
const paginatedUsers = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredUsers.value.slice(start, start + perPage)
})

const statTotal = computed(() => users.value.length)
const statAdmin = computed(() => users.value.filter(u => u.role === 'admin').length)
const statDokter = computed(() => users.value.filter(u => u.role === 'dokter').length)
const statPerawat = computed(() => users.value.filter(u => u.role === 'perawat').length)

const toggleMenu = (id) => { openMenuId.value = id === openMenuId.value ? null : id }

const closeModal = () => {
  showAddModal.value = false
  editingUser.value = null
  form.value = { name: '', email: '', role: '', password: '' }
}

const editUser = (user) => {
  editingUser.value = user
  form.value = { name: user.name, email: user.email, role: user.role, password: '' }
  openMenuId.value = null
  showAddModal.value = true
}

const saveUser = async () => {
  try {
    if (editingUser.value) {
      const payload = { name: form.value.name, email: form.value.email, role: form.value.role }
      if (form.value.password) payload.password = form.value.password
      await api.put(`/api/admin/users/${editingUser.value.id}`, payload)
      Swal.fire({ icon: 'success', title: 'Berhasil', text: 'User berhasil diperbarui!', timer: 2000, showConfirmButton: false })
    } else {
      await api.post('/api/admin/users', {
        name: form.value.name,
        email: form.value.email,
        role: form.value.role,
        password: form.value.password || 'password',
      })
      Swal.fire({ icon: 'success', title: 'Berhasil', text: 'User berhasil ditambahkan!', timer: 2000, showConfirmButton: false })
    }
    closeModal()
    await fetchUsers()
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}

const resetPassword = async (user) => {
  const { value: newPassword } = await Swal.fire({
    title: 'Reset Password',
    text: `Masukkan password baru untuk ${user.name}`,
    icon: 'question',
    input: 'password',
    inputPlaceholder: 'Min. 8 karakter',
    inputAttributes: { autocapitalize: 'off', autocomplete: 'new-password' },
    showCancelButton: true,
    confirmButtonText: 'Reset',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#0ea5e9',
    cancelButtonColor: '#6b7280',
    inputValidator: (value) => {
      if (!value || value.length < 8) return 'Password minimal 8 karakter'
    },
  })
  if (!newPassword) return
  try {
    await api.put(`/api/admin/users/${user.id}`, { password: newPassword })
    openMenuId.value = null
    Swal.fire({ icon: 'success', title: 'Berhasil', text: `Password ${user.name} berhasil direset!`, timer: 2000, showConfirmButton: false })
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}

const deleteUser = async (id) => {
  const result = await Swal.fire({
    title: 'Hapus User?',
    text: 'User yang sudah dihapus tidak bisa dikembalikan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })
  if (!result.isConfirmed) return
  try {
    await api.delete(`/api/admin/users/${id}`)
    openMenuId.value = null
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'User berhasil dihapus!', timer: 2000, showConfirmButton: false })
    await fetchUsers()
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: e.message })
  }
}

const handleEscape = (e) => { if (e.key === 'Escape') { openMenuId.value = null; if (showAddModal.value) closeModal() } }
onMounted(() => { document.addEventListener('keydown', handleEscape); fetchUsers() })
onUnmounted(() => document.removeEventListener('keydown', handleEscape))
</script>
