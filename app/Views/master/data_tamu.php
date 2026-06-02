<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="main-grid">
    <div class="table-section card" style="width:100%;grid-column:1/-1;">
        <div class="table-header"><h2>Data Tamu</h2><span class="breadcrumb">Data Master / Data Tamu</span></div>
        <div class="table-controls">
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Tambah Tamu</button>
            <div class="search-box"><input type="text" placeholder="Cari..."></div>
        </div>
        <table class="data-table">
            <thead><tr><th>Nama</th><th>NIK</th><th>Telepon</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(!empty($items)): foreach($items as $item): ?>
                <tr>
                    <td><strong><?= esc($item['name']) ?></strong></td>
                    <td><?= esc($item['identity_number']) ?></td>
                    <td><?= esc($item['phone']) ?></td>
                    <td><?= esc($item['email']) ?></td>
                    <td><?= esc($item['address']) ?></td>
                    <td class="actions">
                        <a href="#" onclick="editItem(<?= $item['id'] ?>,'<?= esc($item['name']) ?>','<?= esc($item['identity_number']) ?>','<?= esc($item['phone']) ?>','<?= esc($item['email']) ?>','<?= esc($item['address']) ?>')"><i data-lucide="edit-3"></i></a>
                        <a href="<?= base_url('master/data_tamu_delete/'.$item['id']) ?>" onclick="return confirm('Hapus data tamu ini?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="6" style="text-align:center;padding:20px;">Belum ada data</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<div id="dataModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;">
    <div style="background:#fff;width:450px;margin:80px auto;padding:24px;border-radius:10px;">
        <h3 id="modalTitle" style="margin-bottom:16px;color:#333;">Tambah Tamu</h3>
        <form id="dataForm" method="post" action="<?= base_url('master/data_tamu_create') ?>">
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Nama Lengkap</label><br><input type="text" name="name" id="f_name" required style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">NIK</label><br><input type="text" name="identity_number" id="f_nik" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Telepon</label><br><input type="text" name="phone" id="f_phone" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:12px;"><label style="color:#555;font-size:13px;">Email</label><br><input type="email" name="email" id="f_email" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;"></div>
            <div style="margin-bottom:16px;"><label style="color:#555;font-size:13px;">Alamat</label><br><textarea name="address" id="f_address" style="width:100%;padding:10px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:14px;margin-top:4px;height:60px;"></textarea></div>
            <div style="text-align:right;"><button type="button" onclick="document.getElementById('dataModal').style.display='none'" style="padding:8px 16px;background:#eee;border:none;border-radius:6px;cursor:pointer;margin-right:8px;">Batal</button><button type="submit" style="padding:8px 16px;background:#1e88e5;color:#fff;border:none;border-radius:6px;cursor:pointer;">Simpan</button></div>
        </form>
    </div>
</div>
<script>
function showAddModal(){document.getElementById('modalTitle').innerText='Tambah Tamu';document.getElementById('dataForm').action='<?= base_url("master/data_tamu_create") ?>';document.getElementById('f_name').value='';document.getElementById('f_nik').value='';document.getElementById('f_phone').value='';document.getElementById('f_email').value='';document.getElementById('f_address').value='';document.getElementById('dataModal').style.display='block';}
function editItem(id,n,nik,p,e,a){document.getElementById('modalTitle').innerText='Edit Tamu';document.getElementById('dataForm').action='<?= base_url("master/data_tamu_update/") ?>'+id;document.getElementById('f_name').value=n;document.getElementById('f_nik').value=nik;document.getElementById('f_phone').value=p;document.getElementById('f_email').value=e;document.getElementById('f_address').value=a;document.getElementById('dataModal').style.display='block';}
</script>
<?= $this->endSection() ?>
