# FreshWash Design System

Dokumentasi design tokens dan komponen UI untuk project FreshWash.

---

## Struktur Folder

```
design-system/
├── tokens.css      ← Semua CSS variables (warna, spacing, radius, dll)
├── base.css        ← Reset, body, tipografi, helper classes
├── components.css  ← Semua reusable UI components
├── layout.css      ← Navbar, sidebar user, grid, section, footer
├── admin.css       ← Komponen khusus panel admin
└── README.md       ← Dokumentasi ini
```

**Entry points:**
- `style.css` → untuk halaman user/publik (index, login, dashboard, order, tracking)
- `admin/admin.css` → untuk panel admin

---

## Color Palette

| Token | Value | Kegunaan |
|---|---|---|
| `--color-primary` | `#2563eb` | Warna utama, tombol, link aktif |
| `--color-primary-dark` | `#1d4ed8` | Hover state primary |
| `--color-primary-light` | `#eff6ff` | Background highlight, badge |
| `--color-primary-mid` | `#bfdbfe` | Ring/glow effect |
| `--color-text` | `#1e293b` | Teks utama |
| `--color-muted` | `#64748b` | Teks sekunder, label |
| `--color-border` | `#e2e8f0` | Border semua elemen |
| `--color-bg` | `#f8fafc` | Background halaman |
| `--color-white` | `#ffffff` | Card, navbar, input |
| `--color-success-bg` | `#dcfce7` | Badge/status hijau |
| `--color-warning-bg` | `#fef9c3` | Badge/status kuning |
| `--color-danger-bg` | `#fee2e2` | Badge/status merah |
| `--color-dark` | `#0f172a` | Sidebar admin |

---

## Typography

| Token | Value |
|---|---|
| `--font-family` | `'Inter', sans-serif` |
| `--font-size-xs` | `11px` |
| `--font-size-sm` | `12px` |
| `--font-size-base` | `14px` |
| `--font-size-md` | `15px` |
| `--font-size-lg` | `16px` |
| `--font-size-xl` | `18px` |
| `--font-size-3xl` | `24px` |
| `--font-size-4xl` | `32px` |
| `--font-size-hero` | `52px` |

---

## Spacing

Skala spacing dari `--space-1` (4px) sampai `--space-18` (72px).

```css
--space-1: 4px   --space-4: 16px  --space-8: 32px
--space-2: 8px   --space-5: 20px  --space-9: 36px
--space-3: 12px  --space-6: 24px  --space-10: 40px
```

---

## Border Radius

| Token | Value | Kegunaan |
|---|---|---|
| `--radius-sm` | `7px` | Select, elemen kecil |
| `--radius-md` | `8px` | Button, input, sidebar item |
| `--radius-lg` | `12px` | Card utama (default `--radius`) |
| `--radius-xl` | `16px` | Card besar, modal |
| `--radius-2xl` | `20px` | Auth card |
| `--radius-full` | `9999px` | Badge, progress bar, pill |

---

## Shadows

| Token | Kegunaan |
|---|---|
| `--shadow-sm` | Navbar |
| `--shadow` | Card default |
| `--shadow-md` | Button hover |
| `--shadow-lg` | Tracking box |
| `--shadow-xl` | Auth card |
| `--shadow-modal` | Modal overlay |

---

## Buttons

```html
<button class="btn btn-primary">Primary</button>
<button class="btn btn-outline">Outline</button>
<button class="btn btn-white">White</button>
<button class="btn btn-ghost">Ghost</button>
<button class="btn btn-danger">Danger</button>
<button class="btn btn-success">Success</button>

<!-- Sizes -->
<button class="btn btn-primary btn-sm">Small</button>
<button class="btn btn-primary btn-full">Full Width</button>
```

---

## Badges

```html
<span class="badge badge-blue">Dicuci</span>
<span class="badge badge-yellow">Disetrika</span>
<span class="badge badge-green">Selesai</span>
<span class="badge badge-orange">Pending</span>
<span class="badge badge-red">Dibatalkan</span>
<span class="badge badge-gray">Draft</span>
```

---

## Cards

```html
<div class="card">Konten card</div>
<div class="stat-card">Stat card</div>
<div class="table-card">Table card (admin)</div>
```

---

## Forms

```html
<div class="form-group">
  <label>Label</label>
  <input type="text" placeholder="...">
</div>

<div class="form-group">
  <label>Select</label>
  <select>...</select>
</div>

<div class="form-group">
  <label>Textarea</label>
  <textarea></textarea>
</div>
```

---

## Grid

```html
<div class="grid-2">...</div>  <!-- 2 kolom -->
<div class="grid-3">...</div>  <!-- 3 kolom -->
<div class="grid-4">...</div>  <!-- 4 kolom (admin stats) -->
```

---

## Catatan Pengembangan Selanjutnya

- Untuk responsive/mobile: tambahkan media queries di `layout.css` dan `components.css`
- Breakpoint yang disarankan: `768px` (tablet), `480px` (mobile)
- Sidebar mobile: gunakan drawer/overlay pattern
- Grid mobile: semua grid collapse ke 1 kolom di `< 768px`
