<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Grand Hann - Operational System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?= base_url('luxury-ui/style.css') ?>">
    <style>
        .sidebar-nav a { text-decoration: none; color: inherit; display: block; }
        .sidebar-nav li { cursor: pointer; }
        .sidebar-nav li a { padding-left: 20px; display: block; height: 100%; width: 100%; }
        .sidebar-nav li:hover { color: #007bff; }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <div class="logo-icon">H</div>
                    <div class="logo-text">
                        <span class="hotel-name">HOTEL</span>
                        <span class="grand-hann">GRAND HANN</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="<?= base_url('/') ?>">
                    <div class="nav-item">
                        <i data-lucide="home"></i>
                        <span>Utama</span>
                    </div>
                </a>

                <div class="nav-group active">
                    <div class="nav-item has-submenu" data-target="data-master">
                        <i data-lucide="grid"></i>
                        <span>Data Master</span>
                        <i data-lucide="chevron-down" class="chevron"></i>
                    </div>
                    <ul class="submenu show" id="data-master">
                        <li><a href="<?= base_url('master/data_kamar') ?>">Data Kamar</a></li>
                        <li><a href="<?= base_url('master/tipe_kamar') ?>">Tipe Kamar</a></li>
                        <li><a href="<?= base_url('master/data_tamu') ?>">Data Tamu</a></li>
                        <li><a href="<?= base_url('master/fasilitas') ?>">Fasilitas Kamar</a></li>
                        <li><a href="<?= base_url('master/karyawan') ?>">Karyawan</a></li>
                    </ul>
                </div>

                <div class="nav-group active">
                    <div class="nav-item has-submenu" data-target="transaksi">
                        <i data-lucide="arrow-right-left"></i>
                        <span>Transaksi</span>
                        <i data-lucide="chevron-down" class="chevron"></i>
                    </div>
                    <ul class="submenu show" id="transaksi">
                        <li><a href="<?= base_url('home/reservasi') ?>">Reservasi/Booking</a></li>
                        <li><a href="<?= base_url('home/checkin') ?>">Check-In</a></li>
                        <li><a href="<?= base_url('home/checkout') ?>">Check-Out</a></li>
                        <li><a href="<?= base_url('transaksi/layanan') ?>">Layanan Kamar</a></li>
                        <li><a href="<?= base_url('transaksi/pembayaran') ?>">Pembayaran</a></li>
                        <li><a href="<?= base_url('transaksi/housekeeping') ?>">Housekeeping</a></li>
                    </ul>
                </div>

                <div class="nav-group active">
                    <div class="nav-item has-submenu" data-target="report">
                        <i data-lucide="file-text"></i>
                        <span>Report/Laporan</span>
                        <i data-lucide="chevron-down" class="chevron"></i>
                    </div>
                    <ul class="submenu show" id="report">
                        <li><a href="<?= base_url('report/kamar') ?>">Laporan Kamar</a></li>
                        <li><a href="<?= base_url('report/keuangan') ?>">Laporan Keuangan</a></li>
                        <li><a href="<?= base_url('report/tagihan') ?>">Laporan Tagihan Tamu</a></li>
                        <li><a href="<?= base_url('report/kebersihan') ?>">Laporan Kebersihan Kamar</a></li>
                        <li><a href="<?= base_url('report/stok') ?>">Laporan Stok Barang</a></li>
                        <li><a href="<?= base_url('report/tamu') ?>">Laporan Data Tamu</a></li>
                        <li><a href="<?= base_url('report/batal') ?>">Laporan Pesanan Batal</a></li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <h1>Hotel Grand Hann</h1>
                    <p>Operational System</p>
                </div>
                <div class="header-right">
                    <div class="header-icon">
                        <i data-lucide="message-square"></i>
                        <span class="badge">1</span>
                    </div>
                    <div class="user-profile">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?= session()->get('user_name') ?? 'Guest' ?>" alt="User">
                        <div class="user-info">
                            <span class="user-name"><?= session()->get('user_name') ?? 'Guest' ?></span>
                            <span class="user-role"><?= ucfirst(session()->get('user_role') ?? 'staff') ?></span>
                        </div>
                    </div>
                    <a href="<?= base_url('auth/logout') ?>" title="Logout" style="text-decoration:none;">
                        <div class="header-icon" style="cursor:pointer; color:#e53935;">
                            <i data-lucide="log-out"></i>
                        </div>
                    </a>
                </div>
            </header>

            <!-- Navigation Tabs -->
            <nav class="tabs-bar">
                <div class="tab active"><?= isset($page_title) ? $page_title : 'Dashboard' ?></div>
            </nav>

            <div class="content-body">
                <!-- Content injected here -->
                <?= $this->renderSection('content') ?>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <span>Copyright © Hotel Grand Hann. All rights reserved.</span>
                <span>System info position: 112.2071 20:26</span>
            </footer>
        </main>
    </div>

    <script src="<?= base_url('luxury-ui/script.js') ?>"></script>
    <script>
        lucide.createIcons();
    </script>
    
    <!-- Render extra scripts -->
    <?= $this->renderSection('scripts') ?>
</body>
</html>
