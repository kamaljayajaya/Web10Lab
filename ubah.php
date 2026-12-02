<h1>Ubah Artikel</h1>
<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$db = new Database();
$artikel = $db->getArtikel($id);
if (!$artikel) {
    echo '<div class="alert error">Artikel tidak ditemukan.</div><a class="btn" href="' . $baseUrl . '/artikel/index">Kembali</a>';
} else {
    $pesan = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'judul' => trim($_POST['judul'] ?? ''),
            'kategori' => trim($_POST['kategori'] ?? ''),
            'status' => $_POST['status'] ?? 'Draft',
            'tag' => trim($_POST['tag'] ?? ''),
            'isi' => trim($_POST['isi'] ?? ''),
        ];
        if ($data['judul'] === '' || $data['kategori'] === '' || $data['isi'] === '') {
            $pesan = '<div class="alert error">Judul, kategori, dan isi wajib diisi.</div>';
        } elseif (!in_array($data['status'], ['Draft','Publikasi'], true)) {
            $pesan = '<div class="alert error">Status tidak valid.</div>';
        } elseif ($db->updateArtikel($id, $data)) {
            header('Location: ' . $baseUrl . '/artikel/index');
            exit;
        } else {
            $pesan = '<div class="alert error">Data gagal diperbarui.</div>';
        }
        $artikel = array_merge($artikel, $data);
    }
    echo $pesan;
    $form = new Form('', 'Simpan Perubahan');
    $form->addField('judul', 'Judul Artikel', 'text', [], true, $artikel['judul']);
    $form->addField('kategori', 'Kategori', 'select', ['Pemrograman'=>'Pemrograman','Teknologi'=>'Teknologi','Pendidikan'=>'Pendidikan'], true, $artikel['kategori']);
    $form->addField('status', 'Status', 'radio', ['Draft'=>'Draft','Publikasi'=>'Publikasi'], true, $artikel['status']);
    $form->addField('tag', 'Tag (pisahkan dengan koma)', 'text', [], false, $artikel['tag']);
    $form->addField('isi', 'Isi Artikel', 'textarea', [], true, $artikel['isi']);
    $form->displayForm($_POST ?: $artikel);
}
?>
<p><a class="btn secondary" href="<?= $baseUrl ?>/artikel/index">Kembali</a></p>
