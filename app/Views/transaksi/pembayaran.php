<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Pembayaran</h2><span class="breadcrumb">Transaksi / Pembayaran</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah Pembayaran</button>
            <div class="search-box"><input type="text" placeholder="Cari..."></div>
        </div>
        <table class="data-table">
            <thead><tr><th>Tamu</th><th>No. Kamar</th><th>Total</th><th>Metode</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item):
                $c = $item['status']=='Lunas' ? '#e8f5e9;color:#2e7d32' : '#fce4ec;color:#c62828';
            ?>
                <tr>
                    <td><strong><?= esc($item['guest_name']) ?></strong></td>
                    <td><?= esc($item['room_number']) ?></td>
                    <td>Rp <?= number_format($item['total_amount'], 0, ',', '.') ?></td>
                    <td><?= esc($item['payment_method']) ?></td>
                    <td><span style="background:<?= $c ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['status']) ?></span></td>
                    <td><?= date('d M, Y', strtotime($item['payment_date'])) ?></td>
                    <td class="actions">
                        <a href="#" onclick="editItem(<?= $item['id'] ?>,'<?= esc($item['guest_name']) ?>','<?= esc($item['room_number']) ?>',<?= $item['total_amount'] ?>,'<?= esc($item['payment_method']) ?>','<?= esc($item['status']) ?>')"><i data-lucide="edit-3"></i></a>
                        <a href="<?= base_url('transaksi/pembayaran_delete/'.$item['id']) ?>" onclick="return confirm('Hapus data ini?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7" style="text-align:center;padding:20px;">Belum ada data pembayaran</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<div id="dataModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;">
    <div style="background:#fff;width:450px;margin:80px auto;padding:24px;border-radius:10px;">
        <h3 id="modalTitle" style="margin-bottom:16px;color:#333;">Tambah Pembayaran</h3>
        <form id="dataForm" method="post" action="<?= base_url('transaksi/pembayaran_create') ?>">
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Nama Tamu</label><br><input type="text" name="guest_name" id="f_guest" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">No. Kamar</label><br><input type="text" name="room_number" id="f_room" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Total (Rp)</label><br><input type="number" name="total_amount" id="f_total" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Metode Bayar</label><br><select name="payment_method" id="f_method" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><option>Cash</option><option>Debit</option><option>Credit Card</option><option>Transfer</option></select></div>
            <div style="margin-bottom:16px;"><label style="color:#555;font-size:13px;">Status</label><br><select name="status" id="f_status" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><option>Belum Lunas</option><option>Lunas</option></select></div>
            <div style="text-align:right;"><button type="button" onclick="document.getElementById('dataModal').style.display='none'" style="padding:8px 16px;background:#eee;border:none;border-radius:6px;cursor:pointer;margin-right:8px;">Batal</button><button type="submit" style="padding:8px 16px;background:#1e88e5;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan</button></div>
        </form>
    </div>
</div>
<script>
function showAddModal(){document.getElementById('modalTitle').innerText='Tambah Pembayaran';document.getElementById('dataForm').action='<?= base_url("transaksi/pembayaran_create") ?>';document.getElementById('f_guest').value='';document.getElementById('f_room').value='';document.getElementById('f_total').value='';document.getElementById('f_method').value='Cash';document.getElementById('f_status').value='Belum Lunas';document.getElementById('dataModal').style.display='block';}
function editItem(id,g,r,t,m,s){document.getElementById('modalTitle').innerText='Edit Pembayaran';document.getElementById('dataForm').action='<?= base_url("transaksi/pembayaran_update/") ?>'+id;document.getElementById('f_guest').value=g;document.getElementById('f_room').value=r;document.getElementById('f_total').value=t;document.getElementById('f_method').value=m;document.getElementById('f_status').value=s;document.getElementById('dataModal').style.display='block';}
</script>
<?= $this->endSection() ?>
