
<x-app-layout>

    <x-page-header
        title="Ubah Pengguna"
        eyebrow="Manajemen User"
        :subtitle="$user->name"
        :back="route('admin.users.index')"
    />

    <x-card>

        <form
            method="POST"
            action="{{ route('admin.users.update', $user) }}"
            class="flex flex-col gap-5"
        >

            @csrf
            @method('PUT')

            {{-- NAMA --}}
            <div class="flex flex-col gap-1.5">
                <x-input-label for="name" value="Nama lengkap" />

                <x-text-input
                    id="name"
                    name="name"
                    type="text"
                    :value="old('name', $user->name)"
                    required
                />

                <x-input-error :messages="$errors->get('name')" />
            </div>

            {{-- EMAIL --}}
            <div class="flex flex-col gap-1.5">
                <x-input-label for="email" value="Email" />

                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    :value="old('email', $user->email)"
                    required
                />

                <x-input-error :messages="$errors->get('email')" />
            </div>

            {{-- ROLE --}}
            <div class="flex flex-col gap-1.5">
                <x-input-label for="role" value="Jabatan / Role" />

                <select
                    id="role"
                    name="role"
                    required
                    class="w-full rounded-tm-md border border-outline-variant
                    bg-surface px-4 py-3 text-body-md text-on-surface
                    focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                >
                    <option value="karyawan"
                        @selected(old('role', $user->getRoleNames()->first()) === 'karyawan')>
                        Karyawan
                    </option>

                    <option value="kasir"
                        @selected(old('role', $user->getRoleNames()->first()) === 'kasir')>
                        Kasir
                    </option>

                    <option value="manajer"
                        @selected(old('role', $user->getRoleNames()->first()) === 'manajer')>
                        Manajer
                    </option>
                </select>

                <x-input-error :messages="$errors->get('role')" />
            </div>

            {{-- PASSWORD --}}
            <div class="flex flex-col gap-1.5">
                <x-input-label
                    for="password"
                    value="Password baru (opsional)"
                />

                <x-password-input
                    id="password"
                    name="password"
                    autocomplete="new-password"
                />

                <p class="text-body-sm text-on-surface-variant">
                    jika tidak ingin mengganti password tulis pasword lama.
                </p>

                <x-input-error :messages="$errors->get('password')" />
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="flex flex-col gap-1.5">
                <x-input-label
                    for="password_confirmation"
                    value="Konfirmasi password baru"
                />

                <x-password-input
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                />
                
                <p class="text-body-sm text-on-surface-variant">
                    jika tidak ingin mengganti password tulis pasword lama.
                </p>

            </div>

            {{-- STATUS AKTIF --}}
            <label class="flex items-center gap-3 rounded-tm-md
                border border-outline-variant p-4">

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $user->is_active))
                    class="rounded border-outline-variant text-primary focus:ring-primary"
                >

                <span>
                    <span class="block text-label-md text-on-surface">
                        Akun aktif
                    </span>

                    <span class="block text-body-sm text-on-surface-variant">
                        Jika dinonaktifkan, pengguna tidak dapat masuk ke sistem.
                    </span>
                </span>

            </label>

            {{-- TOMBOL --}}
            <div class="flex flex-wrap justify-end gap-2">

                <x-btn
                    :href="route('admin.users.index')"
                    variant="secondary"
                >
                    Batal
                </x-btn>

                <x-btn type="submit" icon="save">
                    Simpan Perubahan
                </x-btn>

            </div>

        </form>

    </x-card>

</x-app-layout>
