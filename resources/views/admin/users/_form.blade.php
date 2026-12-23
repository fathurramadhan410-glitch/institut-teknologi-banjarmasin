@props(['user'])

@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <div>
        <label for="name" class="block font-label text-label-md text-light-on-surface mb-1.5">Nama <span class="text-red-600">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
            class="w-full rounded-lg border bg-white px-4 py-3 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('name') ? 'border-red-400 focus:border-red-500' : 'border-light-outline-variant focus:border-[#0F2942]' }}">
        @error('name') <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="email" class="block font-label text-label-md text-light-on-surface mb-1.5">Email <span class="text-red-600">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
            class="w-full rounded-lg border bg-white px-4 py-3 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('email') ? 'border-red-400 focus:border-red-500' : 'border-light-outline-variant focus:border-[#0F2942]' }}">
        @error('email') <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="role" class="block font-label text-label-md text-light-on-surface mb-1.5">Role <span class="text-red-600">*</span></label>
        <select id="role" name="role" required
            class="w-full rounded-lg border bg-white px-4 py-3 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('role') ? 'border-red-400 focus:border-red-500' : 'border-light-outline-variant focus:border-[#0F2942]' }}">
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
        </select>
        @error('role') <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2 rounded-lg bg-light-surface-container-low border border-light-outline-variant/15 p-4">
        <p class="font-label text-label-md text-light-on-surface">{{ $user->exists ? 'Ubah Password (opsional)' : 'Password' }} @if(!$user->exists)<span class="text-red-600">*</span>@endif</p>
        <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">{{ $user->exists ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}</p>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <div>
                <label for="password" class="block font-label text-label-md text-light-on-surface mb-1.5">Password {{ $user->exists ? 'Baru' : '' }}</label>
                <input id="password" name="password" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}
                    class="w-full rounded-lg border bg-white px-4 py-3 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10 {{ $errors->has('password') ? 'border-red-400 focus:border-red-500' : 'border-light-outline-variant focus:border-[#0F2942]' }}">
                @error('password') <p class="mt-2 font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block font-label text-label-md text-light-on-surface mb-1.5">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                    class="w-full rounded-lg border border-light-outline-variant bg-white px-4 py-3 font-body text-body-md text-light-on-surface focus:border-[#0F2942] focus:outline-none focus:ring-2 focus:ring-[#0F2942]/10">
            </div>
        </div>
    </div>
</div>
