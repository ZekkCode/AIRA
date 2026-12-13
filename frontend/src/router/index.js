import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../views/HomePage.vue'
import DashboardLayout from '../components/layout/DashboardLayout.vue'
import DoctorLayout from '../components/layout/DoctorLayout.vue'
import NurseLayout from '../components/layout/NurseLayout.vue'
import AdminLayout from '../components/layout/AdminLayout.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: HomePage,
  },
  {
    path: '/register',
    name: 'Register',
    component: () => import('../views/RegisterPage.vue'),
  },
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/LoginPage.vue'),
  },
  {
    path: '/ambil-antrean',
    name: 'AmbilAntrean',
    component: () => import('../views/AmbilAntreanPage.vue'),
  },
  {
    path: '/profil-rs',
    name: 'ProfilRS',
    component: () => import('../views/ProfilRSPage.vue'),
  },
  {
    path: '/dashboard',
    redirect: '/login'
  },
  {
    path: '/dashboard/pasien',
    component: DashboardLayout,
    children: [
      {
        path: '',
        name: 'DashboardPasien',
        component: () => import('../views/dashboard/DashboardHome.vue')
      },
      {
        path: 'antrean',
        name: 'DashboardAntrean',
        component: () => import('../views/dashboard/DashboardAntrean.vue')
      },
      {
        path: 'jadwal',
        name: 'DashboardJadwal',
        component: () => import('../views/dashboard/DashboardJadwal.vue')
      },
      {
        path: 'profil',
        name: 'DashboardProfil',
        component: () => import('../views/dashboard/DashboardProfil.vue')
      },
      {
        path: 'kontak',
        name: 'DashboardKontak',
        component: () => import('../views/dashboard/DashboardKontak.vue')
      },
      {
        path: 'edukasi',
        name: 'DashboardEdukasi',
        component: () => import('../views/dashboard/DashboardEdukasi.vue')
      },
      {
        path: 'edukasi/:id',
        name: 'DashboardArtikel',
        component: () => import('../views/dashboard/DashboardArtikel.vue')
      },
      {
        path: 'rekam-medis',
        name: 'DashboardRekamMedis',
        component: () => import('../views/dashboard/DashboardRekamMedis.vue')
      }
    ]
  },
  {
    path: '/dashboard/dokter',
    component: DoctorLayout,
    children: [
      {
        path: '',
        name: 'DoctorHome',
        component: () => import('../views/dashboard/dokter/DoctorHome.vue')
      },
      {
        path: 'antrean',
        name: 'DoctorAntrean',
        component: () => import('../views/dashboard/dokter/DoctorAntrean.vue')
      },
      {
        path: 'jadwal',
        name: 'DoctorJadwal',
        component: () => import('../views/dashboard/dokter/DoctorJadwal.vue')
      },
      {
        path: 'pasien',
        name: 'DoctorPasien',
        component: () => import('../views/dashboard/dokter/DoctorPasien.vue')
      },
      {
        path: 'laporan',
        name: 'DoctorLaporan',
        component: () => import('../views/dashboard/dokter/DoctorLaporan.vue')
      },
      {
        path: 'profil',
        name: 'DoctorProfil',
        component: () => import('../views/dashboard/dokter/DoctorProfil.vue')
      },
      {
        path: 'settings',
        name: 'DoctorSettings',
        component: () => import('../views/dashboard/dokter/DoctorSettings.vue')
      },
      {
        path: 'bantuan',
        name: 'DoctorBantuan',
        component: () => import('../views/dashboard/dokter/DoctorBantuan.vue')
      }
    ]
  },
  {
    path: '/dashboard/perawat',
    component: NurseLayout,
    children: [
      {
        path: '',
        name: 'NurseHome',
        component: () => import('../views/dashboard/perawat/NurseHome.vue')
      },
      {
        path: 'antrean',
        name: 'NurseAntrean',
        component: () => import('../views/dashboard/perawat/NurseAntrean.vue')
      },
      {
        path: 'verifikasi',
        name: 'NurseVerifikasi',
        component: () => import('../views/dashboard/perawat/NurseVerifikasi.vue')
      },
      {
        path: 'pendaftaran',
        name: 'NursePendaftaran',
        component: () => import('../views/dashboard/perawat/NursePendaftaran.vue')
      },
      {
        path: 'manajemen-user',
        name: 'NurseManajemenUser',
        component: () => import('../views/dashboard/perawat/NurseManajemenUser.vue')
      }
    ]
  },
  {
    path: '/dashboard/admin',
    component: AdminLayout,
    children: [
      {
        path: '',
        name: 'AdminHome',
        component: () => import('../views/dashboard/admin/AdminHome.vue')
      },
      {
        path: 'users',
        name: 'AdminUsers',
        component: () => import('../views/dashboard/admin/AdminUsers.vue')
      },
      {
        path: 'poli',
        name: 'AdminPoli',
        component: () => import('../views/dashboard/admin/AdminPoli.vue')
      },
      {
        path: 'jadwal',
        name: 'AdminJadwal',
        component: () => import('../views/dashboard/admin/AdminJadwal.vue')
      },
      {
        path: 'settings',
        name: 'AdminSettings',
        component: () => import('../views/dashboard/admin/AdminSettings.vue')
      },
      {
        path: 'laporan',
        name: 'AdminLaporan',
        component: () => import('../views/dashboard/admin/AdminLaporan.vue')
      },
      {
        path: 'edukasi',
        name: 'AdminEdukasi',
        component: () => import('../views/dashboard/admin/AdminEdukasi.vue')
      }
    ]
  },
  {
    path: '/live-monitor',
    name: 'LiveMonitor',
    component: () => import('../views/LiveMonitorFullPage.vue'),
    meta: { requiresAuth: false },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (to.hash) {
      // Cross-page hash navigation (misal dari /profil-rs ke /#lokasi):
      // Sembunyikan konten dulu supaya user TIDAK lihat halaman dari atas.
      // Setelah elemen ditemukan & scroll di-set, baru tampilkan lagi.
      const isCrossPage = from.path !== to.path
      if (isCrossPage) {
        const app = document.getElementById('aria-app')
        if (app) app.style.opacity = '0'
      }

      return new Promise((resolve) => {
        const maxWait = 2000
        const interval = 20
        let waited = 0

        const check = () => {
          const el = document.querySelector(to.hash)
          if (el) {
            // Elemen ditemukan — loncat instant, lalu tampilkan kembali
            resolve({ el: to.hash, behavior: 'instant' })
            // Tampilkan kembali setelah browser selesai scroll
            requestAnimationFrame(() => {
              const app = document.getElementById('aria-app')
              if (app) app.style.opacity = '1'
            })
          } else if (waited < maxWait) {
            waited += interval
            setTimeout(check, interval)
          } else {
            resolve({ top: 0 })
            const app = document.getElementById('aria-app')
            if (app) app.style.opacity = '1'
          }
        }
        check()
      })
    }
    // Selalu paksa scroll ke paling atas (halaman awal) pas ganti route / refresh
    return { top: 0 }
  },
})

