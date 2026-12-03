<?php
try {
    $db = new Database();
    $articles = $db->getAllArticles();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $articles = [];
    echo '<div class="alert">Database belum siap. Impor database.sql dan periksa config.php.</div>';
}
?>
<section class="panel">
<div class="heading"><div><h2>Daftar Artikel</h2><p>Kelola data artikel melalui operasi CRUD.</p></div><a class="btn" href="artikel/tambah">+ Tambah Artikel</a></div>
<?php if (!$articles): ?>
<p>Belum ada artikel. Silakan tambahkan data baru.</p>
<?php else: ?>
<div class="table-wrap"><table><thead><tr><th>No.</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($articles as $i => $a): ?>
<tr>
<td><?= $i + 1 ?></td>
<td><?= htmlspecialchars($a['judul'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($a['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($a['status'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($a['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
<td class="actions"><a href="artikel/ubah?id=<?= (int)$a['id'] ?>">Ubah</a>
<form method="post" action="artikel/hapus" onsubmit="return confirm('Hapus artikel ini?')">
<input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="link-danger">Hapus</button></form></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</section>
