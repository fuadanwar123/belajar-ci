<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="pagetitle">
    <h1>Dashboard</h1>
</div>

<section class="section dashboard">
    <div class="row">
        <?php if (!empty($products) && is_array($products)) : ?>
            <?php foreach ($products as $key => $item) : ?>         
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center pt-4">
                            <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="<?= esc($item['nama']) ?>" width="50%" class="img-fluid rounded mb-3" style="max-height: 200px; object-fit: contain;">
                            
                            <h5 class="card-title m-0 p-0"><?= esc($item['nama']) ?></h5>
                            <p class="card-text text-success fw-bold mt-2">
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                            </p>
                        </div>
                    </div>
                </div> 
            <?php endforeach ?> 
        <?php else : ?>
            <div class="col-12">
                <div class="card p-3 text-center text-muted">
                    Belum ada data produk di database atau folder img Anda kosong.
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>