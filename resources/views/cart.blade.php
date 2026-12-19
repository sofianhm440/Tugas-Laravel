@extends('laycart')
@section('title', 'Keranjang Belanja | SHOPLY')
@section('content')

    <!-- MAIN CONTENT -->
    <main class="container my-5">

        <!-- PAGE HEADER -->
        <div class="mb-4">
            <h2 class="page-title">Keranjang Belanja</h2>
            <p class="text-secondary">
                Periksa kembali produk pilihanmu sebelum checkout.
            </p>
        </div>

        <div class="row g-4">

            <!-- CART ITEMS -->
            <div class="col-lg-8">

                <div class="cart-card">

                    <div class="p-4 border-bottom">
                        <h5 class="fw-bold mb-0">
                            Produk Pilihanmu
                            <span class="badge bg-primary rounded-pill ms-2" id="cart-count">3</span>
                        </h5>
                    </div>

                    <div id="cart-items">

                        <!-- PRODUCT 1 -->
                        <div class="cart-item" data-price="120000">

                            <div class="row align-items-center g-3">

                                <div class="col-auto">
                                    <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=300"
                                        class="product-img" alt="T-Shirt">
                                </div>

                                <div class="col">
                                    <small class="text-secondary">Fashion</small>
                                    <h6 class="product-name mt-1">
                                        Premium Oversize T-Shirt
                                    </h6>

                                    <div class="product-price">Rp120.000</div>

                                    <button class="remove-btn mt-2" onclick="removeItem(this)">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </div>

                                <div class="col-12 col-md-auto">
                                    <div class="quantity-control">
                                        <button onclick="changeQty(this, -1)">−</button>
                                        <span class="quantity">1</span>
                                        <button onclick="changeQty(this, 1)">+</button>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <!-- PRODUCT 2 -->
                        <div class="cart-item" data-price="350000">

                            <div class="row align-items-center g-3">

                                <div class="col-auto">
                                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300"
                                        class="product-img" alt="Sneakers">
                                </div>

                                <div class="col">
                                    <small class="text-secondary">Fashion</small>
                                    <h6 class="product-name mt-1">
                                        Premium Sport Sneakers
                                    </h6>

                                    <div class="product-price">Rp350.000</div>

                                    <button class="remove-btn mt-2" onclick="removeItem(this)">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </div>

                                <div class="col-12 col-md-auto">
                                    <div class="quantity-control">
                                        <button onclick="changeQty(this, -1)">−</button>
                                        <span class="quantity">1</span>
                                        <button onclick="changeQty(this, 1)">+</button>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <!-- PRODUCT 3 -->
                        <div class="cart-item" data-price="425000">

                            <div class="row align-items-center g-3">

                                <div class="col-auto">
                                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300"
                                        class="product-img" alt="Headphone">
                                </div>

                                <div class="col">
                                    <small class="text-secondary">Elektronik</small>
                                    <h6 class="product-name mt-1">
                                        Wireless Headphone
                                    </h6>

                                    <div class="product-price">Rp425.000</div>

                                    <button class="remove-btn mt-2" onclick="removeItem(this)">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </div>

                                <div class="col-12 col-md-auto">
                                    <div class="quantity-control">
                                        <button onclick="changeQty(this, -1)">−</button>
                                        <span class="quantity">1</span>
                                        <button onclick="changeQty(this, 1)">+</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- EMPTY CART -->
                    <div class="empty-cart d-none" id="empty-cart">
                        <i class="bi bi-cart-x"></i>
                        <h5 class="fw-bold mt-3">Keranjang Masih Kosong</h5>
                        <p class="text-secondary">
                            Yuk, temukan produk menarik dan mulai belanja!
                        </p>
                        <a href="index.html" class="btn btn-primary px-4">
                            Mulai Belanja
                        </a>
                    </div>

                </div>

                <a href="/" class="continue-shopping d-inline-block mt-4">
                    <i class="bi bi-arrow-left me-2"></i>
                    Lanjutkan Belanja
                </a>

            </div>


            <!-- ORDER SUMMARY -->
            <div class="col-lg-4">

                <div class="summary-card">

                    <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>

                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <span id="subtotal">Rp895.000</span>
                    </div>

                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <span id="shipping">Rp15.000</span>
                    </div>

                    <div class="summary-row">
                        <span>Diskon</span>
                        <span class="text-success">Rp0</span>
                    </div>

                    <div class="summary-row total-row">
                        <span>Total</span>
                        <span id="total">Rp910.000</span>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-semibold">
                            Kode Voucher
                        </label>

                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Masukkan kode voucher">

                            <button class="btn btn-outline-primary">
                                Gunakan
                            </button>
                        </div>
                    </div>

                    <a href="/" class="btn btn-primary w-100 mt-4" onclick="checkout()">
                        Lanjut ke Checkout
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                    <div class="text-center mt-3">
                        <small class="text-secondary">
                            <i class="bi bi-shield-check me-1"></i>
                            Transaksi aman dan terpercaya
                        </small>
                    </div>

                </div>

                <!-- PAYMENT INFO -->
                <div class="cart-card p-3 mt-3">
                    <h6 class="fw-bold mb-3">Metode Pembayaran</h6>

                    <div class="d-flex justify-content-around fs-4 text-secondary">
                        <i class="bi bi-credit-card"></i>
                        <i class="bi bi-wallet2"></i>
                        <i class="bi bi-bank"></i>
                        <i class="bi bi-qr-code"></i>
                    </div>
                </div>

            </div>

        </div>

    </main>

@endsection