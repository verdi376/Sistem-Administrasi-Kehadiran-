<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Sistem Akademik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background-color: #ffffff;
            color: #333;
            border-radius: 1rem;
            box-shadow: 0 0 30px rgba(0,0,0,0.2);
        }

        .brand {
            font-size: 2rem;
            font-weight: bold;
            color: #5f27cd;
        }

        .btn-primary {
            background-color: #5f27cd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #341f97;
        }

        .form-control {
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-6">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <div class="brand">📚 Sistem Akademik</div>
                    <p class="text-muted mt-2">Buat akun baru</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                        @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                        @error('password') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                        @error('password_confirmation') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label">Daftar Sebagai</label>
                        <select name="role" class="form-select" required>
                            <option value="siswa">Siswa</option>
                            <option value="guru">Guru</option>
                        </select>
                        @error('role') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Daftar</button>
                    </div>

                    <div class="mt-3 text-center">
                        <span class="text-muted">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="text-decoration-none text-primary">Masuk di sini</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
