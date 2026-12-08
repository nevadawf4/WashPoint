<h2>Kelola Pesanan</h2>
<table>
  <tr><th>#</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Alamat</th><th>Status</th></tr>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><?= $o['id'] ?></td><td><?= e($o['pelanggan']) ?></td><td><?= e($o['layanan']) ?></td>
      <td><?= e($o['berat']) ?> kg</td><td><?= rupiah($o['total']) ?></td><td><?= e($o['alamat']) ?></td>
      <td>
        <form method="post" action="<?= BASEURL ?>/admin/status" class="inline">
          <input type="hidden" name="id" value="<?= $o['id'] ?>">
          <select name="status">
            <?php foreach ($statuses as $st): ?>
              <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn small" type="submit">Simpan</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$orders): ?><tr><td colspan="7" class="muted">Belum ada pesanan.</td></tr><?php endif; ?>
</table>
