<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Laporan Pesanan Selesai/Batal</h2><span class="breadcrumb">Report / Pesanan Selesai & Batal</span></div>
        <div class="table-controls"><button class="btn btn-primary" onclick="window.print()"><i data-lucide="printer"></i> Cetak</button></div>
        <table class="data-table">
            <thead><tr><th>Kamar</th><th>Tipe</th><th>Status</th><th>Tanggal</th><th>Harga</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item): ?>
                <tr>
                    <td><strong><?= esc($item['room_name']) ?></strong></td>
                    <td><?= esc($item['type']) ?></td>
                    <td><span style="background:#e8f5e9;color:#2e7d32;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['status']) ?></span></td>
                    <td><?= date('d M, Y', strtotime($item['report_date'])) ?></td>
                    <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" style="text-align:center;padding:20px;">Tidak ada data pesanan selesai/batal</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
