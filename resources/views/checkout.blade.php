<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>KantinQR - Checkout</title>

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
                        <span>checkout & status pesanan</span>
                    </div>
                </div>
                <div class="nav-actions">
                    <select class="store-select" name="store">
                        <option selected>Warung Pak Agus</option>
                        <option>Warung Bu Sari</option>
                        <option>Kantin Nusantara</option>
                    </select>
                    <span class="pill">Meja A-12</span>
                    <button class="ghost" type="button">Kembali ke menu</button>
                </div>
            </header>

            <section class="hero">
                <div class="hero-left reveal delay-1">
                    <span class="tag">Checkout selesai</span>
                    <h1>Pesananmu sedang disiapkan.</h1>
                    <p>
                        Terima kasih! Kamu bisa pantau statusnya di bawah. Estimasi selesai 7-10 menit.
                    </p>

                    <div class="card" style="margin-top: 20px;">
                        <div style="font-size: 12px; color: #7a6c60;">Nama pemesan</div>
                        <strong style="display: block; margin-top: 6px; font-size: 16px;">Alya Mikhailovna</strong>
                        <div class="menu-row" style="margin-top: 14px;">
                            <strong>Kode pesanan</strong>
                            <span class="tag-mini">#KQ-2481</span>
                        </div>
                        <div class="menu-row" style="margin-top: 10px;">
                            <span>Metode bayar</span>
                            <span class="price">QRIS</span>
                        </div>
                        <div class="menu-row" style="margin-top: 10px;">
                            <span>Status</span>
                            <span class="tag-mini">dapur</span>
                        </div>
                    </div>

                    <div class="hero-actions">
                        <button class="cta" type="button">Lihat status real-time</button>
                        <button class="ghost" type="button">Pesan lagi</button>
                    </div>
                </div>

                <div class="hero-right reveal delay-2">
                    <div class="card card--dark">
                        <div class="card-header">
                            <div>
                                <div style="font-size: 12px; color: #fbd5a7;">Warung Pak Agus</div>
                                <h3 style="margin-top: 4px;">Sedang dimasak</h3>
                            </div>
                            <span class="status-dot">aktif</span>
                        </div>
                        <div class="qr-box">[Kartu status dapur]</div>
                        <div style="margin-top: 16px; font-size: 13px; color: #fbd5a7;">
                            Perkiraan selesai: 7 menit
                        </div>
                    </div>
                    <div class="card">
                        <div class="menu-row">
                            <strong>Notifikasi</strong>
                            <span class="tag-mini">aktif</span>
                        </div>
                        <p style="margin-top: 8px; color: #6f5f52; font-size: 14px;">
                            Kami akan memberi tahu saat pesanan siap diambil.
                        </p>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section-title reveal delay-1">
                    <div>
                        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 24px;">Ringkasan pesanan</h2>
                        <p style="color: #7a6c60; font-size: 14px;">Detail item yang sudah dikonfirmasi.</p>
                    </div>
                    <button class="ghost" type="button">Unduh struk</button>
                </div>

                <div class="menu-layout">
                    <div class="menu-grid reveal delay-2">
                        <article class="menu-card">
                            <div class="menu-row">
                                <div>
                                    <strong>Mie Pedas Signature</strong>
                                    <div style="font-size: 13px; color: #7a6c60;">Level 3, extra bawang</div>
                                </div>
                                <span class="tag-mini">x1</span>
                            </div>
                            <div class="menu-row">
                                <span>Rp 18.000</span>
                                <span class="price">Rp 18.000</span>
                            </div>
                        </article>
                        <article class="menu-card">
                            <div class="menu-row">
                                <div>
                                    <strong>Es Kopi Susu</strong>
                                    <div style="font-size: 13px; color: #7a6c60;">Less sugar</div>
                                </div>
                                <span class="tag-mini">x1</span>
                            </div>
                            <div class="menu-row">
                                <span>Rp 12.000</span>
                                <span class="price">Rp 12.000</span>
                            </div>
                        </article>
                        <article class="menu-card">
                            <div class="menu-row">
                                <div>
                                    <strong>Dimsum Mix</strong>
                                    <div style="font-size: 13px; color: #7a6c60;">Sambal terpisah</div>
                                </div>
                                <span class="tag-mini">x1</span>
                            </div>
                            <div class="menu-row">
                                <span>Rp 15.000</span>
                                <span class="price">Rp 15.000</span>
                            </div>
                        </article>
                    </div>

                    <aside class="cart reveal delay-3">
                        <strong>Rincian pembayaran</strong>
                        <div class="cart-item">
                            <span>Subtotal</span>
                            <span>Rp 45.000</span>
                        </div>
                        <div class="cart-item">
                            <span>Biaya layanan</span>
                            <span>Rp 1.000</span>
                        </div>
                        <div class="cart-item">
                            <span>Voucher</span>
                            <span>- Rp 3.000</span>
                        </div>
                        <div class="cart-total">
                            <span>Total</span>
                            <span>Rp 43.000</span>
                        </div>
                        <button class="cta" type="button">Lihat status dapur</button>
                        <button class="ghost" type="button">Hubungi kasir</button>
                    </aside>
                </div>
            </section>
            <section class="section">
                <div class="section-title reveal delay-1">
                    <div>
                        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 24px;">Langkah berikutnya</h2>
                        <p style="color: #7a6c60; font-size: 14px;">Apa yang bisa dilakukan setelah checkout.</p>
                    </div>
                </div>
                <div class="steps reveal delay-2">
                    <div class="step-card">
                        <strong>1. Tunggu notifikasi</strong>
                        <p style="margin-top: 6px; color: #7a6c60; font-size: 14px;">
                            Kamu akan mendapat update saat pesanan siap diambil.
                        </p>
                    </div>
                    <div class="step-card">
                        <strong>2. Ambil di counter</strong>
                        <p style="margin-top: 6px; color: #7a6c60; font-size: 14px;">
                            Tunjukkan kode pesanan ke kasir atau dapur.
                        </p>
                    </div>
                    <div class="step-card">
                        <strong>3. Beri rating</strong>
                        <p style="margin-top: 6px; color: #7a6c60; font-size: 14px;">
                            Bantu kami dengan masukan singkat setelah makan.
                        </p>
                    </div>
                </div>
            </section>

            <footer class="footer reveal delay-3">
                <div>KantinQR - UI/UX checkout</div>
                <div>Status pesanan real-time</div>
            </footer>
        </div>
    </body>
</html>
