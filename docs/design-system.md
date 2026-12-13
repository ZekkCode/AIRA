# 🎨 ARIA Design System — Panduan Konsistensi UI

> **Proyek:** ARIA (Antrean Instan Rawat Jalan)
> **RS Umum Rahman Rahim — Sidoarjo, Jawa Timur**
> **Stack:** Vue.js 3 + Tailwind CSS + MVC Architecture

---

## 1. 🎨 Color Palette

| Token Name           | Hex       | Tailwind Config Key   | Usage                                      |
|----------------------|-----------|-----------------------|--------------------------------------------|
| **Primary Emerald**  | `#006C47` | `primary`             | Navbar, headings, primary actions, accents  |
| **Action Emerald**   | `#15C283` | `action`              | CTA buttons, active states, highlights      |
| **Soft Mint Bg**     | `#F4FBF3` | `mint`                | Section backgrounds, card fills             |
| **Secondary Surface**| `#EEF6EE` | `surface`             | Subtle backgrounds, hover states            |
| **Status Error**     | `#BA1A1A` | `error`               | Error states, "Dibatalkan" chip             |
| **White**            | `#FFFFFF` | (default)             | Card backgrounds, text on dark bg           |
| **Dark Text**        | `#1A1A1A` | `dark`                | Primary body text                           |
| **Gray Text**        | `#6B7280` | `gray`                | Subtitles, descriptions                     |
| **Light Border**     | `#E5E7EB` | `border`              | Card borders, dividers                      |

### Gradient
```css
/* Hero section gradient overlay */
background: linear-gradient(135deg, #006C47 0%, #15C283 100%);
```

---

## 2. 📝 Typography — Manrope

