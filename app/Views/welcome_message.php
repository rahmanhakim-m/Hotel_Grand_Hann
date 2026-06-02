<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<!-- Statistik Operasional -->
<div class="quick-actions">
    <div class="action-card">
        <div class="action-icon blue">
            <i data-lucide="bed-double"></i>
        </div>
        <span>Kamar Tersedia</span>
        <strong style="font-size:20px; color:#1e88e5; margin-top:4px;">
            <?= isset($bookings) ? max(0, 20 - count(array_filter($bookings, fn($b) => $b['status'] == 'Check-in'))) : 20 ?>
        </strong>
    </div>
    <div class="action-card">
        <div class="action-icon cyan">
            <i data-lucide="log-in"></i>
        </div>
        <span>Check-In Hari Ini</span>
        <strong style="font-size:20px; color:#00acc1; margin-top:4px;">
            <?= isset($bookings) ? count(array_filter($bookings, fn($b) => $b['status'] == 'Booking')) : 0 ?>
        </strong>
    </div>
    <div class="action-card">
        <div class="action-icon grey">
            <i data-lucide="users"></i>
        </div>
        <span>Tamu Menginap</span>
        <strong style="font-size:20px; color:#546e7a; margin-top:4px;">
            <?= isset($bookings) ? count(array_filter($bookings, fn($b) => $b['status'] == 'Check-in')) : 0 ?>
        </strong>
    </div>
    <div class="action-card">
        <div class="action-icon red">
            <i data-lucide="log-out"></i>
        </div>
        <span>Check-Out Hari Ini</span>
        <strong style="font-size:20px; color:#e53935; margin-top:4px;">
            <?= isset($bookings) ? count(array_filter($bookings, fn($b) => $b['status'] == 'Check-out')) : 0 ?>
        </strong>
    </div>
</div>

<!-- Main Data Section -->
<div class="main-grid">
    <div class="table-section card">
        <div class="table-header">
            <h2>Reservasi/Booking</h2>
            <span class="breadcrumb">ReservasiBooking</span>
        </div>

        <div class="table-controls">
            <button class="btn btn-primary" onclick="showAddModal()"><i data-lucide="plus"></i> Add Booking</button>
            <div class="search-box">
                <input type="text" placeholder="Search">
            </div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th><input type="checkbox"></th>
                    <th>Root name</th>
                    <th>Type</th>
                    <th>Booking</th>
                    <th>Report date <i data-lucide="arrow-down" class="small-icon"></i></th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($bookings) && is_array($bookings)): ?>
                    <?php foreach($bookings as $row): ?>
                    <tr>
                        <td><input type="checkbox"></td>
                        <td><?= esc($row['room_name']) ?></td>
                        <td><?= esc($row['type']) ?></td>
                        <td><?= esc($row['status']) ?></td>
                        <td><?= date('d M, Y', strtotime($row['report_date'])) ?></td>
                        <td><?= number_format($row['price'], 0, ',', '.') ?></td>
                        <td class="actions">
                            <a href="#" onclick="editBooking(<?= $row['id'] ?>, '<?= esc($row['room_name']) ?>', '<?= esc($row['type']) ?>', '<?= esc($row['status']) ?>', '<?= esc($row['report_date']) ?>', <?= esc($row['price']) ?>)"><i data-lucide="edit-3"></i></a>
                            <a href="<?= base_url('home/delete/'.$row['id']) ?>" onclick="return confirm('Hapus data ini?');"><i data-lucide="trash-2"></i></a>
                            <i data-lucide="more-horizontal"></i>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align: center;">Belum ada data reservasi</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination">
            <button class="page-btn"><i data-lucide="chevrons-left"></i></button>
            <button class="page-btn"><i data-lucide="chevron-left"></i></button>
            <button class="page-btn active">1</button>
            <button class="page-btn"><i data-lucide="chevron-right"></i></button>
            <button class="page-btn"><i data-lucide="chevrons-right"></i></button>
        </div>
    </div>

    <div class="stats-section">
        <div class="stat-card">
            <span class="stat-label">Occupancy Rate</span>
            <span class="stat-value">80%</span>
            <div class="progress-bar"><div class="progress" style="width: 80%;"></div></div>
        </div>
        <div class="stat-card">
            <span class="stat-label">Total Today's Check-ins</span>
            <span class="stat-value">3</span>
        </div>
        <div class="stat-card orange">
            <span class="stat-label">Pending Cleanings</span>
            <span class="stat-value">0</span>
        </div>


    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Modal for CRUD -->
<div id="bookingModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999;">
    <div style="background:#fff; width:400px; margin:100px auto; padding:20px; border-radius:10px;">
        <h3 id="modalTitle" style="margin-bottom:15px; color:#333;">Add Booking</h3>
        <form id="bookingForm" method="post" action="<?= base_url('home/create') ?>">
            <input type="hidden" name="id" id="bookingId">
            <div style="margin-bottom:10px;">
                <label style="color:#555; font-size:14px;">Room Name</label><br>
                <input type="text" name="room_name" id="room_name" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; margin-top:5px;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="color:#555; font-size:14px;">Type</label><br>
                <input type="text" name="type" id="type" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; margin-top:5px;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="color:#555; font-size:14px;">Status</label><br>
                <input type="text" name="status" id="status" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; margin-top:5px;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="color:#555; font-size:14px;">Report Date</label><br>
                <input type="date" name="report_date" id="report_date" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; margin-top:5px;">
            </div>
            <div style="margin-bottom:15px;">
                <label style="color:#555; font-size:14px;">Price</label><br>
                <input type="number" name="price" id="price" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; margin-top:5px;">
            </div>
            <div style="text-align:right;">
                <button type="button" onclick="document.getElementById('bookingModal').style.display='none'" style="padding:8px 15px; margin-right:10px; background:#ddd; border:none; border-radius:4px; cursor:pointer;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="padding:8px 15px; border:none; border-radius:4px; cursor:pointer;">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddModal() {
    document.getElementById('modalTitle').innerText = 'Add Booking';
    document.getElementById('bookingForm').action = '<?= base_url('home/create') ?>';
    document.getElementById('bookingId').value = '';
    document.getElementById('room_name').value = '';
    document.getElementById('type').value = 'Kamar';
    document.getElementById('status').value = 'Booking';
    document.getElementById('report_date').value = '';
    document.getElementById('price').value = '';
    document.getElementById('bookingModal').style.display = 'block';
}

function editBooking(id, room, type, status, date, price) {
    document.getElementById('modalTitle').innerText = 'Edit Booking';
    document.getElementById('bookingForm').action = '<?= base_url('home/update/') ?>' + id;
    document.getElementById('bookingId').value = id;
    document.getElementById('room_name').value = room;
    document.getElementById('type').value = type;
    document.getElementById('status').value = status;
    document.getElementById('report_date').value = date;
    document.getElementById('price').value = price;
    document.getElementById('bookingModal').style.display = 'block';
}
</script>
<?= $this->endSection() ?>