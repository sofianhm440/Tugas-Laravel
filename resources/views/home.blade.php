@extends('layout')
@section('title', 'Keranjang Belanja | SHOPLY')
@section('content')

    <!-- HERO SECTION -->
    <section class="container my-5">

        <div class="hero">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <span class="badge bg-primary mb-3 px-3 py-2">
                        BIG SALE 2026
                    </span>

                    <h1>
                        Temukan Produk Favoritmu dengan Harga Terbaik!
                    </h1>

                    <p class="my-4">
                        Belanja lebih mudah, lebih hemat, dan lebih menyenangkan.
                        Temukan berbagai produk pilihan hanya di SHOPLY.
                    </p>

                    <a href="#produk" class="btn btn-primary">
                        Belanja Sekarang
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1607082349566-187342175e2f?w=700" alt="Shopping Promotion">
                </div>

            </div>
        </div>

    </section>


    <!-- KATEGORI -->
    <section class="container my-5" id="kategori">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="section-title">Kategori Pilihan</h3>
                <p class="text-secondary mb-0">Temukan produk sesuai kebutuhanmu</p>
            </div>
        </div>

        <div class="row g-3">

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <i class="bi bi-handbag category-icon"></i>
                    <h6 class="fw-bold mb-1">Fashion</h6>
                    <small class="text-secondary">120 Produk</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <i class="bi bi-phone category-icon"></i>
                    <h6 class="fw-bold mb-1">Elektronik</h6>
                    <small class="text-secondary">85 Produk</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <i class="bi bi-house-door category-icon"></i>
                    <h6 class="fw-bold mb-1">Home Living</h6>
                    <small class="text-secondary">65 Produk</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <i class="bi bi-watch category-icon"></i>
                    <h6 class="fw-bold mb-1">Accessories</h6>
                    <small class="text-secondary">90 Produk</small>
                </div>
            </div>

        </div>

    </section>


    <!-- PRODUK -->
    <section class="container my-5" id="produk">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="section-title">Produk Terbaru</h3>
                <p class="text-secondary mb-0">Pilihan produk terbaik untukmu</p>
            </div>

            <a href="#" class="text-primary text-decoration-none fw-semibold">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>


        <div class="row g-4">

            <!-- PRODUK 1 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm">

                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500" class="card-img-top"
                            alt="T-Shirt">

                        <span class="discount position-absolute top-0 start-0 m-2">
                            -20%
                        </span>
                    </div>

                    <div class="card-body">
                        <small class="text-secondary">Fashion</small>
                        <h6 class="product-name mt-1">Premium Oversize T-Shirt</h6>

                        <div class="rating mb-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span class="text-secondary">(120)</span>
                        </div>

                        <div class="product-price">Rp120.000</div>
                        <span class="old-price">Rp150.000</span>

                        <button class="btn btn-primary w-100 mt-3 btn-sm">
                            <i class="bi bi-cart-plus me-1"></i> Tambah Keranjang
                        </button>
                    </div>

                </div>
            </div>


            <!-- PRODUK 2 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm">

                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500" class="card-img-top"
                        alt="Sneakers">

                    <div class="card-body">
                        <small class="text-secondary">Fashion</small>
                        <h6 class="product-name mt-1">Premium Sport Sneakers</h6>

                        <div class="rating mb-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <span class="text-secondary">(98)</span>
                        </div>

                        <div class="product-price">Rp350.000</div>

                        <button class="btn btn-primary w-100 mt-3 btn-sm">
                            <i class="bi bi-cart-plus me-1"></i> Tambah Keranjang
                        </button>
                    </div>

                </div>
            </div>


            <!-- PRODUK 3 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm">

                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500" class="card-img-top"
                            alt="Headphone">

                        <span class="discount position-absolute top-0 start-0 m-2">
                            -15%
                        </span>
                    </div>

                    <div class="card-body">
                        <small class="text-secondary">Elektronik</small>
                        <h6 class="product-name mt-1">Wireless Headphone</h6>

                        <div class="rating mb-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span class="text-secondary">(75)</span>
                        </div>

                        <div class="product-price">Rp425.000</div>
                        <span class="old-price">Rp500.000</span>

                        <button class="btn btn-primary w-100 mt-3 btn-sm">
                            <i class="bi bi-cart-plus me-1"></i> Tambah Keranjang
                        </button>
                    </div>

                </div>
            </div>


            <!-- PRODUK 4 -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm">

                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500" class="card-img-top"
                        alt="Watch">

                    <div class="card-body">
                        <small class="text-secondary">Accessories</small>
                        <h6 class="product-name mt-1">Classic Analog Watch</h6>

                        <div class="rating mb-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <span class="text-secondary">(150)</span>
                        </div>

                        <div class="product-price">Rp275.000</div>

                        <button class="btn btn-primary w-100 mt-3 btn-sm">
                            <i class="bi bi-cart-plus me-1"></i> Tambah Keranjang
                        </button>
                    </div>

                </div>
            </div>

        </div>

    </section>


    <!-- PROMO BANNER -->
    <section class="container my-5">

        <div class="banner">
            <div class="row align-items-center">

                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark mb-3">
                        SPECIAL OFFER
                    </span>

                    <h2>Diskon Spesial Hingga 50%!</h2>

                    <p class="text-white-50 mt-3">
                        Jangan lewatkan kesempatan mendapatkan produk
                        favoritmu dengan harga spesial.
                    </p>

                    <a href="#produk" class="btn btn-light rounded-pill px-4 mt-2">
                        Lihat Promo
                    </a>
                </div>

                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <i class="bi bi-tags-fill" style="font-size: 110px; color: #facc15;"></i>
                </div>

            </div>
        </div>

    </section>


    <!-- PRODUK TERLARIS -->
    <section class="container my-5">

        <div class="mb-4">
            <h3 class="section-title">Produk Terlaris</h3>
            <p class="text-secondary">Produk yang paling banyak diminati pelanggan</p>
        </div>

        <div class="row g-4">

            <div class="col-6 col-md-3">
                <div class="card product-card shadow-sm">
                    <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=500" class="card-img-top"
                        alt="Smartwatch">
                    <div class="card-body">
                        <small class="text-secondary">Elektronik</small>
                        <h6 class="product-name">Smartwatch Pro</h6>
                        <div class="product-price">Rp650.000</div>
                        <div class="rating mt-2">
                            <i class="bi bi-star-fill"></i> 4.9
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card product-card shadow-sm">
                    <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500" class="card-img-top"
                        alt="Bag">
                    <div class="card-body">
                        <small class="text-secondary">Fashion</small>
                        <h6 class="product-name">Premium Leather Bag</h6>
                        <div class="product-price">Rp290.000</div>
                        <div class="rating mt-2">
                            <i class="bi bi-star-fill"></i> 4.8
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card product-card shadow-sm">
                    <img src="https://images.unsplash.com/photo-1503602642458-232111445657?w=500" class="card-img-top"
                        alt="Chair">
                    <div class="card-body">
                        <small class="text-secondary">Home Living</small>
                        <h6 class="product-name">Minimalist Chair</h6>
                        <div class="product-price">Rp450.000</div>
                        <div class="rating mt-2">
                            <i class="bi bi-star-fill"></i> 4.7
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card product-card shadow-sm">
                    <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=500" class="card-img-top"
                        alt="Camera">
                    <div class="card-body">
                        <small class="text-secondary">Elektronik</small>
                        <h6 class="product-name">Vintage Camera</h6>
                        <div class="product-price">Rp1.250.000</div>
                        <div class="rating mt-2">
                            <i class="bi bi-star-fill"></i> 4.9
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </section>


    <!-- NEWSLETTER -->
    <section class="container my-5">
        <div class="newsletter text-center">

            <h3 class="section-title">Dapatkan Promo Menarik!</h3>

            <p class="text-secondary mt-2">
                Berlangganan newsletter kami untuk mendapatkan informasi
                produk dan promo terbaru.
            </p>

            <form class="row justify-content-center mt-4 g-2">
                <div class="col-md-5">
                    <input type="email" class="form-control rounded-pill py-3" placeholder="Masukkan email kamu">
                </div>

                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary w-100 py-3">
                        Berlangganan
                    </button>
                </div>
            </form>

        </div>
    </section>
@endsection