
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
        class="mb-4 flex gap-2 lg:w-96">

        <div class="flex-1">
            <x-text-input
                name="q"
                type="search"
                icon="search"
                :value="request('q')"
                placeholder="Cari nama atau email pengguna"
                class="!bg-surface-container-lowest shadow-sm"
            />
        </div>

        <x-btn variant="secondary">Cari</x-btn>
    </form>

    <x-card class="!p-0 overflow-hidden">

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
                        'admin' => 'Admin',
                        'manajer' => 'Manajer',
                        'karyawan' => 'Karyawan',
                        'kasir' => 'Kasir',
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
                            <div class="text-body-sm text-secondary">
                                Akun Anda
                            </div>
                        @endif
                    </div>

                    {{-- EMAIL --}}
                    <div class="truncate text-body-md text-on-surface-variant">
                        {{ $item->email }}
                    </div>

                    {{-- ROLE --}}
                    <div>
                        <x-badge>
                            {{ $labelRole }}
                        </x-badge>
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
                                    onsubmit="return confirm('Yakin ingin menghapus akun {{ $item->name }}?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <x-btn
                                        variant="ghost"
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
</x-app-layout>
