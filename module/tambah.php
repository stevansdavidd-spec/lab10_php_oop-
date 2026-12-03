<?php
$error = '';
$values = ['judul'=>'', 'kategori'=>'Umum', 'isi'=>'', 'status'=>'Draft'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $k => $_) $values[$k] = trim($_POST[$k] ?? '');
    if ($values['judul'] === '' || $values['kategori'] === '' || $values['isi'] === '') {
        $error = 'Judul, kategori, dan isi wajib diisi.';
    } elseif (!in_array($values['status'], ['Draft','Published'], true)) {
        $error = 'Status tidak valid.';
    } else {
        try {
            $db = new Database();
            $db->insertArticle($values['judul'], $values['kategori'], $values['isi'], $values['status']);
            header('Location: artikel/index'); exit;
        } catch (Throwable $e) { error_log($e->getMessage()); $error = 'Gagal menyimpan artikel. Periksa koneksi database.'; }
    }
}
$form = new Form('', 'Simpan Artikel');
$form->addField('judul', 'Judul Artikel', 'text', [], $values['judul'], true);
$form->addField('kategori', 'Kategori', 'select', ['Umum'=>'Umum','Teknologi'=>'Teknologi','Pendidikan'=>'Pendidikan','Bisnis'=>'Bisnis'], $values['kategori'], true);
$form->addField('status', 'Status', 'radio', ['Draft'=>'Draft','Published'=>'Published'], $values['status']);
$form->addField('isi', 'Isi Artikel', 'textarea', [], $values['isi'], true);
?>
<section class="panel"><h2>Tambah Artikel</h2>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<a class="back" href="artikel/index">← Kembali ke daftar</a></section>
