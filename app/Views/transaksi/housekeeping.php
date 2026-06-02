<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Housekeeping</h2><span class="breadcrumb">Transaksi / Housekeeping</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah Tugas</button>
            <div class="search-box"><input type="text" placeholder="Cari..."></div>
        </div>
        <table class="data-table">
            <thead><tr><th>No. Kamar</th><th>Lantai</th><th>Tugas</th><th>Petugas</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item):
                $sc = ['Menunggu'=>'#fff3e0;color:#e65100','Sedang Dikerjakan'=>'#e3f2fd;color:#1565c0','Selesai'=>'#e8f5e9;color:#2e7d32'];
                $c = $sc[$item['status']] ?? '#eee;color:#333';
            ?>
                <tr>
                    <td><strong><?= esc($item['room_number']) ?></strong></td>
                    <td>Lantai <?= esc($item['floor']) ?></td>
                    <td><?= esc($item['task']) ?></td>
                    <td><?= esc($item['assigned_to']) ?></td>
                    <td><span style="background:<?= $c ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['status']) ?></span></td>
                    <td class="actions">
                        <a href="#" onclick="editItem(<?= $item['id'] ?>,'<?= esc($item['room_number']) ?>',<?= $item['floor'] ?>,'<?= esc($item['task']) ?>','<?= esc($item['assigned_to']) ?>','<?= esc($item['status']) ?>')"><i data-lucide="edit-3"></i></a>
                        <a href="<?= base_url('transaksi/housekeeping_delete/'.$item['id']) ?>" onclick="return confirm('Hapus tugas ini?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="6" style="text-align:center;padding:20px;">Tidak ada tugas housekeeping</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<div id="dataModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;">
    <div style="background:#fff;width:450px;margin:80px auto;padding:24px;border-radius:10px;">
        <h3 id="modalTitle" style="margin-bottom:16px;color:#333;">Tambah Tugas</h3>
        <form id="dataForm" method="post" action="<?= base_url('transaksi/housekeeping_create') ?>">
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">No. Kamar</label><br><input type="text" name="room_number" id="f_room" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Lantai</label><br><input type="number" name="floor" id="f_floor" value="1" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Tugas</label><br><input type="text" name="task" id="f_task" value="Pembersihan Kamar" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Petugas</label><br><input type="text" name="assigned_to" id="f_staff" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:16px;"><label style="color:#555;font-size:13px;">Status</label><br><select name="status" id="f_status" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><option>Menunggu</option><option>Sedang Dikerjakan</option><option>Selesai</option></select></div>
            <div style="text-align:right;"><button type="button" onclick="document.getElementById('dataModal').style.display='none'" style="padding:8px 16px;background:#eee;border:none;border-radius:6px;cursor:pointer;margin-right:8px;">Batal</button><button type="submit" style="padding:8px 16px;background:#1e88e5;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan</button></div>
        </form>
    </div>
</div>
<script>
function showAddModal(){document.getElementById('modalTitle').innerText='Tambah Tugas';document.getElementById('dataForm').action='<?= base_url("transaksi/housekeeping_create") ?>';document.getElementById('f_room').value='';document.getElementById('f_floor').value='1';document.getElementById('f_task').value='Pembersihan Kamar';document.getElementById('f_staff').value='';document.getElementById('f_status').value='Menunggu';document.getElementById('dataModal').style.display='block';}
function editItem(id,r,f,t,s,st){document.getElementById('modalTitle').innerText='Edit Tugas';document.getElementById('dataForm').action='<?= base_url("transaksi/housekeeping_update/") ?>'+id;document.getElementById('f_room').value=r;document.getElementById('f_floor').value=f;document.getElementById('f_task').value=t;document.getElementById('f_staff').value=s;document.getElementById('f_status').value=st;document.getElementById('dataModal').style.display='block';}
</script>
<?= $this->endSection() ?>
