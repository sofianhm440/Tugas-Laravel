<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | SHOPLY</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: white;
        }

        .navbar-brand {
            font-size: 27px;
            font-weight: 800;
            color: #2563eb;
            letter-spacing: -1px;
        }

        .nav-link {
            color: #444;
            font-weight: 500;
        }

        .page-title {
            font-weight: 800;
            color: #172554;
        }

        .cart-card,
        .summary-card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
        }

        .cart-item {
            padding: 22px;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .product-img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 12px;
            background: #f1f5f9;
        }

        .product-name {
            font-weight: 700;
            color: #334155;
        }

        .product-price {
            color: #2563eb;
            font-weight: 750;
            font-size: 17px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            width: fit-content;
            overflow: hidden;
        }

        .quantity-control button {
            border: none;
            background: white;
            padding: 5px 12px;
            font-size: 17px;
        }

        .quantity-control button:hover {
            background: #eff6ff;
        }

        .quantity-control span {
            min-width: 35px;
            text-align: center;
            font-weight: 600;
        }

        .remove-btn {
            color: #dc3545;
            border: none;
            background: none;
            font-size: 14px;
        }

        .remove-btn:hover {
            color: #a71d2a;
        }

        .summary-card {
            padding: 25px;
            position: sticky;
            top: 100px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #64748b;
        }

        .total-row {
            border-top: 1px solid #eee;
            padding-top: 18px;
            font-size: 19px;
            font-weight: 800;
            color: #172554;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .continue-shopping {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .empty-cart {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-cart i {
            font-size: 65px;
            color: #cbd5e1;
        }

        footer {
            background: #172554;
            color: white;
        }

        footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        @media (max-width: 576px) {
            .product-img {
                width: 85px;
                height: 85px;
            }

            .cart-item {
                padding: 15px;
            }

            .summary-card {
                position: static;
            }
        }
    </style>
</head>

<body>

    @include('navbar')

    @yield('content')

    <x-footer></x-footer>

    <!-- JAVASCRIPT -->
    <script>

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(number);
        }

        function updateSummary() {

            const items = document.querySelectorAll('.cart-item');

            let subtotal = 0;
            let totalQty = 0;

            items.forEach(item => {

                const price = Number(item.dataset.price);
                const qty = Number(item.querySelector('.quantity').textContent);

                subtotal += price * qty;
                totalQty += qty;

            });

            const shipping = items.length > 0 ? 15000 : 0;
            const total = subtotal + shipping;

            document.getElementById('subtotal').textContent = formatRupiah(subtotal);
            document.getElementById('shipping').textContent = formatRupiah(shipping);
            document.getElementById('total').textContent = formatRupiah(total);
            document.getElementById('cart-count').textContent = totalQty;

            if (items.length === 0) {
                document.getElementById('cart-items').classList.add('d-none');
                document.getElementById('empty-cart').classList.remove('d-none');
            } else {
                document.getElementById('cart-items').classList.remove('d-none');
                document.getElementById('empty-cart').classList.add('d-none');
            }
        }

        function changeQty(button, change) {

            const item = button.closest('.cart-item');
            const quantityElement = item.querySelector('.quantity');

            let qty = Number(quantityElement.textContent);

            qty += change;

            if (qty < 1) {
                return;
            }

            quantityElement.textContent = qty;

            updateSummary();
        }

        function removeItem(button) {

            const item = button.closest('.cart-item');
            const productName = item.querySelector('.product-name').textContent;

            if (confirm(`Yakin ingin menghapus ${productName} dari keranjang?`)) {
                item.remove();
                updateSummary();
            }
        }

        function checkout() {

            const items = document.querySelectorAll('.cart-item');

            if (items.length === 0) {
                alert('Keranjang belanja masih kosong!');
                return;
            }

            alert('Berhasil! Kamu akan diarahkan ke halaman checkout.');

            // Nanti hubungkan dengan halaman checkout.
        }

        updateSummary();

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>