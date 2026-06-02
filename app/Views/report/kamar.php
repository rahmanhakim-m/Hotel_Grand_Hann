<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Laporan Kamar</h2><span class="breadcrumb">Report / Laporan Kamar</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="window.print()"><i data-lucide="printer"></i> Cetak</button>
        </div>
        <table class="data-table">
            <thead><tr><th>No. Kamar</th><th>Lantai</th><th>Status</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item):
                $colors = ['Tersedia'=>'#e8f5e9;color:#2e7d32','Terisi'=>'#e3f2fd;color:#1565c0','Kotor'=>'#fff3e0;color:#e65100','Maintenance'=>'#fce4ec;color:#c62828'];
                $c = $colors[$item['status']] ?? '#eee;color:#333';
            ?>
                <tr>
                    <td><strong><?= esc($item['room_number']) ?></strong></td>
                    <td>Lantai <?= esc($item['floor']) ?></td>
                    <td><span style="background:<?= $c ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['status']) ?></span></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="3" style="text-align:center;padding:20px;">Tidak ada data</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        <?php if(!empty($items)):
            $total = count($items);
            $tersedia = count(array_filter($items, fn($i) => $i['status']=='Tersedia'));
            $terisi = count(array_filter($items, fn($i) => $i['status']=='Terisi'));
            $kotor = count(array_filter($items, fn($i) => $i['status']=='Kotor'));
            $maint = count(array_filter($items, fn($i) => $i['status']=='Maintenance'));
        ?>
        <div style="display:flex;gap:16px;padding:16px;flex-wrap:wrap;">
            <div style="flex:1;background:#e8f5e9;padding:16px;border-radius:8px;text-align:center;min-width:120px;"><strong style="font-size:24px;color:#2e7d32;"><?= $tersedia ?></strong><br><span style="font-size:13px;color:#555;">Tersedia</span></div>
            <div style="flex:1;background:#e3f2fd;padding:16px;border-radius:8px;text-align:center;min-width:120px;"><strong style="font-size:24px;color:#1565c0;"><?= $terisi ?></strong><br><span style="font-size:13px;color:#555;">Terisi</span></div>
            <div style="flex:1;background:#fff3e0;padding:16px;border-radius:8px;text-align:center;min-width:120px;"><strong style="font-size:24px;color:#e65100;"><?= $kotor ?></strong><br><span style="font-size:13px;color:#555;">Kotor</span></div>
            <div style="flex:1;background:#fce4ec;padding:16px;border-radius:8px;text-align:center;min-width:120px;"><strong style="font-size:24px;color:#c62828;"><?= $maint ?></strong><br><span style="font-size:13px;color:#555;">Maintenance</span></div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
