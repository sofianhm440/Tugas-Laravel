```blade
@extends('layout')

@section('title', 'Daftar Produk')

@section('content')
    <style>
        .products-page {
            max-width: 1100px;
            margin: 40px auto;
            padding: 30px;
            background: #f8fafc;
            border-radius: 16px;
        }

        .products-header {
            margin-bottom: 25px;
        }

        .products-header h1 {
            font-size: 28px;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .products-header p {
            color: #64748b;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        .products-table th {
            background: #1e3a8a;
            color: white;
            padding: 16px;
            text-align: left;
        }

        .products-table td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        .products-table tr:hover {
            background: #f1f5f9;
        }

        .stock-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .pagination-wrapper {
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper nav>div:first-child {
            display: none;
        }

        .pagination-wrapper nav>div:last-child>span,
        .pagination-wrapper nav>div:last-child>a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pagination-wrapper nav span,
        .pagination-wrapper nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            margin: 0 3px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            color: #334155;
            background: white;
            font-size: 14px;
        }

        .pagination-wrapper nav span[aria-current="page"] {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
        }

        .pagination-wrapper nav a:hover {
            background: #dbeafe;
        }

        @media (max-width: 768px) {
            .products-page {
                margin: 20px 12px;
                padding: 16px;
                overflow-x: auto;
            }

            .products-header h1 {
                font-size: 23px;
            }

            .products-table {
                min-width: 600px;
            }
        }
    </style>

    <div class="products-page">

        <div class="products-header">
            <h1>Daftar Produk</h1>
            <p>Kelola dan lihat informasi produk yang tersedia.</p>
        </div>

        <table class="products-table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>
                            <span class="stock-badge">
                                {{ $product->stock }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>

    </div>
@endsection
```