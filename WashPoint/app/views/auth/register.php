<div class="card form">
  <h2>Daftar Pelanggan</h2>
  <form method="post" action="<?= BASEURL ?>/auth/register" novalidate>
    <?= csrf_field() ?>
    <label for="nama">Nama Lengkap</label>
    <input type="text" id="nama" name="nama" value="<?= old('nama') ?>" autocomplete="name" placeholder="Masukkan nama Anda" required>
    <?= field_error('nama') ?>

    <label for="phone">Nomor WhatsApp</label>
    <input type="tel" id="phone" name="phone" value="<?= old('phone') ?>" autocomplete="tel" placeholder="+62 812 3456 7890" required>
    <small class="muted">Kurir akan menghubungi nomor ini saat penjemputan dan pengantaran.</small>
    <?= field_error('phone') ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= old('email') ?>" autocomplete="email" placeholder="nama@contoh.com" required>
    <?= field_error('email') ?>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal <?= PASSWORD_MIN ?> karakter" required>
    <?= field_error('password') ?>

    <label for="password_confirm">Konfirmasi Password</label>
    <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" placeholder="Ulangi password" required>
    <?= field_error('password_confirm') ?>

    <label class="check">
      <input type="checkbox" name="terms" value="1">
      Saya menyetujui Terms of Service dan memahami bahwa WashPoint hanya melayani <b>Cash on Delivery (COD)</b> setelah laundry selesai.
    </label>
    <?= field_error('terms') ?>

    <button class="btn" type="submit">Daftar</button>
  </form>
  <p class="muted">Sudah punya akun? <a href="<?= BASEURL ?>/auth/login">Masuk</a></p>
</div>
