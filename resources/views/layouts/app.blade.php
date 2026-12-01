<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RatingLy - Platform Ulasan Tempat & Kuliner Multi-Kriteria')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            background-color: #080B12;
            color: #F8FAFC;
        }
        .surface-card {
            background-color: #101624;
            border: 1px solid #263149;
        }
        .btn-accent {
            background: linear-gradient(135deg, #438BFF 0%, #7957FF 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased"
      x-data="{
          authPromptOpen: false,
          reportModalOpen: false,
          reportActionUrl: '',
          reportReviewPreview: '',
          bookmarkCount: {{ auth()->check() ? auth()->user()->bookmarks()->count() : 0 }},
          openReport(url, preview) {
              @auth
                  this.reportActionUrl = url;
                  this.reportReviewPreview = preview;
                  this.reportModalOpen = true;
              @else
                  this.authPromptOpen = true;
              @endauth
          }
      }">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 border-b border-[#263149] bg-[#080B12]/95 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8">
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

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('bookmarks.index') }}"
                       class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-lg surface-card text-xs font-medium text-slate-200 hover:border-[#438BFF]">
                        <span>Favorit</span>
                        <span class="px-1.5 py-0.5 rounded-full bg-[#438BFF]/20 text-[#438BFF] font-bold" x-text="bookmarkCount"></span>
                    </a>

                    <a href="{{ route('profile.index') }}"
                       class="px-3 py-2 rounded-lg surface-card text-xs font-medium text-slate-200 hover:border-[#438BFF]">
                        {{ auth()->user()->name }}
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded-lg bg-amber-500/15 border border-amber-500/40 text-xs font-semibold text-amber-300">
                            Admin Panel
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-2 rounded-lg border border-[#263149] text-xs font-medium text-slate-300 hover:text-white hover:bg-white/5">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 rounded-lg border border-[#263149] text-xs font-semibold text-slate-200 hover:bg-white/5">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3.5 py-2 rounded-lg btn-accent text-xs font-semibold text-white">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Message -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#263149] bg-[#080B12] py-6 text-center text-xs text-slate-400">
        RatingLy &copy; {{ date('Y') }} — Platform Aggregator Ulasan Tempat & Kuliner Multi-Kriteria.
    </footer>

    <!-- Modal Prompt Login untuk Guest -->
    <div x-show="authPromptOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
        <div @click.outside="authPromptOpen = false" class="w-full max-w-md rounded-2xl surface-card p-6 space-y-4">
            <h3 class="text-lg font-bold text-white">Login Diperlukan</h3>
            <p class="text-sm text-slate-300">
                Masuk atau daftar sebagai Member terlebih dahulu untuk melakukan upvote ulasan, menyimpan tempat favorit, atau melaporkan ulasan.
            </p>
            <div class="flex justify-end gap-3 pt-2">
                <button @click="authPromptOpen = false" type="button"
                        class="px-4 py-2 rounded-lg border border-[#263149] text-sm text-slate-300">
                    Batal
                </button>
                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-lg border border-[#438BFF]/50 text-sm font-semibold text-[#438BFF]">
                    Daftar
                </a>
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-lg btn-accent text-sm font-semibold text-white">
                    Masuk
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Pelaporan Ulasan (Report Review) -->
    <div x-show="reportModalOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
        <div @click.outside="reportModalOpen = false" class="w-full max-w-lg rounded-2xl surface-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Laporkan Ulasan Bermasalah</h3>
                <button @click="reportModalOpen = false" type="button" class="text-slate-400 hover:text-white">&times;</button>
            </div>

            <p class="text-xs text-slate-400 bg-[#080B12] border border-[#263149] rounded-lg p-3" x-text="reportReviewPreview"></p>

            <form method="POST" :action="reportActionUrl" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Alasan Pelanggaran</label>
                    <select name="reason" required
                            class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white focus:border-[#438BFF] focus:outline-none">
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
                    <textarea name="notes" rows="3" placeholder="Tuliskan detail pelanggaran jika diperlukan..."
                              class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white focus:border-[#438BFF] focus:outline-none"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button @click="reportModalOpen = false" type="button"
                            class="px-4 py-2 rounded-lg border border-[#263149] text-sm text-slate-300">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-sm font-semibold text-white">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>