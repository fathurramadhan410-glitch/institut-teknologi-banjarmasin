<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Reset Password Portal Institut Teknologi Banjarmasin">
    <title>Reset Password — Institut Teknologi Banjarmasin</title>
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
                        <p class="font-label text-label-sm uppercase tracking-[0.18em] text-[#0F2942]/70">Pemulihan Akun</p>
                        <h1 class="mt-3 font-headline text-[2rem] leading-tight text-[#0F2942] sm:text-headline-md">Reset Password</h1>
                        <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Buat password baru untuk akun Anda.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 font-body text-body-sm text-red-700" role="alert" aria-live="polite">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5" novalidate>
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div>
                            <label for="email" class="block font-label text-label-md text-light-on-surface">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email"
                                class="mt-2 block w-full rounded-lg border bg-white px-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('email') ? 'border-red-400 focus:border-red-500' : 'border-[#0F2942]/30 focus:border-[#0F2942]' }}">
                            @error('email') <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password" class="block font-label text-label-md text-light-on-surface">Password Baru</label>
                            <input id="password" name="password" type="password" required autocomplete="new-password"
                                class="mt-2 block w-full rounded-lg border bg-white px-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('password') ? 'border-red-400 focus:border-red-500' : 'border-[#0F2942]/30 focus:border-[#0F2942]' }}"
                                placeholder="Minimal 8 karakter">
                            @error('password') <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block font-label text-label-md text-light-on-surface">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                                class="mt-2 block w-full rounded-lg border border-[#0F2942]/30 bg-white px-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-[#0F2942] focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10"
                                placeholder="Ulangi password baru">
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-[#0F2942] px-5 py-3 font-label text-label-lg text-white transition-colors hover:bg-[#163A5C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0F2942]">
                            Simpan Password Baru
                        </button>
                    </form>
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 font-label text-label-md text-[#0F2942] transition-colors hover:text-[#163A5C]">
                        <span class="material-symbols-outlined text-[1.125rem]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Login</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
