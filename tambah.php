<h1>Tambah Artikel</h1>
<?php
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
        $pesan = '<div class="alert error">Judul, kategori, dan isi artikel wajib diisi.</div>';
    } elseif (!in_array($data['status'], ['Draft','Publikasi'], true)) {
        $pesan = '<div class="alert error">Status tidak valid.</div>';
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($data)) {
                header('Location: ' . $baseUrl . '/artikel/index');
                exit;
            }
            $pesan = '<div class="alert error">Data gagal disimpan.</div>';
        } catch (Throwable $e) {
            $pesan = '<div class="alert error">Gagal menyimpan data. Periksa database.</div>';
            error_log($e->getMessage());
        }
    }
}
echo $pesan;
$form = new Form('', 'Simpan Artikel');
$form->addField('judul', 'Judul Artikel', 'text', [], true, $_POST['judul'] ?? '');
$form->addField('kategori', 'Kategori', 'select', ['Pemrograman'=>'Pemrograman','Teknologi'=>'Teknologi','Pendidikan'=>'Pendidikan'], true, $_POST['kategori'] ?? 'Pemrograman');
$form->addField('status', 'Status', 'radio', ['Draft'=>'Draft','Publikasi'=>'Publikasi'], true, $_POST['status'] ?? 'Draft');
$form->addField('tag', 'Tag (pisahkan dengan koma)', 'text', [], false, $_POST['tag'] ?? '');
$form->addField('isi', 'Isi Artikel', 'textarea', [], true, $_POST['isi'] ?? '');
$form->displayForm($_POST);
?>
<p><a class="btn secondary" href="<?= $baseUrl ?>/artikel/index">Kembali</a></p>
