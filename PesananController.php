<?php
/**
 * PesananController: Status dan Riwayat Pesanan.
 */
class PesananController extends Controller
{
    /** Halaman Pesanan. /pesanan (tab Aktif) atau /pesanan?tab=riwayat */
    public function index(): void
    {
        wajibLogin();
        $tab = (($_GET['tab'] ?? '') === 'riwayat') ? 'riwayat' : 'aktif';

        $this->render('pesanan/index', [
            'title'        => 'Pesanan Saya - SantapIn',
            'tab'          => $tab,
            'aktif'        => PesananModel::aktif(),
            'riwayat'      => PesananModel::riwayat(),
            'jmlKeranjang' => KeranjangModel::jumlahItem(),
        ]);
    }

    /** Tombol Batalkan: status Dipesan -> Dibatalkan, pesanan pindah ke Riwayat. */
    public function batal(): void
    {
        wajibLogin();
        PesananModel::ubahStatus((string) ($_POST['kode'] ?? ''), PesananModel::DIBATALKAN);
        header('Location: ' . url('/pesanan'));
        exit;
    }

    /** Tombol Tandai Selesai: status Dipesan -> Selesai, lalu ke halaman "Pesanan Selesai!". */
    public function selesai(): void
    {
        wajibLogin();
        $kode = (string) ($_POST['kode'] ?? '');
        $ok   = PesananModel::ubahStatus($kode, PesananModel::SELESAI);

        header('Location: ' . url($ok ? '/pesanan/sukses?kode=' . urlencode($kode) : '/pesanan'));
        exit;
    }

    /** Halaman konfirmasi "Pesanan Selesai!" (/pesanan/sukses?kode=SP-0120). */
    public function sukses(): void
    {
        wajibLogin();
        $pesanan = PesananModel::cari((string) ($_GET['kode'] ?? ''));

        // Hanya pesanan yang benar-benar berstatus Selesai yang boleh ditampilkan.
        if ($pesanan === null || $pesanan['status'] !== PesananModel::SELESAI) {
            header('Location: ' . url('/pesanan'));
            exit;
        }

        $this->render('pesanan/sukses', [
            'title'        => 'Pesanan Selesai - SantapIn',
            'pesanan'      => $pesanan,
            'jmlKeranjang' => KeranjangModel::jumlahItem(),
        ]);
    }
}