@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    <x-page-header
        title="User Management"
        description="Kelola akun pengguna dan peran akses sistem."
        :breadcrumbs="['Dashboard' => route('dashboard'), 'User Management' => null]"
    >
        <x-slot:actions>
            <a
                href="{{ route('users.create') }}"
                class="inline-flex items-center rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800"
            >
                Tambah Pengguna
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 rounded-lg border border-slate-200 bg-white p-4">
        <form method="GET" action="{{ route('users.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="flex-1">
                <label for="search" class="sr-only">Cari nama atau email</label>
                <input
                    id="search"
                    name="search"
                    type="text"
                    value="{{ $search }}"
                    placeholder="Cari nama atau email..."
                    class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-blue-700 focus:ring-blue-700"
                >
            </div>

            <div class="sm:w-48">
                <label for="role" class="sr-only">Peran</label>
                <select
                    id="role"
                    name="role"
                    class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-blue-700 focus:ring-blue-700"
                >
                    <option value="">Semua Peran</option>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected($selectedRole === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800"
                >
                    Cari
                </button>

                @if ($search !== '' || $selectedRole !== '')
                    <a
                        href="{{ route('users.index') }}"
                        class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="relative overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Dibuat</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">
                                <span>{{ $user->name }}</span>
                                @if ($user->is(auth()->user()))
                                    <span class="ml-1.5 rounded bg-slate-100 px-1.5 py-0.5 text-xs font-normal text-slate-600">(Anda)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($user->role === 'admin')
                                    <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                        {{ $roles[$user->role] ?? ucfirst($user->role) }}
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                        {{ $roles[$user->role] ?? ucfirst($user->role) }}
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a href="{{ route('users.edit', $user) }}" class="text-blue-800 hover:underline">Edit</a>
                                @unless ($user->is(auth()->user()))
                                    <x-delete-button
                                        :action="route('users.destroy', $user)"
                                        title="Hapus Pengguna?"
                                        description="Akun pengguna berikut akan dihapus dari sistem:"
                                        :name="$user->name"
                                        class="ml-3 text-red-600 hover:underline"
                                    >Hapus</x-delete-button>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                @if ($search !== '' || $selectedRole !== '')
                                    Tidak ada pengguna yang sesuai dengan pencarian.
                                @else
                                    Belum ada data pengguna.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
@endsection
