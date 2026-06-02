<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Karyawan</h2><span class="breadcrumb">Data Master / Karyawan</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah Karyawan</button>
            <div class="search-box"><input type="text" placeholder="Cari..."></div>
        </div>
        <table class="data-table">
            <thead><tr><th>Nama</th><th>Jabatan</th><th>Telepon</th><th>Email</th><th>Shift</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item):
                $shift_c = ['Pagi'=>'#fff8e1;color:#f57f17','Siang'=>'#e0f7fa;color:#00838f','Malam'=>'#ede7f6;color:#4527a0'];
                $sc = $shift_c[$item['shift']] ?? '#eee;color:#333';
                $status_c = $item['status']=='Aktif' ? '#e8f5e9;color:#2e7d32' : '#fce4ec;color:#c62828';
            ?>
                <tr>
                    <td><strong><?= esc($item['name']) ?></strong></td>
                    <td><?= esc($item['position']) ?></td>
                    <td><?= esc($item['phone']) ?></td>
                    <td><?= esc($item['email']) ?></td>
                    <td><span style="background:<?= $sc ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['shift']) ?></span></td>
                    <td><span style="background:<?= $status_c ?>;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;"><?= esc($item['status']) ?></span></td>
                    <td class="actions">
                        <a href="#" onclick="editItem(<?= $item['id'] ?>,'<?= esc($item['name']) ?>','<?= esc($item['position']) ?>','<?= esc($item['phone']) ?>','<?= esc($item['email']) ?>','<?= esc($item['shift']) ?>','<?= esc($item['status']) ?>')"><i data-lucide="edit-3"></i></a>
                        <a href="<?= base_url('master/karyawan_delete/'.$item['id']) ?>" onclick="return confirm('Hapus karyawan ini?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7" style="text-align:center;padding:20px;">Belum ada data</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<div id="dataModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;">
    <div style="background:#fff;width:450px;margin:80px auto;padding:24px;border-radius:10px;">
        <h3 id="modalTitle" style="margin-bottom:16px;color:#333;">Tambah Karyawan</h3>
        <form id="dataForm" method="post" action="<?= base_url('master/karyawan_create') ?>">
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Nama</label><br><input type="text" name="name" id="f_name" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Jabatan</label><br><input type="text" name="position" id="f_pos" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Telepon</label><br><input type="text" name="phone" id="f_phone" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Email</label><br><input type="email" name="email" id="f_email" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Shift</label><br><select name="shift" id="f_shift" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><option>Pagi</option><option>Siang</option><option>Malam</option></select></div>
            <div style="margin-bottom:16px;"><label style="color:#555;font-size:13px;">Status</label><br><select name="status" id="f_status" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"><option>Aktif</option><option>Nonaktif</option></select></div>
            <div style="text-align:right;"><button type="button" onclick="document.getElementById('dataModal').style.display='none'" style="padding:8px 16px;background:#eee;border:none;border-radius:6px;cursor:pointer;margin-right:8px;">Batal</button><button type="submit" style="padding:8px 16px;background:#1e88e5;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan</button></div>
        </form>
    </div>
</div>
<script>
function showAddModal(){document.getElementById('modalTitle').innerText='Tambah Karyawan';document.getElementById('dataForm').action='<?= base_url("master/karyawan_create") ?>';document.getElementById('f_name').value='';document.getElementById('f_pos').value='';document.getElementById('f_phone').value='';document.getElementById('f_email').value='';document.getElementById('f_shift').value='Pagi';document.getElementById('f_status').value='Aktif';document.getElementById('dataModal').style.display='block';}
function editItem(id,n,p,ph,e,sh,st){document.getElementById('modalTitle').innerText='Edit Karyawan';document.getElementById('dataForm').action='<?= base_url("master/karyawan_update/") ?>'+id;document.getElementById('f_name').value=n;document.getElementById('f_pos').value=p;document.getElementById('f_phone').value=ph;document.getElementById('f_email').value=e;document.getElementById('f_shift').value=sh;document.getElementById('f_status').value=st;document.getElementById('dataModal').style.display='block';}
</script>
<?= $this->endSection() ?>
