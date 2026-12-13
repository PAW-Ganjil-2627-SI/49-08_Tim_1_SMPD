@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <x-page-header
        title="Tambah Pengguna"
        description="Buat akun pengguna baru untuk sistem."
        :breadcrumbs="['Dashboard' => route('dashboard'), 'User Management' => route('users.index'), 'Tambah Pengguna' => null]"
    />

    @include('users.partials.form', [
        'action' => route('users.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan',
        'isEdit' => false,
        'isSelf' => false,
    ])
@endsection
