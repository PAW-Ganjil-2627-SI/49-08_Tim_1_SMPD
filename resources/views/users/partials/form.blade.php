{{--
    Form bersama tambah & edit pengguna.
    Variabel: $user, $roles, $action, $method, $submitLabel, $isEdit, $isSelf
--}}
@php
    $input = 'mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-700 focus:ring-blue-700';
@endphp

<form method="POST" action="{{ $action }}" class="max-w-xl space-y-5 rounded-lg border border-slate-200 bg-white p-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <x-input-label for="name" value="Nama *" />
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" class="{{ $input }}">
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email *" />
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="{{ $input }}">
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="role" value="Peran *" />
        @if ($isSelf)
            <select id="role" disabled class="{{ $input }} bg-slate-100 text-slate-500 cursor-not-allowed">
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="hidden" name="role" value="{{ $user->role }}">
            <p class="mt-1 text-xs text-slate-500">Peran akun yang sedang digunakan tidak dapat diubah.</p>
        @else
            <select id="role" name="role" required class="{{ $input }}">
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        @endif
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" :value="$isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi *'" />
        <input
            id="password"
            name="password"
            type="password"
            autocomplete="new-password"
            @if (! $isEdit) required @endif
            class="{{ $input }}"
        >
        @if ($isEdit)
            <p class="mt-1 text-xs text-slate-500">Kosongkan jika tidak ingin mengubah kata sandi.</p>
        @endif
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" :value="$isEdit ? 'Konfirmasi Kata Sandi Baru' : 'Konfirmasi Kata Sandi *'" />
        <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            autocomplete="new-password"
            @if (! $isEdit) required @endif
            class="{{ $input }}"
        >
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-5">
        <button type="submit" class="inline-flex items-center rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('users.index') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Kembali
        </a>
    </div>
</form>
