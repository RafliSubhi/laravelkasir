@extends('layout')

@section('content')
<div class="container">
    <h2>Tambah Admin</h2>

    <form action="{{ route('admin.store') }}" method="POST" id="adminForm">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label> 
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label>No Telp</label>
            <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp') }}" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <div class="input-group">
                <input type="password" name="password" class="form-control" id="password" required>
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
        

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>

<script>
    // Menangani event form submit
    document.getElementById('adminForm').addEventListener('submit', function(event) {
        let password = document.querySelector('input[name="password"]').value;
        let noTelp = document.querySelector('input[name="no_telp"]').value;

        // Debug log
        console.log('Password:', password);
        console.log('No Telp:', noTelp);

        // Peringatan jika password kurang dari 8 karakter
        if (password.length < 8) {
            alert("Password harus minimal 8 karakter!"); // Debug alert
            event.preventDefault(); // Mencegah form untuk submit
        }
    });
</script>
 @if (!Auth::check())
        <script>
            window.location.href = "../login";
        </script>
    @endif
@endsection
