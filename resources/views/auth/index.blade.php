<x-app-layout>
    <x-page-header
        title="Manajemen Pengguna"
        eyebrow="Manajemen User"
        subtitle="Kelola seluruh akun pengguna AgroTofu AI."
    >
        <x-slot:actions>
            <x-btn :href="route('admin.register.create')" icon="add">
                Tambah Pengguna
            </x-btn>
        </x-slot:actions>
    </x-page-header>

    {{-- PENCARIAN --}}
    <form method="GET" action="{{ route('admin.users.index') }}"
        class="mb-4 flex gap-2 w-full md:w-96">

        <div class="flex-1">
            <x-text-input
                name="q"
                type="search"
                icon="search"
                :value="request('q')"
                placeholder="Cari nama atau email pengguna"
                class="!bg-surface-container-lowest shadow-sm w-full"
            />
        </div>

        <x-btn variant="secondary">Cari</x-btn>
    </form>

    {{-- ============================================================ --}}
    {{-- TAMPILAN MOBILE: Card per pengguna (< md)                    --}}
    {{-- ============================================================ --}}
    <div class="flex flex-col gap-3 md:hidden">

        @forelse ($pengguna as $item)

            @php
                $role = $item->getRoleNames()->first() ?? '-';
                $labelRole = [
                    'admin'    => 'Admin',
                    'manajer'  => 'Manajer',
                    'karyawan' => 'Karyawan',
                    'kasir'    => 'Kasir',
                ][$role] ?? ucfirst($role);
            @endphp

            <x-card class="!p-0 overflow-hidden">

                {{-- Info utama --}}
                <div class="flex items-center gap-3 px-4 pt-4 pb-3">
                    {{-- Avatar initial --}}
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center
                        rounded-full bg-primary-container text-on-primary-container
                        text-title-sm font-bold uppercase select-none">
                        {{ mb_substr($item->name, 0, 1) }}
                    </div>

                    {{-- Nama + email + badge --}}
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="truncate text-label-lg text-on-surface font-semibold leading-tight">
                                {{ $item->name }}
                            </span>
                            @if ((int) $item->id === (int) auth()->id())
                                <span class="text-label-sm text-secondary">• Akun Anda</span>
                            @endif
                        </div>
                        <div class="truncate text-body-sm text-on-surface-variant mt-0.5">
                            {{ $item->email }}
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 mt-2">
                            <x-badge>{{ $labelRole }}</x-badge>
                            <x-badge
                                :tone="$item->is_active ? 'success' : 'neutral'"
                                :dot="true"
                            >
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                        </div>
                    </div>
                </div>

                {{-- Divider + Aksi --}}
                @if (!$item->hasRole('admin'))
                    <div class="border-t border-surface-container-low flex divide-x divide-surface-container-low">
                        <a
                            href="{{ route('admin.users.edit', $item) }}"
                            class="flex flex-1 items-center justify-center gap-1.5 py-2.5
                                text-label-md text-on-surface-variant hover:bg-surface-container
                                transition-colors"
                        >
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                            Ubah
                        </a>

                        @if ((int) $item->id !== (int) auth()->id())
                            <form
                                method="POST"
                                action="{{ route('admin.users.destroy', $item) }}"
                                data-confirm="Yakin ingin menghapus akun {{ $item->name }}?"
                                data-confirm-title="Hapus akun?"
                                data-confirm-button="Ya, hapus"
                                data-confirm-tone="danger"
                                class="flex flex-1"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="flex flex-1 items-center justify-center gap-1.5 py-2.5
                                        text-label-md text-error hover:bg-error-container
                                        transition-colors"
                                >
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                    Hapus
                                </button>
                            </form>
                        @else
                            <div class="flex flex-1 items-center justify-center py-2.5
                                text-label-md text-on-surface-variant/40 cursor-default select-none">
                                —
                            </div>
                        @endif
                    </div>
                @else
                    <div class="border-t border-surface-container-low px-4 py-2.5
                        text-body-sm text-on-surface-variant text-center">
                        Akun dilindungi
                    </div>
                @endif

            </x-card>

        @empty
            <div class="rounded-tm-md border border-dashed border-outline-variant
                p-10 text-center text-body-md text-on-surface-variant">
                Belum ada pengguna.
            </div>
        @endforelse

    </div>

    {{-- ============================================================ --}}
    {{-- TAMPILAN DESKTOP: Table (≥ md)                               --}}
    {{-- ============================================================ --}}
    <x-card class="!p-0 overflow-hidden hidden md:block">

        <x-table-head cols="md:grid-cols-[1.5fr_1.5fr_1fr_1fr_9rem]">
            <span>Nama Pengguna</span>
            <span>Email</span>
            <span>Role</span>
            <span>Status</span>
            <span class="text-right">Aksi</span>
        </x-table-head>

        <div class="divide-y divide-surface-container-low">

            @forelse ($pengguna as $item)

                @php
                    $role = $item->getRoleNames()->first() ?? '-';
                    $labelRole = [
                        'admin'    => 'Admin',
                        'manajer'  => 'Manajer',
                        'karyawan' => 'Karyawan',
                        'kasir'    => 'Kasir',
                    ][$role] ?? ucfirst($role);
                @endphp

                <div class="grid items-center gap-3 px-5 py-4 sm:px-6
                    md:grid-cols-[1.5fr_1.5fr_1fr_1fr_9rem]">

                    {{-- NAMA --}}
                    <div class="min-w-0">
                        <div class="truncate text-label-lg text-on-surface">
                            {{ $item->name }}
                        </div>
                        @if ((int) $item->id === (int) auth()->id())
                            <div class="text-body-sm text-secondary">Akun Anda</div>
                        @endif
                    </div>

                    {{-- EMAIL --}}
                    <div class="truncate text-body-md text-on-surface-variant">
                        {{ $item->email }}
                    </div>

                    {{-- ROLE --}}
                    <div>
                        <x-badge>{{ $labelRole }}</x-badge>
                    </div>

                    {{-- STATUS --}}
                    <div>
                        <x-badge
                            :tone="$item->is_active ? 'success' : 'neutral'"
                            :dot="true"
                        >
                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-badge>
                    </div>

                    {{-- AKSI --}}
                    <div class="flex gap-2 md:justify-end">
                        @if (!$item->hasRole('admin'))
                            <x-btn
                                :href="route('admin.users.edit', $item)"
                                variant="secondary"
                                size="sm"
                                icon="edit"
                            >
                                Ubah
                            </x-btn>

                            @if ((int) $item->id !== (int) auth()->id())
                                <form
                                    method="POST"
                                    action="{{ route('admin.users.destroy', $item) }}"
                                    data-confirm="Yakin ingin menghapus akun {{ $item->name }}?"
                                    data-confirm-title="Hapus akun?"
                                    data-confirm-button="Ya, hapus"
                                    data-confirm-tone="danger"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <x-btn
                                        variant="secondary-danger"
                                        size="sm"
                                        icon="delete"
                                    >
                                        Hapus
                                    </x-btn>
                                </form>
                            @endif
                        @else
                            <span class="text-body-sm text-on-surface-variant">
                                Dilindungi
                            </span>
                        @endif
                    </div>

                </div>

            @empty
                <div class="p-8 text-center text-body-md text-on-surface-variant">
                    Belum ada pengguna.
                </div>
            @endforelse

        </div>

        <div class="px-5 py-3">
            {{ $pengguna->links() }}
        </div>

    </x-card>

    {{-- Pagination di mobile --}}
    <div class="mt-4 md:hidden">
        {{ $pengguna->links() }}
    </div>

</x-app-layout>
