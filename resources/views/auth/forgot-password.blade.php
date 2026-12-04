
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #FFF7E2;
            font-family: Segoe UI, sans-serif;
        }

        .box {
            max-width: 460px;
            margin: 10vh auto;
            background: #fff;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 5px 20px #0001;
        }

        h1 {
            font-weight: 800;
            color: #105746;
        }

        .form-control {
            height: 48px;
            border-radius: 10px;
        }

        .btn-main {
            background: #105746;
            color: #fff;
            border: 0;
            border-radius: 10px;
            height: 48px;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <main class="box">
        <h1>Lupa Password</h1>

        <p class="text-muted">
            Masukkan email akun untuk menerima tautan pemulihan password.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label class="form-label fw-bold">Email</label>

            <input
                type="email"
                name="email"
                class="form-control mb-3"
                value="{{ old('email') }}"
                required
            >

            <button type="submit" class="btn-main w-100">
                Kirim Tautan Reset
            </button>
        </form>

        <a
            href="{{ route('login') }}"
            class="d-block text-center mt-3"
            style="color:#105746"
        >
            Kembali ke Login
        </a>
    </main>
</body>
</html>
