<div class="row"><h2>Pesanan Saya</h2><a class="btn" href="<?= BASEURL ?>/customer/order">+ Pesan Laundry</a></div>
<table>
  <tr><th>#</th><th>Layanan</th><th>Est. Berat</th><th>Total</th><th>Status</th><th>Tanggal</th></tr>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><?= $o['id'] ?></td><td><?= e($o['layanan']) ?></td><td><?= e($o['berat']) ?> kg</td>
      <td><?= rupiah($o['total']) ?></td><td><span class="badge <?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
      <td><?= e($o['created_at']) ?></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$orders): ?><tr><td colspan="6" class="muted">Belum ada pesanan.</td></tr><?php endif; ?>
</table>
