<template>
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Manajemen Poli</h1>
        <p class="text-sm text-gray-text mt-1">
          Master data poli: kode, nama, lantai, dan status aktif.
        </p>
      </div>
      <button
        @click="showAddModal = true"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap"
      >
        <Plus class="w-5 h-5" />
        Tambah Poli
      </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Total Poli</p>
        <p class="text-3xl font-bold text-dark mt-2">{{ totalPoli }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Poli Aktif</p>
        <p class="text-3xl font-bold text-dark mt-2">{{ totalPoliAktif }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Poli Nonaktif</p>
        <p class="text-3xl font-bold text-dark mt-2">{{ totalPoliNonaktif }}</p>
      </div>
    </div>

    <p v-if="errorMessage" class="text-sm text-error">{{ errorMessage }}</p>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
      <div
        v-for="poli in poliList"
        :key="poli.id"
        class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden"
      >
        <div class="p-5 space-y-2">
          <div class="flex items-start justify-between gap-2">
            <div>
              <h3 class="text-xl font-bold text-dark">{{ poli.name }}</h3>
              <p class="text-sm text-gray-text">Kode: {{ poli.code }}</p>
            </div>
            <span
              class="px-3 py-1 rounded-full text-xs font-bold"
              :class="poli.is_active ? 'bg-action/10 text-action' : 'bg-gray-100 text-gray-text'"
            >
              {{ poli.is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
          </div>
          <p class="text-sm text-gray-text">Lantai: {{ poli.floor || '-' }}</p>
        </div>

        <div class="px-5 py-3 border-t border-light-border flex items-center gap-3">
          <button
            @click="editPoli(poli)"
            class="text-sm font-semibold text-primary hover:text-primary-dark transition-colors"
          >
            Edit
          </button>
          <button
            @click="deletePoli(poli)"
            class="text-sm font-semibold text-error hover:opacity-80 transition-opacity"
          >
            Hapus
          </button>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div
        v-if="showAddModal"
        class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4"
        @click.self="closeModal"
      >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-light-border">
            <h3 class="text-lg font-bold text-dark">
              {{ editingPoli ? 'Edit Poli' : 'Tambah Poli Baru' }}
            </h3>
            <button
              @click="closeModal"
              class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
            >
              <X class="w-5 h-5 text-gray-text" />
            </button>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Nama Poli</label>
              <input
                v-model="form.name"
                type="text"
                placeholder="cth. Poli Umum"
                class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
              />
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Lantai</label>
              <input
                v-model="form.floor"
                type="text"
                placeholder="cth. Lantai 2"
                class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
              />
            </div>
            <label class="flex items-center gap-2 text-sm text-dark">
              <input
                v-model="form.is_active"
                type="checkbox"
                class="w-4 h-4 rounded border-light-border text-primary focus:ring-primary/30"
              />
              Poli aktif
            </label>
          </div>
          <div
            class="flex items-center justify-end gap-3 p-6 border-t border-light-border bg-gray-50/50"
          >
            <button
              @click="closeModal"
              class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100"
            >
              Batal
            </button>
            <button
              @click="savePoli"
              :disabled="isSubmitting"
              class="px-5 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors disabled:opacity-60"
            >
              {{ isSubmitting ? 'Memproses...' : editingPoli ? 'Simpan Perubahan' : 'Tambah Poli' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>


  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { Plus, X } from 'lucide-vue-next';
import Swal from 'sweetalert2'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000';

const showAddModal = ref(false);
const editingPoli = ref(null);
const isSubmitting = ref(false);
const isDeleting = ref(false);
const errorMessage = ref('');
const poliList = ref([]);
const form = ref({ name: '', floor: '', is_active: true });

const totalPoli = computed(() => poliList.value.length);
const totalPoliAktif = computed(() => poliList.value.filter((p) => p.is_active).length);
const totalPoliNonaktif = computed(() => poliList.value.filter((p) => !p.is_active).length);

const fetchPoli = async () => {
  errorMessage.value = '';
  try {
    const response = await fetch(`${API_BASE_URL}/api/admin/poli`, {
      headers: { Accept: 'application/json' },
      credentials: 'include',
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result?.message || 'Gagal mengambil data poli.');
    poliList.value = result?.data || [];
  } catch (error) {
    errorMessage.value = error.message || 'Terjadi kesalahan saat memuat data poli.';
  }
};

const editPoli = (poli) => {
  editingPoli.value = poli;
  form.value = { name: poli.name, floor: poli.floor || '', is_active: Boolean(poli.is_active) };
  showAddModal.value = true;
};

const closeModal = () => {
  showAddModal.value = false;
  editingPoli.value = null;
  form.value = { name: '', floor: '', is_active: true };
};

const savePoli = async () => {
  isSubmitting.value = true;
  errorMessage.value = '';
  try {
    const isEdit = Boolean(editingPoli.value?.id);
    const url = isEdit
      ? `${API_BASE_URL}/api/admin/poli/${editingPoli.value.id}`
      : `${API_BASE_URL}/api/admin/poli`;
    const response = await fetch(url, {
      method: isEdit ? 'PUT' : 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      credentials: 'include',
      body: JSON.stringify(form.value),
    });
    const result = await response.json();
    if (!response.ok) {
      const firstError = result?.errors ? Object.values(result.errors)[0]?.[0] : null;
      throw new Error(firstError || result?.message || 'Gagal menyimpan poli.');
    }
    await fetchPoli();
    closeModal();
    Swal.fire({ icon: 'success', title: 'Berhasil', text: isEdit ? 'Poli berhasil diperbarui.' : 'Poli berhasil ditambahkan.', timer: 2000, showConfirmButton: false });
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Terjadi kesalahan saat menyimpan poli.' });
  } finally {
    isSubmitting.value = false;
  }
};

const deletePoli = async (poli) => {
  const result = await Swal.fire({
    title: 'Hapus Poli?',
    text: `Apakah Anda yakin ingin menghapus ${poli.name || 'poli ini'}?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })
  if (!result.isConfirmed) return
  isDeleting.value = true
  errorMessage.value = ''
  try {
    const response = await fetch(`${API_BASE_URL}/api/admin/poli/${poli.id}`, {
      method: 'DELETE',
      headers: { Accept: 'application/json' },
      credentials: 'include',
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result?.message || 'Gagal menghapus poli.');
    await fetchPoli();
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Poli berhasil dihapus.', timer: 2000, showConfirmButton: false });
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Terjadi kesalahan saat menghapus poli.' });
  } finally {
    isDeleting.value = false;
  }
};

onMounted(fetchPoli);
</script>
