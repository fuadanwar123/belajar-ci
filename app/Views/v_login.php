<?php
$username = [
    'name'        => 'username',
    'id'          => 'username',
    'class'       => 'form-control',
    'value'       => old('username'), // 🔥 Menjaga teks username tidak hilang saat halaman reload
    'required'    => true,            // Wajib diisi sebelum submit
    'minlength'   => 6                // Minimal input 6 karakter
];

$password = [
    'name'        => 'password',
    'id'          => 'password',
    'class'       => 'form-control',
    'required'    => true,            // Wajib diisi sebelum submit
    'minlength'   => 7,               // Minimal input 7 karakter
    'pattern'     => '[0-9]*',        // Mengunci agar input HANYA berupa angka (0-9)
    'title'       => 'Password harus berupa angka saja.' // Pesan info popup browser
];
?>

<?= $this->extend('layout_clear') ?>
<?= $this->section('content') ?>

<div class="container">
  <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

          <div class="d-flex justify-content-center py-4">
            <a href="<?= base_url() ?>" class="logo d-flex align-items-center w-auto">
              <img src="<?= base_url('NiceAdmin/assets/img/logo.png') ?>" alt="">
              <span class="d-none d-lg-block">Toko</span>
            </a>
          </div>

          <div class="card mb-3">
            <div class="card-body">

              <div class="pt-4 pb-2">
                <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                <p class="text-center small">Enter your username & password to login</p>
              </div>

              <?php if (session()->getFlashData('failed')) : ?>
                <div class="col-12 alert alert-danger" role="alert">
                  <hr>
                  <p class="mb-0">
                    <?= session()->getFlashData('failed') ?>
                  </p>
                </div>
              <?php endif; ?>

              <?= form_open('login', [
                  'class'      => 'row g-3 needs-validation', 
                  'novalidate' => 'novalidate'
              ]) ?>

                <div class="col-12">
                  <label for="username" class="form-label">Username</label>
                  <div class="input-group has-validation">
                    <span class="input-group-text" id="inputGroupPrepend">@</span>
                    <?= form_input($username) ?>
                    <div class="invalid-feedback">Please enter your username.</div>
                  </div>
                </div>

                <div class="col-12">
                  <label for="password" class="form-label">Password</label>
                  <?= form_password($password) ?>
                  <div class="invalid-feedback">Please enter your password!</div>
                </div>

                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
                    <label class="form-check-label" id="rememberMeLabel" for="rememberMe">Remember me</label>
                  </div>
                </div>
                
                <div class="col-12">
                  <?= form_submit('submit', 'Login', ['class' => 'btn btn-primary w-100']) ?>
                </div>
              <?= form_close() ?>

            </div>
          </div>

          <div class="credits">
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<?= $this->endSection() ?>