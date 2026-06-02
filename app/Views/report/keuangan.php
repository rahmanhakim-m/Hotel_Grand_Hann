<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Laporan Keuangan</h2><span class="breadcrumb">Report / Keuangan</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="window.print()"><i data-lucide="printer"></i> Cetak</button>
        </div>
        <table class="data-table">
            <thead><tr><th>Kamar</th><th>Tipe</th><th>Status</th><th>Tanggal</th><th>Harga</th></tr></thead>
            <tbody>
            <?php $total = 0; if(!empty($items)): foreach($items as $item): $total += $item['price']; ?>
                <tr>
                    <td><strong><?= esc($item['room_name']) ?></strong></td>
                    <td><?= esc($item['type']) ?></td>
                    <td><?= esc($item['status']) ?></td>
                    <td><?= date('d M, Y', strtotime($item['report_date'])) ?></td>
                    <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" style="text-align:center;padding:20px;">Tidak ada data</td></tr>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr style="background:#f5f5f5;font-weight:600;">
                    <td colspan="4" style="text-align:right;padding:12px;">Total Pendapatan:</td>
                    <td style="padding:12px;color:#2e7d32;font-size:16px;">Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
