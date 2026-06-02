<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Laporan Stok Barang</h2><span class="breadcrumb">Report / Stok Barang</span></div>
        <div class="table-controls"><button class="btn btn-primary" onclick="window.print()"><i data-lucide="printer"></i> Cetak</button></div>
        <table class="data-table">
            <thead><tr><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Satuan</th><th>Min. Stok</th><th>Status</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item):
                $low = $item['quantity'] <= $item['min_stock'];
                $c = $low ? '#fce4ec;color:#c62828' : '#e8f5e9;color:#2e7d32';
                $label = $low ? 'Stok Rendah!' : 'Aman';
            ?>
                <tr>
                    <td><strong><?= esc($item['item_name']) ?></strong></td>
                    <td><?= esc($item['category']) ?></td>
                    <td style="<?= $low ? 'color:#c62828;font-weight:600;' : '' ?>"><?= esc($item['quantity']) ?></td>
                    <td><?= esc($item['unit']) ?></td>
                    <td><?= esc($item['min_stock']) ?></td>
                    <td><span style="background:<?= $c ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= $label ?></span></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="6" style="text-align:center;padding:20px;">Tidak ada data stok</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
