@extends('layout')

@section('content')
<div class="container">
    <h2>Edit Admin</h2>

    <form action="{{ route('admin.update', $user->id) }}" method="POST" id="adminEditForm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $user->alamat) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-3">
            <label>No Telp</label>
            <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp', $user->no_telp) }}" required>
        </div>

        <div class="mb-3">
            <label>Password (Kosongkan jika tidak ingin mengganti password !)</label>
            <div class="input-group">
                <input type="password" name="password" class="form-control" id="password">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                    👁️
                </button>
            </div>
        </div>
        
        <script>
        function togglePassword() {
            const input = document.getElementById("password");
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
        </script>
        

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

<script>
    document.getElementById('adminEditForm').addEventListener('submit', function(event) {
        let password = document.querySelector('input[name="password"]').value;
        let noTelp = document.querySelector('input[name="no_telp"]').value;

        // Validasi password jika diisi
        if (password.length > 0 && password.length < 8) {
            alert("Password harus minimal 8 karakter!");
            event.preventDefault();
        }
    });
</script>
 @if (!Auth::check())
        <script>
            window.location.href = "../login";
        </script>
    @endif
@endsection
