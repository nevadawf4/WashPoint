<div class="card form">
  <h2>Masuk</h2>
  <form method="post" action="<?= BASEURL ?>/auth/login">
    <?= csrf_field() ?>
    <label for="identifier">Nomor WhatsApp atau Email</label>
    <input type="text" id="identifier" name="identifier" value="<?= old('identifier') ?>" autocomplete="username" placeholder="Masukkan nomor atau email" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Password akun Anda" required>

    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat perangkat ini</label>

    <button class="btn" type="submit">Masuk</button>
  </form>
  <p class="muted">Belum punya akun? <a href="<?= BASEURL ?>/auth/register">Daftar</a></p>
</div>
