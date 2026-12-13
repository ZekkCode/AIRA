<!--
  HALAMAN MANAJEMEN EDUKASI - ADMIN
  CMS untuk mengelola artikel edukasi kesehatan yang muncul di Pusat Edukasi pasien.
  Fitur: Tabel artikel, CRUD, filter kategori, search, rich-text editor modal.
  
  TODO (Backend):
  - Fetch daftar artikel dari API /api/admin/articles
  - CRUD artikel: POST/PUT/DELETE /api/admin/articles
  - Upload gambar cover: POST /api/admin/upload
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Manajemen Edukasi</h1>
        <p class="text-sm text-gray-text mt-1">Kelola artikel dan konten edukasi kesehatan untuk pasien.</p>
      </div>
      <button 
        @click="openCreateModal"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap"
      >
        <Plus class="w-5 h-5" />
        Tulis Artikel
      </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Total Artikel</p>
          <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
            <FileText class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ articles.length }}</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Published</p>
          <div class="w-10 h-10 rounded-xl bg-action/10 flex items-center justify-center">
            <CircleCheck class="w-5 h-5 text-action" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ publishedCount }}</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Draft</p>
          <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
            <FilePen class="w-5 h-5 text-amber-600" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ draftCount }}</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Kategori</p>
          <div class="w-10 h-10 rounded-xl bg-surface flex items-center justify-center">
            <Tags class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">{{ categories.length - 1 }}</p>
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
            placeholder="Cari judul artikel..." 
            class="w-full lg:w-80 pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50"
          />
        </div>
        <div class="flex gap-2 overflow-x-auto pb-1 lg:pb-0 w-full lg:w-auto scrollbar-hide">
          <button 
            v-for="cat in categories" 
            :key="cat"
            @click="activeCategory = cat; currentPage = 1"
            class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all duration-200"
            :class="activeCategory === cat 
              ? 'bg-primary text-white shadow-md shadow-primary/20' 
              : 'bg-gray-50 text-gray-text hover:bg-gray-100 border border-light-border'"
          >
            {{ cat }}
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Artikel</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Kategori</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Penulis</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Tanggal</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="article in paginatedArticles" :key="article.id" class="hover:bg-mint/30 transition-colors group">
              <!-- Artikel (Cover + Title) -->
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-14 h-10 rounded-lg overflow-hidden bg-gray-100 shrink-0">
                    <img :src="article.image" :alt="article.title" class="w-full h-full object-cover" onerror="this.src='/images/Gedung RS Rahman Rahim.webp'" />
                  </div>
                  <div class="min-w-0">
                    <p class="font-semibold text-dark truncate max-w-xs">{{ article.title }}</p>
                    <p class="text-xs text-gray-text truncate max-w-xs">{{ article.readTime }} baca</p>
                  </div>
                </div>
              </td>
              <!-- Kategori -->
              <td class="px-5 py-4 text-center">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold" :class="categoryClass(article.category)">
                  {{ article.category }}
                </span>
              </td>
              <!-- Penulis -->
              <td class="px-5 py-4">
                <p class="font-medium text-dark text-sm">{{ article.author }}</p>
              </td>
              <!-- Tanggal -->
              <td class="px-5 py-4">
                <p class="text-sm text-gray-text">{{ article.date }}</p>
              </td>
              <!-- Status -->
              <td class="px-5 py-4 text-center">
                <span 
                  class="inline-flex px-3 py-1 rounded-full text-xs font-bold"
                  :class="article.status === 'Published' ? 'bg-action/10 text-action' : 'bg-amber-50 text-amber-600'"
                >
                  {{ article.status }}
                </span>
              </td>
              <!-- Aksi -->
              <td class="px-5 py-4 text-center">
                <div class="relative">
                  <button @click="toggleMenu(article.id)" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                    <MoreVertical class="w-4 h-4 text-gray-text" />
                  </button>
                  <div v-if="openMenuId === article.id" class="absolute right-0 top-full mt-1 bg-white border border-light-border rounded-xl shadow-lg z-10 w-44 py-1 animate-fade-in">
                    <button @click="editArticle(article)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-dark hover:bg-gray-50">
                      <Pencil class="w-4 h-4 text-gray-text" /> Edit Artikel
                    </button>
                    <button @click="togglePublish(article)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-dark hover:bg-gray-50">
                      <component :is="article.status === 'Published' ? EyeOff : Eye" class="w-4 h-4 text-gray-text" />
                      {{ article.status === 'Published' ? 'Unpublish' : 'Publish' }}
                    </button>
                    <button @click="deleteArticle(article.id)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-error hover:bg-red-50">
                      <Trash2 class="w-4 h-4" /> Hapus
                    </button>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="p-12 text-center">
        <div class="w-8 h-8 border-4 border-primary/30 border-t-primary rounded-full animate-spin mx-auto mb-4"></div>
        <p class="text-sm text-gray-text">Memuat artikel...</p>
      </div>

      <!-- Empty State -->
      <div v-if="!loading && filteredArticles.length === 0" class="p-12 text-center">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
          <Search class="w-8 h-8 text-gray-400" />
        </div>
        <h3 class="text-lg font-bold text-dark mb-1">Tidak ditemukan</h3>
        <p class="text-sm text-gray-500">Tidak ada artikel yang sesuai dengan pencarian Anda.</p>
      </div>

      <!-- Pagination -->
      <div v-if="filteredArticles.length > 0" class="px-5 py-4 border-t border-light-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-text">Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredArticles.length }} artikel</p>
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

    <!-- Create/Edit Article Modal -->
    <Teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl animate-fade-in-up overflow-hidden max-h-[90vh] flex flex-col">
          <!-- Modal Header -->
          <div class="flex items-center justify-between p-6 border-b border-light-border shrink-0">
            <h3 class="text-lg font-bold text-dark">{{ editingArticle ? 'Edit Artikel' : 'Tulis Artikel Baru' }}</h3>
            <button @click="closeModal" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><X class="w-5 h-5 text-gray-text" /></button>
          </div>
          <!-- Modal Body -->
          <div class="p-6 space-y-4 overflow-y-auto flex-1">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Judul Artikel</label>
              <input v-model="form.title" type="text" placeholder="Masukkan judul artikel..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Kategori</label>
                <select v-model="form.category" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Kategori</option>
                  <option v-for="cat in categories.slice(1)" :key="cat" :value="cat">{{ cat }}</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Estimasi Baca</label>
                <input v-model="form.readTime" type="text" placeholder="cth. 4 min" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">URL Gambar Cover</label>
              <input v-model="form.image" type="text" placeholder="/images/icons/dashboard-user-pusat-edukasi/..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              <div v-if="form.image" class="mt-2 w-full h-32 rounded-xl overflow-hidden bg-gray-50 border border-light-border">
                <img :src="form.image" alt="Preview" class="w-full h-full object-cover" onerror="this.src='/images/Gedung RS Rahman Rahim.webp'" />
              </div>
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Ringkasan (Excerpt)</label>
              <textarea v-model="form.excerpt" rows="3" placeholder="Tulis ringkasan singkat artikel..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none"></textarea>
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Konten Artikel</label>
              <textarea v-model="form.content" rows="8" placeholder="Tulis isi artikel lengkap di sini..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none"></textarea>
            </div>
          </div>
          <!-- Modal Footer -->
          <div class="flex items-center justify-between gap-3 p-6 border-t border-light-border bg-gray-50/50 shrink-0">
            <button @click="saveDraft" class="px-5 py-2.5 text-sm font-semibold text-gray-text border border-light-border rounded-xl hover:bg-gray-100 transition-colors">
              Simpan Draft
            </button>
            <div class="flex gap-3">
              <button @click="closeModal" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">Batal</button>
              <button @click="publishArticle" class="px-5 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
                {{ editingArticle ? 'Simpan & Publish' : 'Publish Artikel' }}
              </button>
            </div>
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
  Search, Plus, MoreVertical, Pencil, Trash2, Eye, EyeOff,
  ChevronLeft, ChevronRight, X,
  FileText, CircleCheck, FilePen, Tags
} from 'lucide-vue-next'
import { api } from '../../../utils/api'
import Swal from 'sweetalert2'

