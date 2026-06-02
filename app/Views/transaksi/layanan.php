<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Layanan Kamar</h2><span class="breadcrumb">Transaksi / Layanan Kamar</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah Layanan</button>
            <div class="search-box"><input type="text" placeholder="Cari..."></div>
        </div>
        <table class="data-table">
            <thead><tr><th>No. Kamar</th><th>Layanan</th><th>Qty</th><th>Harga</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item):
                $sc = ['Pending'=>'#fff3e0;color:#e65100','Proses'=>'#e3f2fd;color:#1565c0','Selesai'=>'#e8f5e9;color:#2e7d32'];
                $c = $sc[$item['status']] ?? '#eee;color:#333';
            ?>
                <tr>
                    <td><strong><?= esc($item['room_number']) ?></strong></td>
                    <td><?= esc($item['service_name']) ?></td>
                    <td><?= esc($item['quantity']) ?></td>
                    <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                    <td><span style="background:<?= $c ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['status']) ?></span></td>
                    <td><?= date('d M, Y H:i', strtotime($item['order_date'])) ?></td>
                    <td class="actions">
                        <a href="#" onclick="editItem(<?= $item['id'] ?>,'<?= esc($item['room_number']) ?>','<?= esc($item['service_name']) ?>',<?= $item['quantity'] ?>,<?= $item['price'] ?>,'<?= esc($item['status']) ?>')"><i data-lucide="edit-3"></i></a>
                        <a href="<?= base_url('transaksi/layanan_delete/'.$item['id']) ?>" onclick="return confirm('Hapus layanan ini?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7" style="text-align:center;padding:20px;">Belum ada data layanan</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<div id="dataModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;">
    <div style="background:#fff;width:450px;margin:80px auto;padding:24px;border-radius:10px;">
        <h3 id="modalTitle" style="margin-bottom:16px;color:#333;">Tambah Layanan</h3>
        <form id="dataForm" method="post" action="<?= base_url('transaksi/layanan_create') ?>">
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">No. Kamar</label><br><input type="text" name="room_number" id="f_room" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Nama Layanan</label><br><input type="text" name="service_name" id="f_service" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Jumlah</label><br><input type="number" name="quantity" id="f_qty" value="1" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Harga (Rp)</label><br><input type="number" name="price" id="f_price" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:16px;"><label style="color:#555;font-size:13px;">Status</label><br><select name="status" id="f_status" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><option>Pending</option><option>Proses</option><option>Selesai</option></select></div>
            <div style="text-align:right;"><button type="button" onclick="document.getElementById('dataModal').style.display='none'" style="padding:8px 16px;background:#eee;border:none;border-radius:6px;cursor:pointer;margin-right:8px;">Batal</button><button type="submit" style="padding:8px 16px;background:#1e88e5;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan</button></div>
        </form>
    </div>
</div>
<script>
function showAddModal(){document.getElementById('modalTitle').innerText='Tambah Layanan';document.getElementById('dataForm').action='<?= base_url("transaksi/layanan_create") ?>';document.getElementById('f_room').value='';document.getElementById('f_service').value='';document.getElementById('f_qty').value='1';document.getElementById('f_price').value='';document.getElementById('f_status').value='Pending';document.getElementById('dataModal').style.display='block';}
function editItem(id,r,s,q,p,st){document.getElementById('modalTitle').innerText='Edit Layanan';document.getElementById('dataForm').action='<?= base_url("transaksi/layanan_update/") ?>'+id;document.getElementById('f_room').value=r;document.getElementById('f_service').value=s;document.getElementById('f_qty').value=q;document.getElementById('f_price').value=p;document.getElementById('f_status').value=st;document.getElementById('dataModal').style.display='block';}
</script>
<?= $this->endSection() ?>
