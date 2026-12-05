<?php
/**
 * MenuController: Detail Menu.
 * Mengambil satu menu dari Model lalu menampilkannya di View.
 */
class MenuController extends Controller
{
    /** Halaman Detail Menu, mis. /menu/detail?id=M001 */
    public function detail(): void
    {
        wajibLogin();
        $id   = (string) ($_GET['id'] ?? '');
        $menu = MenuModel::cari($id);

        if ($menu === null) {
            http_response_code(404);
            echo '404 - Menu tidak ditemukan';
            return;
        }

        $this->render('menu/detail', [
            'title'        => $menu['nama'] . ' - SantapIn',
            'menu'         => $menu,
            'jmlKeranjang' => KeranjangModel::jumlahItem(),
        ]);
    }

    /**
     * Tombol "Tambah" di Detail Menu: menyimpan menu dan jumlahnya ke keranjang
     * (session), lalu mengarahkan ke halaman Keranjang.
     */
    public function tambahKeKeranjang(): void
    {
        wajibLogin();
        $id     = (string) ($_POST['menu_id'] ?? '');
        $jumlah = (int) ($_POST['jumlah'] ?? 1);

        KeranjangModel::tambah($id, $jumlah);

        header('Location: ' . url('/keranjang'));
        exit;
    }
}