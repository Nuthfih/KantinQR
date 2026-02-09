<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>KantinQR</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link
            href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&plus-jakarta-sans:400,500,600,700"
            rel="stylesheet"
        />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="ui-body">
        <div class="bg-orb bg-orb--one"></div>
        <div class="bg-orb bg-orb--two"></div>

        <div class="shell">
            <header class="nav reveal">
                <div class="brand">
                    <div class="brand-mark">KQ</div>
                    <div class="brand-text">
                        <strong>KantinQR</strong>
                        <span>pesan cepat, antre singkat</span>
                    </div>
                </div>
                <div class="nav-actions">
                    <select class="store-select" name="store">
                        <option selected>Warung Pak Agus</option>
                        <option>Warung Bu Sari</option>
                        <option>Kantin Nusantara</option>
                    </select>
                    <span class="pill">Buka hari ini 09:00 - 20:00</span>
                    <button class="ghost" type="button">Lihat menu</button>
                    <button class="cta" type="button">Scan QR</button>
                </div>
            </header>

            <section class="hero">
                <div class="hero-left reveal delay-1">
                    <span class="tag">Scan QR meja -> pesan -> selesai</span>
                    <h1>Rancang pengalaman pesan kantin secepat chat.</h1>
                    <p>
                        Sistem pemesanan berbasis QR untuk kantin kampus: pelanggan scan QR meja, pilih menu
                        favorit, bayar, lalu pantau status pesanan real-time.
                    </p>
                    <div class="card" style="margin-top: 18px;">
                        <div style="font-size: 12px; color: #7a6c60;">Nama pemesan</div>
                        <strong style="display: block; margin-top: 6px; font-size: 16px;">Alya Pratama</strong>
                    </div>
                    <div class="hero-actions">
                        <button class="cta" type="button">Mulai dari QR</button>
                        <button class="ghost" type="button">Lihat keranjang</button>
                    </div>
                    <div class="hero-stats">
                        <div class="stat">
                            <strong>4-6 menit</strong>
                            rata-rata selesai
                        </div>
                        <div class="stat">
                            <strong>30+ menu</strong>
                            siap setiap hari
                        </div>
                        <div class="stat">
                            <strong>Tanpa antre</strong>
                            dari meja
                        </div>
                    </div>
                </div>
                <div class="hero-right reveal delay-2">
                    <div class="card card--dark">
                        <div class="card-header">
                            <div>
                                <div style="font-size: 12px; color: #fbd5a7;">Warung Pak Agus</div>
                                <h3 style="margin-top: 4px;">Meja A-12</h3>
                            </div>
                            <span class="status-dot">aktif</span>
                        </div>
                        <div class="qr-box">[QR Code Meja A-12]</div>
                        <div class="table-grid">
                            <div class="table-pill">A-10</div>
                            <div class="table-pill">A-11</div>
                            <div class="table-pill">A-12</div>
                            <div class="table-pill">B-02</div>
                            <div class="table-pill">B-03</div>
                            <div class="table-pill">B-04</div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="menu-row">
                            <strong>Status pesanan</strong>
                            <span class="tag-mini">dapur</span>
                        </div>
                        <p style="margin-top: 8px; color: #6f5f52; font-size: 14px;">
                            2 pesanan sedang dimasak. Estimasi 7 menit.
                        </p>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section-title reveal delay-1">
                    <div>
                        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 24px;">Menu populer</h2>
                        <p style="color: #7a6c60; font-size: 14px;">Favorit pelanggan untuk cepat siap.</p>
                    </div>
                    <button class="ghost" type="button">Lihat semua</button>
                </div>
                <div class="chip-group">
                    <span class="chip is-active">Semua</span>
                    <span class="chip">Mie</span>
                    <span class="chip">Ayam</span>
                    <span class="chip">Minuman</span>
                    <span class="chip">Snack</span>
                </div>

                <div class="menu-layout">
                    <div class="menu-grid reveal delay-2">
                        <article class="menu-card">
                            <div class="img-placeholder"></div>
                            <div class="menu-row">
                                <div>
                                    <strong>Mie Pedas Signature</strong>
                                    <div style="font-size: 13px; color: #7a6c60;">Level 1-5</div>
                                </div>
                                <span class="tag-mini">best</span>
                            </div>
                            <div class="menu-row">
                                <span class="price">Rp 18.000</span>
                                <button class="cta" type="button">Tambah</button>
                            </div>
                        </article>
                        <article class="menu-card">
                            <div class="img-placeholder"></div>
                            <div class="menu-row">
                                <div>
                                    <strong>Ayam Crispy Sambal</strong>
                                    <div style="font-size: 13px; color: #7a6c60;">Paket nasi</div>
                                </div>
                                <span class="tag-mini">baru</span>
                            </div>
                            <div class="menu-row">
                                <span class="price">Rp 22.000</span>
                                <button class="cta" type="button">Tambah</button>
                            </div>
                        </article>
                        <article class="menu-card">
                            <div class="img-placeholder"></div>
                            <div class="menu-row">
                                <div>
                                    <strong>Es Kopi Susu</strong>
                                    <div style="font-size: 13px; color: #7a6c60;">Gula aren</div>
                                </div>
                                <span class="tag-mini">dingin</span>
                            </div>
                            <div class="menu-row">
                                <span class="price">Rp 12.000</span>
                                <button class="cta" type="button">Tambah</button>
                            </div>
                        </article>
                        <article class="menu-card">
                            <div class="img-placeholder"></div>
                            <div class="menu-row">
                                <div>
                                    <strong>Dimsum Mix</strong>
                                    <div style="font-size: 13px; color: #7a6c60;">5 pcs</div>
                                </div>
                                <span class="tag-mini">cepat</span>
                            </div>
                            <div class="menu-row">
                                <span class="price">Rp 15.000</span>
                                <button class="cta" type="button">Tambah</button>
                            </div>
                        </article>
                    </div>

                    <aside class="cart reveal delay-3">
                        <strong>Keranjang</strong>
                        <div class="cart-item">
                            <span>Mie Pedas Signature</span>
                            <span>Rp 18.000</span>
                        </div>
                        <div class="cart-item">
                            <span>Es Kopi Susu</span>
                            <span>Rp 12.000</span>
                        </div>
                        <div class="cart-item">
                            <span>Biaya layanan</span>
                            <span>Rp 1.000</span>
                        </div>
                        <div class="cart-total">
                            <span>Total</span>
                            <span>Rp 31.000</span>
                        </div>
                        <a class="cta" href="/checkout">Checkout sekarang</a>
                        <button class="ghost" type="button">Tambah catatan</button>
                    </aside>
                </div>
            </section>

            <section class="section">
                <div class="section-title reveal delay-1">
                    <div>
                        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 24px;">Alur pemesanan</h2>
                        <p style="color: #7a6c60; font-size: 14px;">Mobile-first, cepat, dan jelas.</p>
                    </div>
                </div>
                <div class="steps reveal delay-2">
                    <div class="step-card">
                        <strong>1. Scan QR meja</strong>
                        <p style="margin-top: 6px; color: #7a6c60; font-size: 14px;">
                            QR otomatis mengenali meja dan membuka menu sesuai lokasi.
                        </p>
                    </div>
                    <div class="step-card">
                        <strong>2. Pilih menu & catatan</strong>
                        <p style="margin-top: 6px; color: #7a6c60; font-size: 14px;">
                            Atur level pedas, topping, dan catatan tambahan tanpa ribet.
                        </p>
                    </div>
                    <div class="step-card">
                        <strong>3. Checkout & pantau</strong>
                        <p style="margin-top: 6px; color: #7a6c60; font-size: 14px;">
                            Bayar digital atau tunai, lalu lihat status dari dapur.
                        </p>
                    </div>
                </div>
            </section>

            <footer class="footer reveal delay-3">
                <div>KantinQR - UI/UX draft</div>
                <div>Scan QR -> pesan -> selesai</div>
            </footer>
        </div>
    </body>
</html>
