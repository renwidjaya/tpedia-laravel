<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan</title>
    <link rel="stylesheet" href="{{ asset('build/assets/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .error-container {
            text-align: center;
            padding: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 450px;
        }
        .error-container h1 {
            font-size: 8rem;
            color: #fb775b;
            margin: 0;
        }
        .error-container h2 {
            font-size: 1.75rem;
            margin: 20px 0 10px;
            color: #333;
        }
        .error-container p {
            color: #666;
            margin-bottom: 30px;
        }
        .error-container a.btn {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: #fff;
            background-color: #fb775b;
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 500;
            transition: 0.3s;
        }
        .error-container a.btn:hover {
            background-color: #e5654b;
        }
        .error-container a.btn i {
            margin-left: 8px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>404</h1>
        <h2>Oops! Halaman Tidak Ditemukan</h2>
        <p>Maaf, halaman yang Anda cari tidak tersedia atau mungkin sudah dihapus.</p>
        <a href="{{ url('/') }}" class="btn">
            Kembali ke Beranda <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</body>
</html>