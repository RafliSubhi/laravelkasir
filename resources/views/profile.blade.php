@extends('layout')

@section('title', 'Profil Pengguna')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-center">Profil Pengguna</h3>

    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <p><strong>Role:</strong> {{ $user->role }}</p>
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Alamat:</strong> {{ $user->alamat }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        </div>
    </div>
</div>
@if (!Auth::check())
    <script>
        window.location.href = "/login";
    </script>
@endif
@endsection