router.beforeEach((to, from, next) => {
  const isAuthenticated = localStorage.getItem('isAuthenticated') === 'true'
  const userRole = localStorage.getItem('userRole')

  // Tangani akses langsung ke /dashboard atau /dashboard/
  if (to.path === '/dashboard' || to.path === '/dashboard/') {
    if (isAuthenticated && userRole) {
      return next({ path: `/dashboard/${userRole}` })
    } else {
      return next({ name: 'Login' })
    }
  }

  // Cek apakah route ini termasuk ke dalam dashboard
  if (to.path.startsWith('/dashboard')) {
    // Jika tidak terautentikasi, paksa masuk ke login
    if (!isAuthenticated) {
      return next({ name: 'Login' })
    }

    // Jika terautentikasi, periksa kesesuaian role
    if (to.path.startsWith('/dashboard/admin') && userRole !== 'admin') {
      return next({ path: `/dashboard/${userRole}` })
    }
    if (to.path.startsWith('/dashboard/dokter') && userRole !== 'dokter') {
      return next({ path: `/dashboard/${userRole}` })
    }
    if (to.path.startsWith('/dashboard/perawat') && userRole !== 'perawat') {
      return next({ path: `/dashboard/${userRole}` })
    }
    if (to.path.startsWith('/dashboard/pasien') && userRole !== 'pasien') {
      return next({ path: `/dashboard/${userRole}` })
    }
  }

  // Jika user sudah login dan mencoba mengakses halaman login/register, redirect ke dashboard masing-masing
  if (isAuthenticated && (to.name === 'Login' || to.name === 'Register')) {
    return next({ path: `/dashboard/${userRole}` })
  }

  next()
})

export default router