const searchQuery = ref('')
const activeCategory = ref('Semua')
const currentPage = ref(1)
const perPage = 5
const openMenuId = ref(null)
const showModal = ref(false)
const editingArticle = ref(null)
const loading = ref(false)
const errorMessage = ref('')
const categories = ['Semua', 'Jantung', 'Gizi & Diet', 'Kesehatan Mental', 'Lansia', 'Info BPJS']

const form = ref({
  title: '', category: '', readTime: '', image: '', excerpt: '', content: ''
})

const articles = ref([])

const publishedCount = computed(() => articles.value.filter(a => a.status === 'Published').length)
const draftCount = computed(() => articles.value.filter(a => a.status === 'Draft').length)

const filteredArticles = computed(() => {
  const query = searchQuery.value.toLowerCase()
  return articles.value.filter(a => {
    const matchCategory = activeCategory.value === 'Semua' || a.category === activeCategory.value
    const matchSearch = a.title.toLowerCase().includes(query) || a.author.toLowerCase().includes(query)
    return matchCategory && matchSearch
  })
})

const totalPages = computed(() => Math.ceil(filteredArticles.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredArticles.value.length))
const paginatedArticles = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredArticles.value.slice(start, start + perPage)
})

const categoryClass = (cat) => {
  switch (cat) {
    case 'Jantung': return 'bg-red-50 text-error'
    case 'Gizi & Diet': return 'bg-action/10 text-action'
    case 'Kesehatan Mental': return 'bg-purple-50 text-purple-600'
    case 'Lansia': return 'bg-amber-50 text-amber-600'
    case 'Info BPJS': return 'bg-blue-50 text-blue-600'
    default: return 'bg-gray-100 text-gray-text'
  }
}

