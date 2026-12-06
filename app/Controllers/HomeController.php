<?php
/**
 * HomeController: Halaman Awal (Cover) dan Beranda.
 *
 * Cover hanya berisi pengenalan.
 * Beranda mengambil data menu dari MenuModel (dari tabel menus).
 */
class HomeController extends Controller
{
    private const LANGKAH = [
        1 => 'Pilih',
        2 => 'Checkout',
        3 => 'Ambil',
    ];

    /** Halaman Awal (Cover) */
    public function index(): void
    {
        $this->render('home/cover', [
            'title'   => 'SantapIn - Pesan Makanan Kantin Kampus',
            'langkah' => self::LANGKAH,
        ]);
    }

    /** Beranda dan Daftar Menu */
    public function beranda(): void
    {
        wajibLogin();
        $this->render('home/beranda', [
            'title'    => 'Beranda - SantapIn',
            'langkah'  => self::LANGKAH,
            'kelompok' => MenuModel::perKategori(),
            'jmlKeranjang' => KeranjangModel::jumlahItem(),
        ]);
    }
}