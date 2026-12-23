<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Portal Institut Teknologi Banjarmasin">
    <title>Login Portal — Institut Teknologi Banjarmasin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-body text-light-on-surface antialiased overflow-x-hidden">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        @include('auth.partials.branding-panel')

        <div class="flex min-h-[420px] items-center justify-center bg-[#F6F8FB] px-5 py-10 sm:px-8 sm:py-12 lg:min-h-screen lg:px-12">
            <div class="w-full max-w-[480px]">
                <div class="rounded-2xl border border-[#0F2942]/15 bg-white p-8 shadow-lg shadow-[#0F2942]/5 sm:p-10">
                    <div>
                        <p class="font-label text-label-sm uppercase tracking-[0.18em] text-[#0F2942]/70">Akses Akun</p>
                        <h1 class="mt-3 font-headline text-[2rem] leading-tight text-[#0F2942] sm:text-headline-md">Login Portal</h1>
                        <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Silakan masuk menggunakan akun terdaftar.</p>
                    </div>

                    @if (session('status'))
                        <div class="mt-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 font-body text-body-sm text-green-800" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 font-body text-body-sm text-red-700" role="alert" aria-live="polite">
                            <p class="font-label text-label-md text-red-800">Login gagal</p>
                            <ul class="mt-1.5 list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
                        @csrf

                        <div>
                            <label for="email" class="block font-label text-label-md text-light-on-surface">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                class="mt-2 block w-full rounded-lg border bg-white px-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('email') ? 'border-red-400 focus:border-red-500' : 'border-[#0F2942]/30 focus:border-[#0F2942]' }}"
                                placeholder="nama@itb-banjarmasin.ac.id">
                            @error('email')
                                <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block font-label text-label-md text-light-on-surface">Password</label>
                            <div class="relative mt-2" x-data="{ show: false }">
                                <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                                    class="block w-full rounded-lg border bg-white px-4 py-3 pr-12 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('password') ? 'border-red-400 focus:border-red-500' : 'border-[#0F2942]/30 focus:border-[#0F2942]' }}"
                                    placeholder="Masukkan password">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 inline-flex items-center px-3 text-light-outline transition-colors hover:text-[#0F2942] focus:outline-none" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" :aria-pressed="show.toString()">
                                    <span class="material-symbols-outlined text-[1.25rem]" aria-hidden="true" x-text="show ? 'visibility_off' : 'visibility'"></span>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between gap-4 pt-1">
                            <label class="inline-flex items-center gap-2.5 font-body text-body-sm text-light-on-surface-variant cursor-pointer">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-light-outline text-[#0F2942] focus:ring-[#0F2942]">
                                <span>Ingat saya</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="font-label text-label-md text-[#0F2942] underline decoration-[#0F2942]/30 underline-offset-4 transition-colors hover:decoration-[#0F2942]">Lupa password?</a>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-[#0F2942] px-5 py-3 font-label text-label-lg text-white transition-colors hover:bg-[#163A5C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0F2942]">
                            Login
                        </button>
                    </form>
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-label text-label-md text-[#0F2942] transition-colors hover:text-[#163A5C]">
                        <span class="material-symbols-outlined text-[1.125rem]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
