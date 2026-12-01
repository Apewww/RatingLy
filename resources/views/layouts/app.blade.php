<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RatingLy - Platform Ulasan Tempat & Kuliner Multi-Kriteria')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background-color: #080B12; color: #F8FAFC; }
        .surface-card { background-color: #101624; border: 1px solid #263149; }
        .btn-accent { background: linear-gradient(135deg, #438BFF 0%, #7957FF 100%); }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased"
      x-data="{
          roleMode: 'member',
          authPromptOpen: false,
          reportModalOpen: false,
          reportPreview: '',
          reportReason: '',
          reportNotes: '',
          reportSubmittedMessage: '',
          bookmarkedIds: [1],
          toggleBookmark(id) {
              if (this.roleMode === 'guest') {
                  this.authPromptOpen = true;
                  return;
              }
              if (this.bookmarkedIds.includes(id)) {
                  this.bookmarkedIds = this.bookmarkedIds.filter(item => item !== id);
              } else {
                  this.bookmarkedIds.push(id);
              }
          },
          openReport(preview) {
              if (this.roleMode === 'guest') {
                  this.authPromptOpen = true;
                  return;
              }
              this.reportPreview = preview;
              this.reportReason = '';
              this.reportNotes = '';
              this.reportModalOpen = true;
          },
          submitReport() {
              if (!this.reportReason) return;
              this.reportModalOpen = false;
              this.reportSubmittedMessage = 'Laporan ulasan tercatat (' + this.reportReason + ') — mode tampilan UI.';
          }
      }">

    <header class="sticky top-0 z-40 border-b border-[#263149] bg-[#080B12]/95 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-7">
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg btn-accent text-sm font-extrabold">R</span>
                    <span>RatingLy</span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-300">
                    <a href="{{ route('home') }}" class="hover:text-white {{ request()->routeIs('home') ? 'text-[#438BFF]' : '' }}">Beranda</a>
                    <a href="{{ route('explore') }}" class="hover:text-white {{ request()->routeIs('explore') ? 'text-[#438BFF]' : '' }}">Eksplorasi</a>
                    <a href="{{ route('categories.index') }}" class="hover:text-white {{ request()->routeIs('categories.*') ? 'text-[#438BFF]' : '' }}">Kategori</a>
                    <a href="{{ route('about') }}" class="hover:text-white {{ request()->routeIs('about') ? 'text-[#438BFF]' : '' }}">Tentang Kami</a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5">
                <!-- Simulasi Peran UI (Guest / Member / Admin) -->
                <select x-model="roleMode"
                        class="rounded-lg bg-[#101624] border border-[#263149] px-2.5 py-1.5 text-xs text-slate-200">
                    <option value="guest">Role: Guest</option>
                    <option value="member">Role: Member</option>
                    <option value="admin">Role: Admin</option>
                </select>

                <a href="{{ route('bookmarks.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg surface-card text-xs font-medium text-slate-200 hover:border-[#438BFF]">
                    <span>Favorit</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-[#438BFF]/20 text-[#438BFF] font-bold" x-text="bookmarkedIds.length"></span>
                </a>

                <a href="{{ route('profile.index') }}"
                   class="px-3 py-1.5 rounded-lg surface-card text-xs font-medium text-slate-200 hover:border-[#438BFF]">
                    Profil
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-1.5 rounded-lg border border-[#263149] text-xs font-semibold text-slate-200 hover:bg-white/5">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="px-3 py-1.5 rounded-lg btn-accent text-xs font-semibold text-white">
                    Daftar
                </a>
            </div>
        </div>
    </header>

    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4" x-show="reportSubmittedMessage" x-cloak>
        <div class="flex items-center justify-between rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            <span x-text="reportSubmittedMessage"></span>
            <button type="button" @click="reportSubmittedMessage = ''" class="text-xs underline">Tutup</button>
        </div>
    </div>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <footer class="border-t border-[#263149] bg-[#080B12] py-6 text-center text-xs text-slate-400">
        RatingLy &copy; {{ date('Y') }} — Mode Tampilan UI (Tanpa Query Database).
    </footer>

    <!-- Modal Prompt Login untuk Guest -->
    <div x-show="authPromptOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
        <div @click.outside="authPromptOpen = false" class="w-full max-w-md rounded-2xl surface-card p-6 space-y-4">
            <h3 class="text-lg font-bold text-white">Akses Khusus Member</h3>
            <p class="text-sm text-slate-300">
                Ubah role ke <strong class="text-white">Member</strong> di pojok kanan atas atau buka halaman Masuk/Daftar untuk menguji fitur member.
            </p>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="authPromptOpen = false" class="px-4 py-2 rounded-lg border border-[#263149] text-xs text-slate-300">Tutup</button>
                <button type="button" @click="roleMode = 'member'; authPromptOpen = false" class="px-4 py-2 rounded-lg btn-accent text-xs font-semibold text-white">Jadi Member</button>
            </div>
        </div>
    </div>

    <!-- Modal Pelaporan Ulasan -->
    <div x-show="reportModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
        <div @click.outside="reportModalOpen = false" class="w-full max-w-lg rounded-2xl surface-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Laporkan Ulasan Bermasalah</h3>
                <button type="button" @click="reportModalOpen = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>

            <p class="text-xs text-slate-400 bg-[#080B12] border border-[#263149] rounded-lg p-3" x-text="reportPreview"></p>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Alasan Pelanggaran</label>
                    <select x-model="reportReason"
                            class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white">
                        <option value="">-- Pilih alasan pelanggaran --</option>
                        <option value="Spam atau Promosi Berlebihan">Spam atau Promosi Berlebihan</option>
                        <option value="Informasi Palsu atau Menyesatkan">Informasi Palsu atau Menyesatkan</option>
                        <option value="Ujaran Kebencian atau SARA">Ujaran Kebencian atau SARA</option>
                        <option value="Konten Kasar atau Tidak Pantas">Konten Kasar atau Tidak Pantas</option>
                        <option value="Bukti Struk Tidak Relevan">Bukti Struk Tidak Relevan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Keterangan Tambahan (Opsional)</label>
                    <textarea x-model="reportNotes" rows="3" placeholder="Tuliskan detail pelanggaran..."
                              class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="reportModalOpen = false" class="px-4 py-2 rounded-lg border border-[#263149] text-sm text-slate-300">Batal</button>
                    <button type="button" @click="submitReport()" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-sm font-semibold text-white">Kirim Laporan</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>