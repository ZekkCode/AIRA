<!--
  HALAMAN MANAJEMEN USER - PERAWAT
  Sesuai Figma node 256-7751.
  Kelola akses dan profil petugas di unit perawat.
  
  TODO (Backend):
  - Fetch daftar staff dari API /api/nurse/staff
  - CRUD staff: POST/PUT/DELETE /api/nurse/staff
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Manajemen User</h1>
        <p class="text-sm text-gray-text mt-1">Kelola data perawat dan staf medis unit Anda.</p>
      </div>
      <button 
        @click="showAddModal = true"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap"
      >
        <Plus class="w-5 h-5" />
        Tambah Perawat
      </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Total Perawat</p>
          <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
            <UsersRound class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ staff.length }}</p>
        <span class="text-xs font-semibold text-action flex items-center gap-1 mt-1">
          <TrendingUp class="w-3 h-3" /> Aktif semua
        </span>
      </div>

      <div class="bg-mint rounded-2xl p-5 border border-primary/10 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Shift Pagi</p>
          <div class="w-10 h-10 rounded-xl bg-action/10 flex items-center justify-center">
            <Sun class="w-5 h-5 text-action" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ shiftPagiCount }}</p>
        <span class="text-xs text-gray-text font-medium">07:00 - 14:00 WIB</span>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Shift Siang</p>
          <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
            <Sunset class="w-5 h-5 text-amber-600" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ shiftSiangCount }}</p>
        <span class="text-xs text-gray-text font-medium">14:00 - 21:00 WIB</span>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Shift Malam</p>
          <div class="w-10 h-10 rounded-xl bg-surface flex items-center justify-center">
            <Moon class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ shiftMalamCount }}</p>
        <span class="text-xs text-gray-text font-medium">21:00 - 07:00 WIB</span>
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
            placeholder="Cari nama, NIP, atau unit..." 
            class="w-full lg:w-80 pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50"
          />
        </div>
        <div class="flex gap-2">
          <select v-model="shiftFilter" class="px-3 py-2.5 text-sm border border-light-border rounded-xl bg-white text-dark font-medium">
            <option value="">Semua Shift</option>
            <option>Pagi</option>
            <option>Siang</option>
            <option>Malam</option>
          </select>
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
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama & NIP</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Jabatan</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Unit</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Shift</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="s in paginatedStaff" :key="s.id" class="hover:bg-mint/30 transition-colors group">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm shrink-0" :class="s.avatarBg">{{ s.initials }}</div>
                  <div class="min-w-0">
                    <p class="font-semibold text-dark truncate">{{ s.name }}</p>
                    <p class="text-xs text-gray-text truncate">{{ s.nip }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold" :class="jabatanClass(s.jabatan)">{{ s.jabatan }}</span>
              </td>
              <td class="px-5 py-4">
                <p class="font-medium text-dark">{{ s.unit }}</p>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold" :class="shiftClass(s.shift)">{{ s.shift }}</span>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                  <span class="w-2 h-2 rounded-full" :class="s.status === 'Aktif' ? 'bg-action' : 'bg-amber-500'"></span>
                  {{ s.status }}
                </span>
              </td>
              <td class="px-5 py-4 text-center">
                <div class="relative">
                  <button @click="toggleMenu(s.id)" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                    <MoreVertical class="w-4 h-4 text-gray-text" />
                  </button>
                  <div v-if="openMenuId === s.id" class="absolute right-0 top-full mt-1 bg-white border border-light-border rounded-xl shadow-lg z-10 w-40 py-1 animate-fade-in">
                    <button @click="editStaff(s)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-dark hover:bg-gray-50">
                      <Pencil class="w-4 h-4 text-gray-text" /> Edit
                    </button>
                    <button @click="deleteStaff(s.id)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-error hover:bg-red-50">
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
      <div v-if="filteredStaff.length > 0" class="px-5 py-4 border-t border-light-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-text">Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredStaff.length }} perawat</p>
        <div class="flex items-center gap-1.5">
          <button @click="currentPage > 1 && currentPage--" :disabled="currentPage === 1" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed"><ChevronLeft class="w-4 h-4" /></button>
          <button v-for="page in totalPages" :key="page" @click="currentPage = page" class="w-9 h-9 rounded-lg text-sm font-semibold transition-all" :class="currentPage === page ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-text hover:bg-gray-100 border border-light-border'">{{ page }}</button>
          <button @click="currentPage < totalPages && currentPage++" :disabled="currentPage === totalPages" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed"><ChevronRight class="w-4 h-4" /></button>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Teleport to="body">
      <div v-if="showAddModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg animate-fade-in-up overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-light-border">
            <h3 class="text-lg font-bold text-dark">{{ editingStaff ? 'Edit Perawat' : 'Tambah Perawat Baru' }}</h3>
            <button @click="closeModal" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><X class="w-5 h-5 text-gray-text" /></button>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Nama Lengkap</label>
              <input v-model="form.name" type="text" placeholder="Masukkan nama lengkap..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">NIP</label>
              <input v-model="form.nip" type="text" placeholder="1990xxxxxxxxxxxx" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jabatan</label>
                <select v-model="form.jabatan" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Jabatan</option>
                  <option>Perawat Kepala</option>
                  <option>Perawat Senior</option>
                  <option>Perawat</option>
                  <option>Bidan</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Unit</label>
                <input v-model="form.unit" type="text" placeholder="cth. IGD, Rawat Inap" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Shift</label>
              <select v-model="form.shift" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                <option value="">Pilih Shift</option>
                <option>Pagi</option>
                <option>Siang</option>
                <option>Malam</option>
              </select>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 p-6 border-t border-light-border bg-gray-50/50">
            <button @click="closeModal" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">Batal</button>
            <button @click="saveStaff" class="px-5 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
              {{ editingStaff ? 'Simpan Perubahan' : 'Tambah Perawat' }}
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
  Search, Plus, Download, MoreVertical, Pencil, Trash2,
  ChevronLeft, ChevronRight, X, UsersRound, TrendingUp,
  Sun, Sunset, Moon
} from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const searchQuery = ref('')
const shiftFilter = ref('')
const currentPage = ref(1)
const perPage = 5
const openMenuId = ref(null)
const showAddModal = ref(false)
const editingStaff = ref(null)
const loading = ref(false)
const form = ref({ name: '', nip: '', jabatan: '', unit: '', shift: '' })

