<div class="card form">
  <h2>Buat Pesanan</h2>
  <form method="post">
    <label>Layanan</label>
    <select name="service_id" required>
      <?php foreach ($services as $s): ?>
        <option value="<?= $s['id'] ?>"><?= e($s['nama']) ?> - <?= rupiah($s['harga_per_kg']) ?>/kg</option>
      <?php endforeach; ?>
    </select>
    <label>Estimasi Berat (kg)</label><input type="number" step="0.1" min="0.1" name="berat" required>
    <label>Alamat Jemput/Antar</label><textarea name="alamat" required></textarea>
    <label>Catatan (opsional)</label><textarea name="catatan"></textarea>
    <button class="btn" type="submit">Kirim Pesanan</button>
  </form>
</div>
