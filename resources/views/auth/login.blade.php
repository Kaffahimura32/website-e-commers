<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Online Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .login-card { border-radius: 15px; overflow: hidden; border: none; }
        .login-side { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; flex-direction: column; padding: 40px;}
        .login-btn { background-color: #764ba2; border: none; }
        .login-btn:hover { background-color: #5a3780; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card login-card shadow-lg">
                <div class="row g-0">
                    <div class="col-md-6 login-side d-none d-md-flex">
                        <h2>Toko Online</h2>
                        <p class="text-center mt-3">Selamat datang kembali! Silakan login untuk mulai berbelanja.</p>
                    </div>
                    
                    <div class="col-md-6 p-5 bg-white">
                        <h3 class="fw-bold mb-4">Log In</h3>
                        
                        @if(session()->has('loginError'))
                            <div class="alert alert-danger p-2 mb-3">
                                {{ session('loginError') }}
                            </div>
                        @endif

                        <form action="/login" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label text-muted">Email Address</label>
                                <input type="email" name="email" class="form-control" id="email" required autofocus value="{{ old('email') }}">
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label text-muted">Password</label>
                                <input type="password" name="password" class="form-control" id="password" required>
                            </div>
                            <button class="btn btn-primary login-btn w-100 py-2" type="submit">Masuk ke Toko</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>