const staff = ref([])

const shiftPagiCount = computed(() => staff.value.filter(s => s.shift === 'Pagi').length)
const shiftSiangCount = computed(() => staff.value.filter(s => s.shift === 'Siang').length)
const shiftMalamCount = computed(() => staff.value.filter(s => s.shift === 'Malam').length)

const filteredStaff = computed(() => {
  const query = searchQuery.value.toLowerCase()
  return staff.value.filter(s => {
    const matchSearch = s.name.toLowerCase().includes(query) || (s.nip || '').toLowerCase().includes(query) || (s.unit || '').toLowerCase().includes(query)
    const matchShift = !shiftFilter.value || s.shift === shiftFilter.value
    return matchSearch && matchShift
  })
})

const totalPages = computed(() => Math.ceil(filteredStaff.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredStaff.value.length))
const paginatedStaff = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredStaff.value.slice(start, start + perPage)
})

const jabatanClass = (j) => {
  switch (j) {
    case 'Perawat Kepala': return 'bg-primary/10 text-primary'
    case 'Perawat Senior': return 'bg-action/10 text-action'
    case 'Bidan': return 'bg-amber-50 text-amber-600'
    default: return 'bg-gray-100 text-gray-text'
  }
}

const shiftClass = (s) => {
  switch (s) {
    case 'Pagi': return 'bg-action/10 text-action'
    case 'Siang': return 'bg-amber-50 text-amber-600'
    case 'Malam': return 'bg-surface text-primary'
    default: return 'bg-gray-100 text-gray-text'
  }
}

const toggleMenu = (id) => { openMenuId.value = openMenuId.value === id ? null : id }
const closeModal = () => { showAddModal.value = false; editingStaff.value = null; form.value = { name: '', nip: '', jabatan: '', unit: '', shift: '' } }
const editStaff = (s) => { editingStaff.value = s; form.value = { name: s.name, nip: s.nip, jabatan: s.jabatan, unit: s.unit, shift: s.shift }; openMenuId.value = null; showAddModal.value = true }

const fetchStaff = async () => {
  loading.value = true
  try {
    const result = await api.get('/api/nurse/staff')
    staff.value = result?.data || []
  } catch {
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data perawat.' })
  } finally {
    loading.value = false
  }
}

const saveStaff = async () => {
  try {
    const safeEmail = `${form.value.name.replace(/[^a-zA-Z0-9]/g, '.').replace(/\.+/g, '.').replace(/^\.|\.$/g, '').toLowerCase()}@rsrahmanrahim.id`
    if (editingStaff.value) {
      const payload = { 
        name: form.value.name, 
        email: safeEmail,
        nip: form.value.nip || null, 
        jabatan: form.value.jabatan || null, 
        unit: form.value.unit || null, 
        shift: form.value.shift || null 
      }
      await api.put(`/api/nurse/staff/${editingStaff.value.id}`, payload)
    } else {
      const payload = { 
        name: form.value.name, 
        email: safeEmail,
        password: 'perawat123',
        nip: form.value.nip || null, 
        jabatan: form.value.jabatan || null, 
        unit: form.value.unit || null, 
        shift: form.value.shift || null 
      }
      await api.post('/api/nurse/staff', payload)
    }
    await fetchStaff()
    closeModal()
    Swal.fire({ icon: 'success', title: 'Berhasil', text: editingStaff.value ? 'Perawat diperbarui.' : 'Perawat ditambahkan.', timer: 2000, showConfirmButton: false })
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Gagal menyimpan perawat.' })
  }
}

const deleteStaff = async (id) => {
  const result = await Swal.fire({
    title: 'Hapus Perawat?',
    text: 'Data yang sudah dihapus tidak bisa dikembalikan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })
  if (!result.isConfirmed) return
  try {
    await api.delete(`/api/nurse/staff/${id}`)
    await fetchStaff()
    openMenuId.value = null
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Perawat berhasil dihapus.', timer: 2000, showConfirmButton: false })
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Gagal menghapus perawat.' })
  }
}

const handleEscape = (e) => { if (e.key === 'Escape') { openMenuId.value = null; if (showAddModal.value) closeModal() } }
onMounted(() => { fetchStaff(); document.addEventListener('keydown', handleEscape) })
onUnmounted(() => document.removeEventListener('keydown', handleEscape))
</script>


