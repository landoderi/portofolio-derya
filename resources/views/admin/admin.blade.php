<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Pesan Masuk</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#050505] text-neutral-200 antialiased min-h-screen">

    <!-- Navbar Admin -->
    <header class="border-b border-neutral-800 bg-[#050505]/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#80FF00] flex items-center justify-center text-xs font-extrabold text-black">A</div>
                <span class="text-lg font-bold text-white">Admin Dashboard <span class="text-[#80FF00]">/ Derya</span></span>
            </div>
            <a href="/" class="px-4 py-2 rounded-xl bg-neutral-900 border border-neutral-800 text-xs font-semibold text-neutral-300 hover:border-[#80FF00] transition">
                Kembali ke Portofolio
            </a>
        </div>
        <div class="flex items-center gap-3">
                <a href="/" class="px-4 py-2 rounded-xl bg-neutral-900 border border-neutral-800 text-xs font-semibold text-neutral-300 hover:border-[#80FF00] transition">
                    Lihat Web
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs font-semibold text-rose-400 hover:bg-rose-500 hover:text-white transition">
                        Logout
                    </button>
                </form>
            </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Pesan Masuk dari Pengunjung</h1>
                <p class="text-sm text-neutral-400 mt-1">Daftar pesan yang dikirim melalui formulir kontak portofolio.</p>
            </div>
            <div class="px-4 py-2 rounded-xl bg-neutral-900 border border-neutral-800 text-xs font-semibold text-[#80FF00]">
                Total Pesan: {{ $messages->count() }}
            </div>
        </div>

        <!-- Tabel Pesan -->
        <div class="bg-neutral-950 border border-neutral-800 rounded-2xl overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-800 bg-neutral-900/50 text-xs font-semibold uppercase tracking-wider text-neutral-400">
                            <th class="p-4 sm:p-5">Pengirim</th>
                            <th class="p-4 sm:p-5">Subjek</th>
                            <th class="p-4 sm:p-5">Pesan</th>
                            <th class="p-4 sm:p-5">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-800/60 text-sm">
                        @forelse($messages as $msg)
                            <tr class="hover:bg-neutral-900/40 transition">
                                <td class="p-4 sm:p-5 align-top">
                                    <div class="font-semibold text-white">{{ $msg->name }}</div>
                                    <div class="text-xs text-[#80FF00] mt-0.5">{{ $msg->email }}</div>
                                </td>
                                <td class="p-4 sm:p-5 align-top text-neutral-200 font-medium">
                                    {{ $msg->subject }}
                                </td>
                                <td class="p-4 sm:p-5 align-top text-neutral-400 max-w-md">
                                    <p class="line-clamp-2">{{ $msg->message }}</p>
                                </td>
                                <td class="p-4 sm:p-5 align-top text-xs text-neutral-500 whitespace-nowrap">
                                    {{ $msg->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-10 text-center text-neutral-500">
                                    Belum ada pesan yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>