<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card" style="padding: 40px; text-align: center; margin-top: 20px;">
    <h2><?= esc($page_title) ?></h2>
    <p style="color: #666; margin-top: 10px;">Halaman ini sedang dalam tahap pengembangan (Under Construction).</p>
    
    <div style="margin-top: 30px;">
        <i data-lucide="settings" style="width: 64px; height: 64px; color: #ccc;"></i>
    </div>
</div>
<?= $this->endSection() ?>
