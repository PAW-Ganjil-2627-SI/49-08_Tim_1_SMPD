@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <x-page-header
        title="Edit Pengguna"
        :description="$user->name"
        :breadcrumbs="['Dashboard' => route('dashboard'), 'User Management' => route('users.index'), 'Edit Pengguna' => null]"
    />

    @include('users.partials.form', [
        'action' => route('users.update', $user),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
        'isEdit' => true,
        'isSelf' => $isSelf,
    ])
@endsection
