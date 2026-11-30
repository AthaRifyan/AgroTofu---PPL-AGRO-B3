<x-app-layout>
    <x-page-header title="Profil saya" subtitle="Kelola data akun dan keamanan kata sandi." />

    <div class="space-y-4 animate-fade-up">

        {{-- ===== INFORMASI PROFIL ===== --}}
        <x-card>
            @include('profile.partials.update-profile-information-form')
        </x-card>

        {{-- ===== UBAH KATA SANDI ===== --}}
        <x-card>
            @include('profile.partials.update-password-form')
        </x-card>

        {{-- ===== HAPUS AKUN ===== --}}
        <x-card>
            @include('profile.partials.delete-user-form')
        </x-card>

    </div>
</x-app-layout>
