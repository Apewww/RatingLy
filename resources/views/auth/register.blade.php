<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru · RatingLy</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" sizes="any" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAFAFA] text-[#09090B] antialiased flex flex-col justify-center items-center p-4 hero-dot-grid">
    <div class="w-full max-w-sm space-y-5">
        <div class="bg-white border border-[#E4E4E7] rounded-lg overflow-hidden shadow-xs">
            <div class="px-5 py-4 border-b border-[#E4E4E7] flex items-center justify-between">
                <a href="{{ route('home') }}">
                    <x-admin.logo size="sm" />
                </a>
                <a href="{{ route('home') }}" class="text-xs text-[#71717A] hover:text-[#09090B] inline-flex items-center gap-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    Beranda
                </a>
            </div>

            <div class="p-5 space-y-4">
                <div>
                    <h1 class="text-base font-semibold text-[#09090B]">Buat Akun Baru</h1>
                    <p class="text-xs text-[#71717A] mt-0.5">Daftar sebagai Member untuk menulis ulasan, unggah struk 1.5x, dan simpan tempat.</p>
                </div>

                @if($errors->any())
                    <div class="p-3 rounded-md bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}" class="space-y-3">
                    @csrf
                    <div class="space-y-1">
                        <label for="name" class="text-xs font-medium text-[#09090B]">Nama Lengkap</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Nama lengkap"
                            class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                        >
                    </div>

                    <div class="space-y-1">
                        <label for="email" class="text-xs font-medium text-[#09090B]">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@email.com"
                            class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                        >
                    </div>

                    <div class="space-y-1">
                        <label for="password" class="text-xs font-medium text-[#09090B]">Kata Sandi</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                        >
                    </div>

                    <div class="space-y-1">
                        <label for="password_confirmation" class="text-xs font-medium text-[#09090B]">Konfirmasi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="Ulangi kata sandi"
                            class="w-full h-9 px-3 rounded-md border border-[#E4E4E7] text-xs text-[#09090B] placeholder:text-[#71717A] focus:outline-none focus:border-[#18181B]"
                        >
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center w-full h-9 px-4 rounded-md text-sm font-medium bg-[#18181B] text-white hover:bg-[#27272A] border border-[#18181B] transition-colors cursor-pointer"
                    >
                        Daftar
                    </button>
                </form>

                <p class="text-center text-xs text-[#71717A] pt-2 border-t border-[#E4E4E7]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-[#B84A27] font-medium hover:underline">Masuk</a>
                </p>
            </div>
        </div>

        <p class="text-center font-mono-tabular text-[11px] text-[#71717A]">
            © {{ date('Y') }} RatingLy · Platform Ulasan Multi-Kriteria
        </p>
    </div>
</body>
</html>
