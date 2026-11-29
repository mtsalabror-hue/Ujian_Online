// Handler dropdown sidebar (.dropdown-btn) dan tombol hamburger
// (#toggleSidebar / [data-sidebar-toggle]) TIDAK ada di file ini lagi.
//
// Satu-satunya handler yang aktif ada di
// resources/views/partials/scripts.blade.php (jQuery):
// - klik .dropdown-btn -> toggle .submenu.show + putar panah
// - klik #toggleSidebar / [data-sidebar-toggle] -> buka/tutup sidebar
// - klik menu di dalam drawer HP -> tutup drawer
//
// Jangan tambah handler yang sama di sini: dua handler yang men-toggle
// class yang sama dalam satu klik akan saling membatalkan (buka lalu
// langsung tutup lagi), itulah yang membuat Data Master tidak bisa diklik.
