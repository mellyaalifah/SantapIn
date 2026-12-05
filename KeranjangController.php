<?php
/**
 * KeranjangController: halaman Keranjang dan proses Checkout.
 */
class KeranjangController extends Controller
{
    /** Halaman Keranjang */
    public function index(): void
    {
        wajibLogin();
        $this->render('keranjang/index', [
            'title'        => 'Keranjang - SantapIn',
            'items'        => KeranjangModel::isi(),
            'jmlKeranjang' => KeranjangModel::jumlahItem(),
        ]);
    }

    /**
     * Checkout: membuat pesanan baru (status "Dipesan") dari isi keranjang,
     * mengosongkan keranjang, lalu mengarahkan ke halaman Status Pesanan.
     * Hanya menu yang memang ada di keranjang yang dihitung.
     */
    public function checkout(): void
    {
        wajibLogin();
        $kiriman = (isset($_POST['jumlah']) && is_array($_POST['jumlah'])) ? $_POST['jumlah'] : [];
        $jumlah  = [];
        foreach (KeranjangModel::idMenu() as $id) {
            if (isset($kiriman[$id])) {
                $jumlah[$id] = $kiriman[$id];
            }
        }

        $kode = PesananModel::buat($jumlah);
        if ($kode !== null) {
            KeranjangModel::kosongkan();
        }

        header('Location: ' . url($kode === null ? '/keranjang' : '/pesanan'));
        exit;
    }

    /** Menghapus satu menu dari keranjang. */
    public function hapus(): void
    {
        wajibLogin();
        KeranjangModel::hapus((string) ($_POST['menu_id'] ?? ''));
        header('Location: ' . url('/keranjang'));
        exit;
    }
}