**Font Family:** [Manrope](https://fonts.google.com/specimen/Manrope) (Google Fonts)

| Style         | Size   | Weight     | Tailwind Class                          | Usage                        |
|---------------|--------|------------|-----------------------------------------|------------------------------|
| **H1**        | 40px   | Bold (700) | `text-[40px] font-bold`                 | Hero headlines               |
| **H2**        | 32px   | SemiBold   | `text-[32px] font-semibold`             | Section titles               |
| **H3**        | 24px   | SemiBold   | `text-[24px] font-semibold`             | Sub-section titles, card titles |
| **Body-LG**   | 18px   | Regular    | `text-lg font-normal`                   | Descriptions, paragraphs     |
| **Body-MD**   | 16px   | Regular    | `text-base font-normal`                 | General body text            |
| **Caption**   | 12px   | Medium     | `text-xs font-medium`                   | Timestamps, labels, metadata |

---

## 3. 🧩 Interactive Elements

### Buttons

| Variant              | Style                                                                 |
|----------------------|-----------------------------------------------------------------------|
| **Primary Action**   | `bg-action text-white rounded-full px-6 py-3 font-semibold`          |
| **Secondary Action** | `border border-action text-action bg-white rounded-full px-6 py-3`   |
| **Ghost / Link**     | `text-action underline hover:text-primary`                           |

### Status Chips

| Status         | Style                                                               |
|----------------|---------------------------------------------------------------------|
| **Selesai**    | `bg-green-100 text-green-700` with green dot `●`                    |
| **Menunggu**   | `bg-gray-100 text-gray-700` with gray dot `●`                      |
| **Dibatalkan** | `bg-red-100 text-red-700` with red dot `●`                         |

### Input Fields

| State     | Style                                                                    |
|-----------|--------------------------------------------------------------------------|
| Default   | `border border-gray-300 rounded-xl px-4 py-3 placeholder:text-gray-400` |
| Focus     | `border-2 border-action outline-none ring-0`                            |

### Cards

```
rounded-2xl bg-white border border-gray-200 shadow-sm p-6
hover:shadow-md transition-shadow duration-300
```

---

## 4. 📐 Layout & Spacing

| Property         | Value                                    |
|------------------|------------------------------------------|
| **Max Width**    | `max-w-7xl` (1280px)                     |
| **Container**    | `mx-auto px-4 sm:px-6 lg:px-8`          |
| **Section Gap**  | `py-16 lg:py-20`                         |
| **Card Gap**     | `gap-6` or `gap-8`                       |
| **Border Radius**| Cards: `rounded-2xl`, Buttons: `rounded-full`, Inputs: `rounded-xl` |

---

## 5. 🏗️ Component Breakdown (Homepage)

### 5.1 Navbar
- **Fixed top**, white bg with subtle shadow
- Logo RS Umum Rahman Rahim (left)
- Nav links: `Sistem ARIA` | `Jadwal Poli` | `Pantau Antrean` | `Profil RS` | `Bantuan` | `Kontak`
- Right side: `Masuk` (ghost) + `Ambil Antrean` (primary CTA pill button)

### 5.2 Hero Section
- **Left**: H1 headline "Antrean Rawat Jalan Lebih Mudah dengan **AIRA.**"
- Subtitle paragraph
- Stats row: `12+ Poliklinik` | `30+ Dokter Spesialis` | `24/7 IGD & Akses` | `Real-time Sistem Pantau`
- Two CTA buttons: `Ambil Antrean Sekarang` (primary) + `Cara Kerja ARIA` (secondary)
- **Right**: Doctor photo with queue card overlay `A-024`
- Background: `bg-mint` (Soft Mint)

### 5.3 Cara Mudah Menggunakan ARIA (How-It-Works)
- 4 numbered steps in horizontal cards with icons
- Steps: `Pilih Poli` → `Pilih Jadwal` → `Ambil Antrean` → `Pantau Giliran`
- Connected by dashed lines / arrows between steps
- Green numbered circles (1-4)

### 5.4 Fitur Utama Sistem ARIA
- 6 feature cards in 3×2 grid
- Each card: icon + title + description
- Features: Cek Jadwal Dokter, Ambil Antrean Online, Pantau Real-time, Riwayat Kunjungan, Status Farmasi, Notifikasi Pengingat

### 5.5 Jadwal Poli Hari Ini
- Header with "Lihat Semua Jadwal →" link
- 6 poli cards in 3×2 grid
- Each card: Poli name, Doctor name, status chip (Tersedia/Penuh), patient count, `Ambil Antrean` button
- Cards: Poli Anak, Poli Kandungan, Penyakit Dalam, Poli Gigi, Poli Jantung, Poli Orthopedi

### 5.6 Live Monitor Antrean
- Real-time queue monitor preview
- Patient info: name, doctor, date
- Current number `A-012` and your number `A-018`
- "Estimasi Waktu Tunggu: ± 10 Menit" indicator
- Green accent border/highlight

### 5.7 Terhubung Lebih Dekat dengan Kami (About/CTA)
- Left: Hospital exterior photo with location badge
- Right: Description text + `Pelajari Profil Lengkap RS` button

### 5.8 Bantuan & Pertanyaan (FAQ)
- Accordion-style FAQ
- 3 questions with expandable answers
- First item expanded by default

### 5.9 Lokasi & Kontak
- Left: Address info, phone/fax, two action buttons (`Petunjuk Arah`, `Hubungi CS`)
- Right: Map embed placeholder

### 5.10 Footer
- Dark green `bg-primary` background
- 4 columns: Brand info | Sumber Daya Pasien | Hubungi Kami | Penting
- Bottom: Copyright text

---

## 6. 📁 MVC Folder Structure

```
ARIA/
├── public/
│   ├── index.html
│   └── images/               ← Semua aset gambar
│       ├── logo.png
│       ├── doctor-hero.png
│       ├── hospital-exterior.png
│       └── icons/
│           ├── icon-poli.svg
│           ├── icon-jadwal.svg
│           └── ...
│
├── src/
│   ├── main.js               ← Entry point Vue app
│   ├── App.vue               ← Root component + <router-view>
│   │
│   ├── assets/
│   │   └── styles/
│   │       └── tailwind.css   ← Tailwind directives + custom utilities
│   │
│   ├── router/
│   │   └── index.js           ← Vue Router config
│   │
│   ├── models/                ← 📦 MODEL layer (data & business logic)
│   │   ├── Poli.js            ← Poli data model
│   │   ├── Dokter.js          ← Dokter data model
│   │   ├── Antrean.js         ← Antrean data model
│   │   └── FAQ.js             ← FAQ data model
│   │
│   ├── controllers/           ← 🎛️ CONTROLLER layer (logic & state)
│   │   ├── HomeController.js  ← Homepage logic, data fetching
│   │   ├── AntreanController.js
│   │   └── PoliController.js
│   │
│   ├── views/                 ← 👁️ VIEW layer (pages)
│   │   ├── HomePage.vue       ← Landing page
│   │   ├── JadwalPoliPage.vue
│   │   ├── PantauAntreanPage.vue
│   │   └── ProfilRSPage.vue
│   │
│   └── components/            ← 🧱 Reusable UI components
│       ├── layout/
│       │   ├── Navbar.vue
│       │   └── Footer.vue
│       ├── home/
│       │   ├── HeroSection.vue
│       │   ├── HowItWorks.vue
│       │   ├── FeaturesGrid.vue
│       │   ├── PoliSchedule.vue
│       │   ├── LiveMonitor.vue
│       │   ├── AboutCTA.vue
│       │   ├── FAQSection.vue
│       │   └── LocationContact.vue
│       └── shared/
│           ├── ButtonPrimary.vue
│           ├── ButtonSecondary.vue
│           ├── StatusChip.vue
│           ├── CardPoli.vue
│           └── SectionTitle.vue
│
├── tailwind.config.js         ← Custom colors, fonts, etc.
├── postcss.config.js
├── vite.config.js
├── package.json
└── README.md
```

---

## 7. 🔤 Tailwind Config Reference

```javascript
// tailwind.config.js
export default {
  content: ['./index.html', './src/**/*.{vue,js,ts}'],
  theme: {
    extend: {
      fontFamily: {
        manrope: ['Manrope', 'sans-serif'],
      },
      colors: {
        primary: '#006C47',
        action: '#15C283',
        mint: '#F4FBF3',
        surface: '#EEF6EE',
        error: '#BA1A1A',
        dark: '#1A1A1A',
      },
      borderRadius: {
        '2xl': '1rem',
        '3xl': '1.5rem',
      },
    },
  },
  plugins: [],
}
```

---

## 8. ✅ Design Consistency Checklist

- [ ] Semua teks menggunakan font **Manrope**
- [ ] Warna primer hanya dari palette yang didefinisikan
- [ ] Semua button menggunakan `rounded-full`
- [ ] Cards menggunakan `rounded-2xl` + `shadow-sm`
- [ ] Section spacing konsisten `py-16 lg:py-20`
- [ ] Container max-width `max-w-7xl`
- [ ] Status chips menggunakan komponen `StatusChip.vue`
- [ ] Semua icon konsisten (PNG dari `/images/icons/` atau SVG inline)
- [ ] Responsive breakpoints: Mobile first → `sm` → `md` → `lg` → `xl`
- [ ] Hover effects pada semua interactive elements
