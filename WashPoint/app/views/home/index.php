<section class="hero">
  <h1>Laundry bersih, wangi, tanpa ribet</h1>
  <p>Pesan online, kami jemput dan antar. Pantau status cucian Anda kapan saja.</p>
  <a class="btn" href="<?= BASEURL ?>/auth/register">Mulai Pesan</a>
  <a class="btn outline" href="<?= BASEURL ?>/auth/login">Saya sudah punya akun</a>
</section>
<h2>Layanan Kami</h2>
<div class="grid">
  <?php foreach ($services as $s): ?>
    <div class="card">
      <h3><?= e($s['nama']) ?></h3>
      <p class="price"><?= rupiah($s['harga_per_kg']) ?> / kg</p>
    </div>
  <?php endforeach; ?>
</div>
