<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Laporan Tagihan Tamu</h2><span class="breadcrumb">Report / Tagihan Tamu (Sedang Menginap)</span></div>
        <div class="table-controls"><button class="btn btn-primary" onclick="window.print()"><i data-lucide="printer"></i> Cetak</button></div>
        <table class="data-table">
            <thead><tr><th>Kamar</th><th>Tipe</th><th>Tanggal</th><th>Tagihan</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item): ?>
                <tr>
                    <td><strong><?= esc($item['room_name']) ?></strong></td>
                    <td><?= esc($item['type']) ?></td>
                    <td><?= date('d M, Y', strtotime($item['report_date'])) ?></td>
                    <td style="color:#c62828;font-weight:600;">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="4" style="text-align:center;padding:20px;">Tidak ada tamu yang sedang menginap</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
