<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Laporan Data Tamu</h2><span class="breadcrumb">Report / Data Tamu</span></div>
        <div class="table-controls"><button class="btn btn-primary" onclick="window.print()"><i data-lucide="printer"></i> Cetak</button></div>
        <table class="data-table">
            <thead><tr><th>Nama</th><th>NIK</th><th>Telepon</th><th>Email</th><th>Alamat</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item): ?>
                <tr>
                    <td><strong><?= esc($item['name']) ?></strong></td>
                    <td><?= esc($item['identity_number']) ?></td>
                    <td><?= esc($item['phone']) ?></td>
                    <td><?= esc($item['email']) ?></td>
                    <td><?= esc($item['address']) ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" style="text-align:center;padding:20px;">Tidak ada data tamu</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        <div style="padding:12px;color:#888;font-size:13px;">Total Tamu Terdaftar: <strong><?= count($items ?? []) ?></strong></div>
    </div>
</div>
<?= $this->endSection() ?>