const toggleMenu = (id) => { openMenuId.value = openMenuId.value === id ? null : id }

const openCreateModal = () => { editingArticle.value = null; form.value = { title: '', category: '', readTime: '', image: '', excerpt: '', content: '' }; showModal.value = true }

const editArticle = (article) => {
  editingArticle.value = article
  form.value = { title: article.title, category: article.category, readTime: article.readTime, image: article.image, excerpt: article.excerpt, content: article.content || '' }
  openMenuId.value = null
  showModal.value = true
}

const closeModal = () => { showModal.value = false; editingArticle.value = null }

const fetchArticles = async () => {
  loading.value = true
  errorMessage.value = ''
  try {
    const result = await api.get('/api/admin/articles')
    articles.value = result?.data || []
  } catch (error) {
    errorMessage.value = error.message || 'Gagal memuat artikel.'
    Swal.fire({ icon: 'error', title: 'Gagal', text: errorMessage.value })
  } finally {
    loading.value = false
  }
}

const togglePublish = async (article) => {
  try {
    const newStatus = article.status === 'Published' ? false : true
    await api.put(`/admin/articles/${article.id}`, { is_published: newStatus })
    await fetchArticles()
    openMenuId.value = null
    Swal.fire({ icon: 'success', title: 'Berhasil', text: newStatus ? 'Artikel berhasil dipublish.' : 'Artikel diunpublish.', timer: 2000, showConfirmButton: false })
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Gagal mengubah status.' })
  }
}

const deleteArticle = async (id) => {
  const result = await Swal.fire({
    title: 'Hapus Artikel?',
    text: 'Artikel yang sudah dihapus tidak bisa dikembalikan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal',
  })
  if (!result.isConfirmed) return
  try {
    await api.delete(`/admin/articles/${id}`)
    await fetchArticles()
    openMenuId.value = null
    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Artikel berhasil dihapus.', timer: 2000, showConfirmButton: false })
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Gagal menghapus artikel.' })
  }
}

const saveDraft = async () => {
  try {
    const payload = {
      title: form.value.title,
      category: form.value.category,
      read_time: form.value.readTime,
      image: form.value.image,
      excerpt: form.value.excerpt,
      content: form.value.content,
      is_published: false,
    }
    if (editingArticle.value) {
      await api.put(`/admin/articles/${editingArticle.value.id}`, payload)
    } else {
      await api.post('/api/admin/articles', payload)
    }
    await fetchArticles()
    closeModal()
    Swal.fire({ icon: 'success', title: 'Berhasil', text: editingArticle.value ? 'Artikel diperbarui.' : 'Artikel disimpan sebagai draft.', timer: 2000, showConfirmButton: false })
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Gagal menyimpan artikel.' })
  }
}

const publishArticle = async () => {
  try {
    const payload = {
      title: form.value.title,
      category: form.value.category,
      read_time: form.value.readTime,
      image: form.value.image,
      excerpt: form.value.excerpt,
      content: form.value.content,
      is_published: true,
    }
    if (editingArticle.value) {
      await api.put(`/admin/articles/${editingArticle.value.id}`, payload)
    } else {
      await api.post('/api/admin/articles', payload)
    }
    await fetchArticles()
    closeModal()
    Swal.fire({ icon: 'success', title: 'Berhasil', text: editingArticle.value ? 'Artikel diperbarui.' : 'Artikel berhasil dipublish!', timer: 2000, showConfirmButton: false })
  } catch (error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Gagal mempublish artikel.' })
  }
}

const handleEscape = (e) => { if (e.key === 'Escape') { openMenuId.value = null; if (showModal.value) closeModal() } }
onMounted(() => { fetchArticles(); document.addEventListener('keydown', handleEscape) })
onUnmounted(() => document.removeEventListener('keydown', handleEscape))
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
