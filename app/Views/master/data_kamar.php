<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Data Kamar</h2><span class="breadcrumb">Data Master / Data Kamar</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah Kamar</button>
            <div class="search-box"><input type="text" placeholder="Cari..."></div>
        </div>
        <table class="data-table">
            <thead><tr><th>No. Kamar</th><th>Tipe Kamar</th><th>Lantai</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item):
                $type_name = '-';
                foreach($room_types as $rt) { if($rt['id'] == $item['room_type_id']) { $type_name = $rt['name']; break; } }
                $colors = ['Tersedia'=>'#e8f5e9;color:#2e7d32','Terisi'=>'#e3f2fd;color:#1565c0','Kotor'=>'#fff3e0;color:#e65100','Maintenance'=>'#fce4ec;color:#c62828'];
                $c = $colors[$item['status']] ?? '#eee;color:#333';
            ?>
                <tr>
                    <td><strong><?= esc($item['room_number']) ?></strong></td>
                    <td><?= esc($type_name) ?></td>
                    <td>Lantai <?= esc($item['floor']) ?></td>
                    <td><span style="background:<?= $c ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['status']) ?></span></td>
                    <td class="actions">
                        <a href="#" onclick="editItem(<?= $item['id'] ?>,'<?= esc($item['room_number']) ?>',<?= $item['room_type_id'] ?>,<?= $item['floor'] ?>,'<?= esc($item['status']) ?>')"><i data-lucide="edit-3"></i></a>
                        <a href="<?= base_url('master/data_kamar_delete/'.$item['id']) ?>" onclick="return confirm('Hapus kamar ini?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" style="text-align:center;padding:20px;">Belum ada data</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<div id="dataModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;">
    <div style="background:#fff;width:450px;margin:80px auto;padding:24px;border-radius:10px;">
        <h3 id="modalTitle" style="margin-bottom:16px;color:#333;">Tambah Kamar</h3>
        <form id="dataForm" method="post" action="<?= base_url('master/data_kamar_create') ?>">
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">No. Kamar</label><br><input type="text" name="room_number" id="f_room" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Tipe Kamar</label><br><select name="room_type_id" id="f_type" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><?php foreach($room_types as $rt): ?><option value="<?= $rt['id'] ?>"><?= esc($rt['name']) ?></option><?php endforeach; ?></select></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Lantai</label><br><input type="number" name="floor" id="f_floor" value="1" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:16px;"><label style="color:#555;font-size:13px;">Status</label><br><select name="status" id="f_status" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><option>Tersedia</option><option>Terisi</option><option>Kotor</option><option>Maintenance</option></select></div>
            <div style="text-align:right;"><button type="button" onclick="document.getElementById('dataModal').style.display='none'" style="padding:8px 16px;background:#eee;border:none;border-radius:6px;cursor:pointer;margin-right:8px;">Batal</button><button type="submit" style="padding:8px 16px;background:#1e88e5;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan</button></div>
        </form>
    </div>
</div>
<script>
function showAddModal(){document.getElementById('modalTitle').innerText='Tambah Kamar';document.getElementById('dataForm').action='<?= base_url("master/data_kamar_create") ?>';document.getElementById('f_room').value='';document.getElementById('f_type').value='1';document.getElementById('f_floor').value='1';document.getElementById('f_status').value='Tersedia';document.getElementById('dataModal').style.display='block';}
function editItem(id,r,t,f,s){document.getElementById('modalTitle').innerText='Edit Kamar';document.getElementById('dataForm').action='<?= base_url("master/data_kamar_update/") ?>'+id;document.getElementById('f_room').value=r;document.getElementById('f_type').value=t;document.getElementById('f_floor').value=f;document.getElementById('f_status').value=s;document.getElementById('dataModal').style.display='block';}
</script>
<?= $this->endSection() ?>
