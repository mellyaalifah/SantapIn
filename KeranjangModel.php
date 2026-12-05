<?php
/**
 * KeranjangModel: isi keranjang pengguna.
 *
 * SEMENTARA disimpan di SESSION PHP: keranjang dimulai KOSONG dan terisi
 * saat pengguna menekan "Tambah" di Detail Menu. Setelah Checkout, keranjang
 * dikosongkan lagi. Pada tahap database, isi method diganti dengan tabel
 * keranjang milik mahasiswa yang login; Controller dan View tidak perlu diubah.
 *
 * Bentuk data di session: $_SESSION['keranjang'] = [menu_id (mis. 'M001') => jumlah]
 */
class KeranjangModel
{
    private const MAKS_JUMLAH = 20;

    private static function mulai(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
            $_SESSION['keranjang'] = [];
        }
    }

    /** Menambah menu ke keranjang. Jumlah digabung bila menu sudah ada. */
    public static function tambah(string $idMenu, int $jumlah): bool
    {
        self::mulai();
        $menu = MenuModel::cari($idMenu);
        if ($menu === null || !$menu['tersedia']) {
            return false;
        }
        $jumlah  = max(1, min(self::MAKS_JUMLAH, $jumlah));
        $sekarang = $_SESSION['keranjang'][$idMenu] ?? 0;
        $_SESSION['keranjang'][$idMenu] = min(self::MAKS_JUMLAH, $sekarang + $jumlah);
        return true;
    }

    /** Menghapus satu menu dari keranjang. */
    public static function hapus(string $idMenu): void
    {
        self::mulai();
        unset($_SESSION['keranjang'][$idMenu]);
    }

    /** Mengosongkan keranjang (setelah Checkout). */
    public static function kosongkan(): void
    {
        self::mulai();
        $_SESSION['keranjang'] = [];
    }

    /** Daftar id menu yang ada di keranjang. */
    public static function idMenu(): array
    {
        self::mulai();
        return array_map('strval', array_keys($_SESSION['keranjang']));
    }

    /** Daftar item: tiap item berisi 'menu' (data menu) dan 'jumlah'. */
    public static function isi(): array
    {
        self::mulai();
        $hasil = [];
        foreach ($_SESSION['keranjang'] as $id => $jumlah) {
            $menu = MenuModel::cari((string) $id);
            if ($menu !== null) {
                $hasil[] = ['menu' => $menu, 'jumlah' => (int) $jumlah];
            }
        }
        return $hasil;
    }

    /** Total jumlah item (untuk lencana pada tombol Keranjang). */
    public static function jumlahItem(): int
    {
        $total = 0;
        foreach (self::isi() as $item) {
            $total += $item['jumlah'];
        }
        return $total;
    }

    /** Total harga seluruh item. */
    public static function totalHarga(): int
    {
        $total = 0;
        foreach (self::isi() as $item) {
            $total += $item['menu']['harga'] * $item['jumlah'];
        }
        return $total;
    }
}