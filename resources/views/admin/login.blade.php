<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Derya.dev</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-[#050505] text-neutral-200 antialiased min-h-screen flex items-center justify-center p-6">

    <!-- Background Glow -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none flex items-center justify-center">
        <div class="w-96 h-96 bg-[#80FF00]/10 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md bg-neutral-950 border border-neutral-800 rounded-3xl p-8 shadow-2xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-[#80FF00] flex items-center justify-center text-lg font-extrabold text-black mx-auto mb-4 shadow-lg shadow-[#80FF00]/20">
                D
            </div>
            <h1 class="text-2xl font-extrabold text-white">Admin Access</h1>
            <p class="text-xs text-neutral-400 mt-1">Silakan login untuk melihat pesan masuk.</p>
        </div>

        <!-- Error Message -->
        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            <div class="space-y-2">
                <label for="email" class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Email Admin</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@derya.dev"
                    class="w-full bg-[#050505] border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder:text-neutral-600 focus:outline-none focus:border-[#80FF00] transition">
            </div>

            <div class="space-y-2">
                <label for="password" class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••"
                    class="w-full bg-[#050505] border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder:text-neutral-600 focus:outline-none focus:border-[#80FF00] transition">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#80FF00] hover:bg-[#99FF33] text-black font-bold text-sm transition duration-300 shadow-lg shadow-[#80FF00]/20">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="/" class="text-xs text-neutral-500 hover:text-[#80FF00] transition">← Kembali ke Halaman Portofolio</a>
        </div>
    </div>

</body>
</html>