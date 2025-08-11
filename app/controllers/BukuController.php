<?php
session_start();
require_once __DIR__ . '/../models/Buku.php';

class BukuController {
    private $model;

    public function __construct() {
        $this->model = new Buku();
    }

    public function index() {
        $keyword = $_GET['search'] ?? null;
        $data['buku'] = $this->model->getAllBuku($keyword);
        require_once __DIR__ . '/../views/buku/index.php';
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judul = trim($_POST['judul']);
            $pengarang = trim($_POST['pengarang']);
            $tahun = trim($_POST['tahun']);

            if ($judul && $pengarang && is_numeric($tahun)) {
                $this->model->tambah([
                    'judul' => $judul,
                    'pengarang' => $pengarang,
                    'tahun' => $tahun
                ]);
                $_SESSION['flash'] = ['pesan' => 'Buku berhasil ditambahkan!', 'tipe' => 'success'];
                header("Location: index.php");
                exit;
            } else {
                $_SESSION['flash'] = ['pesan' => 'Semua field wajib diisi dan tahun harus angka!', 'tipe' => 'danger'];
            }
        }
        require_once __DIR__ . '/../views/buku/tambah.php';
    }

    public function edit() {
        $id = $_GET['id'];
        $buku = $this->model->getBukuById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judul = trim($_POST['judul']);
            $pengarang = trim($_POST['pengarang']);
            $tahun = trim($_POST['tahun']);

            if ($judul && $pengarang && is_numeric($tahun)) {
                $this->model->update($id, [
                    'judul' => $judul,
                    'pengarang' => $pengarang,
                    'tahun' => $tahun
                ]);
                $_SESSION['flash'] = ['pesan' => 'Buku berhasil diupdate!', 'tipe' => 'warning'];
                header("Location: index.php");
                exit;
            } else {
                $_SESSION['flash'] = ['pesan' => 'Semua field wajib diisi dan tahun harus angka!', 'tipe' => 'danger'];
            }
        }

        require_once __DIR__ . '/../views/buku/edit.php';
    }

    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        $_SESSION['flash'] = ['pesan' => 'Buku berhasil dihapus!', 'tipe' => 'danger'];
        header("Location: index.php");
        exit;
    }
}
