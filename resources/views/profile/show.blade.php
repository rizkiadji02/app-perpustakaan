@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <h1>Profil</h1>

    <dl>
        <dt>Nama</dt>
        <dd>{{ $user->name }}</dd>

        <dt>Email</dt>
        <dd>{{ $user->email }}</dd>

        <dt>Role</dt>
        <dd>{{ ucfirst($user->role) }}</dd>
    </dl>

    <h2>Ganti Password</h2>

    @if ($errors->any())
        <div class="alert-error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('profile.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label for="current_password">Password lama</label>
        <input type="password" name="current_password" id="current_password" autocomplete="current-password" required>

        <label for="password">Password baru</label>
        <input type="password" name="password" id="password" autocomplete="new-password" required>

        <label for="password_confirmation">Konfirmasi password baru</label>
        <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required>

        <button type="submit" class="btn">Simpan Password Baru</button>
    </form>
@endsection
