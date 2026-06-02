<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Laporan Kebersihan Kamar</h2><span class="breadcrumb">Report / Kebersihan Kamar (Status Kotor)</span></div>
        <div class="table-controls"><button class="btn btn-primary" onclick="window.print()"><i data-lucide="printer"></i> Cetak</button></div>
        <table class="data-table">
            <thead><tr><th>No. Kamar</th><th>Lantai</th><th>Status</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item): ?>
                <tr>
                    <td><strong><?= esc($item['room_number']) ?></strong></td>
                    <td>Lantai <?= esc($item['floor']) ?></td>
                    <td><span style="background:#fff3e0;color:#e65100;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;">Kotor - Perlu Dibersihkan</span></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="3" style="text-align:center;padding:20px;">✅ Semua kamar sudah bersih!</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
