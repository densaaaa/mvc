<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['tipe'] ?> alert-dismissible fade show position-fixed top-0 end-0 m-3 shadow" style="z-index:9999;">
        <?= $_SESSION['flash']['pesan'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<h1>Daftar Buku</h1>
<form method="get" class="mb-3">
    <input type="hidden" name="action" value="index">
    <input type="text" name="search" placeholder="Cari buku..." class="form-control w-25 d-inline">
    <button class="btn btn-primary">Cari</button>
</form>

<a href="index.php?action=tambah" class="btn btn-success mb-3">Tambah Buku</a>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Pengarang</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($data['buku'] as $i => $b): ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><?= $b['judul'] ?></td>
        <td><?= $b['pengarang'] ?></td>
        <td><?= $b['tahun'] ?></td>
        <td>
            <a href="index.php?action=edit&id=<?= $b['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="index.php?action=delete&id=<?= $b['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        document.querySelector('.alert')?.classList.remove('show');
    }, 3000);
</script>
</body>
</html>
