<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="main-grid">
    <div class="table-section card" style="width: 100%; grid-column: 1 / -1;">
        <div class="table-header">
            <h2>Data Menunggu Check-In</h2>
            <span class="breadcrumb">Transaksi / Check-In</span>
        </div>

        <div class="table-controls">
            <div class="search-box">
                <input type="text" placeholder="Cari nama kamar / tamu...">
            </div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Root name</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Report date</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($bookings) && is_array($bookings)): ?>
                    <?php foreach($bookings as $row): ?>
                    <tr>
                        <td><strong><?= esc($row['room_name']) ?></strong></td>
                        <td><?= esc($row['type']) ?></td>
                        <td><span style="background:#e3f2fd; color:#1976d2; padding:4px 8px; border-radius:4px; font-size:12px; font-weight:600;"><?= esc($row['status']) ?></span></td>
                        <td><?= date('d M, Y', strtotime($row['report_date'])) ?></td>
                        <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                        <td class="actions">
                            <a href="<?= base_url('home/process_checkin/'.$row['id']) ?>" class="btn btn-primary" onclick="return confirm('Proses Check-in untuk tamu ini?');" style="text-decoration:none; display:inline-block; font-size:13px; padding:6px 12px; border-radius:4px;"><i data-lucide="log-in" style="width:14px; height:14px; margin-right:4px;"></i> Proses Check-In</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align: center; padding: 20px;">Tidak ada tamu yang menunggu Check-in hari ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
