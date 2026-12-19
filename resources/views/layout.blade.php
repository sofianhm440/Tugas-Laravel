<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: white;
        }

        .navbar-brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #2563eb;
        }

        .nav-link {
            font-weight: 500;
            color: #444;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        .search-box {
            background: #f1f3f5;
            border: none;
            border-radius: 30px;
            padding: 11px 18px;
        }

        .hero {
            background: linear-gradient(120deg, #dbeafe, #eff6ff);
            border-radius: 20px;
            padding: 65px 50px;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 800;
            color: #172554;
        }

        .hero p {
            color: #64748b;
            font-size: 17px;
        }

        .hero img {
            width: 100%;
            max-height: 320px;
            object-fit: contain;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 30px;
            padding: 12px 28px;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .section-title {
            font-weight: 750;
            color: #172554;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 25px 10px;
            text-align: center;
            transition: .3s;
            height: 100%;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, .07);
        }

        .category-icon {
            font-size: 32px;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .product-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: .3s;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .product-card img {
            height: 210px;
            object-fit: cover;
            background: #f1f5f9;
        }

        .product-name {
            font-weight: 650;
            color: #334155;
        }

        .product-price {
            color: #2563eb;
            font-size: 18px;
            font-weight: 750;
        }

        .old-price {
            color: #94a3b8;
            text-decoration: line-through;
            font-size: 13px;
        }

        .discount {
            background: #fee2e2;
            color: #dc2626;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 9px;
            border-radius: 6px;
        }

        .rating {
            color: #f59e0b;
            font-size: 13px;
        }

        .banner {
            background: #172554;
            color: white;
            border-radius: 18px;
            padding: 40px;
        }

        .banner h2 {
            font-weight: 800;
        }

        .newsletter {
            background: #dbeafe;
            border-radius: 18px;
            padding: 45px 20px;
        }

        footer {
            background: #172554;
            color: white;
        }

        footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 35px 25px;
                text-align: center;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero img {
                margin-top: 25px;
                max-height: 230px;
            }

            .banner {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    @include('navbar')

    @yield('content')

    <x-footer></x-footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
