<?php
/**
 * MenuModel: data menu dari tabel menus (database santapin).
 *
 * Bentuk satu menu yang dikirim ke View (sama seperti sebelumnya):
 *   id (menu_id, mis. 'M001'), nama, kategori, harga, tersedia (true/false),
 *   foto (nama berkas dari kolom image_path), warna (warna petak cadangan),
 *   deskripsi.
 *
 * Foto dicari di folder public/images/menu/.
 */
class MenuModel
{
    private const WARNA = ['red', 'green', 'orange', 'purple', 'blue', 'mauve'];

    /** Mengubah satu baris tabel menus menjadi bentuk yang dipakai View. */
    private static function ubah(array $r, int $urutan): array
    {
        return [
            'id'        => (string) $r['menu_id'],
            'nama'      => (string) $r['menu_name'],
            'kategori'  => (string) $r['category'],
            'harga'     => (int) $r['price'],
            'tersedia'  => (int) $r['status_menu'] === 1,
            'foto'      => (string) ($r['image_path'] ?? ''),
            'warna'     => self::WARNA[$urutan % count(self::WARNA)],
            'deskripsi' => (string) ($r['description'] ?? ''),
        ];
    }

    /** Semua menu (untuk Beranda). */
    public static function semua(): array
    {
        $baris = Database::connect()
            ->query('SELECT * FROM menus ORDER BY menu_id')
            ->fetchAll();
        $hasil = [];
        foreach ($baris as $i => $r) {
            $hasil[] = self::ubah($r, $i);
        }
        return $hasil;
    }

    /** Menu per kategori: ['Makanan' => [...], 'Minuman' => [...], ...]. */
    public static function perKategori(): array
    {
        $hasil = ['Makanan' => [], 'Minuman' => []];
        foreach (self::semua() as $m) {
            $hasil[$m['kategori']][] = $m;
        }
        return array_filter($hasil, fn($daftar) => !empty($daftar));
    }

    /** Satu menu berdasarkan menu_id (mis. 'M001'), atau null jika tidak ada. */
    public static function cari(string $id): ?array
    {
        $st = Database::connect()->prepare('SELECT * FROM menus WHERE menu_id = :id LIMIT 1');
        $st->execute([':id' => $id]);
        $r = $st->fetch();
        return $r ? self::ubah($r, 0) : null;
    }

    /**
     * Path foto menu (relatif terhadap folder public) jika berkasnya ada,
     * atau null jika belum ada sehingga View memakai petak warna cadangan.
     * Urutan pencarian: nama berkas persis seperti di image_path, lalu
     * image_path tanpa ekstensi dengan ekstensi lain, lalu nama menu.
     */
    public static function foto(array $menu): ?string
    {
        $exts   = ['jpg', 'jpeg', 'png', 'webp'];
        $folder = 'images/menu/';
        $kandidat = [];

        if ($menu['foto'] !== '') {
            $kandidat[] = $menu['foto'];
            $tanpaExt = pathinfo($menu['foto'], PATHINFO_FILENAME);
            foreach ($exts as $e) {
                $kandidat[] = $tanpaExt . '.' . $e;
            }
        }
        foreach ($exts as $e) {
            $kandidat[] = $menu['nama'] . '.' . $e;
        }

        foreach ($kandidat as $nama) {
            if (is_file(BASE_PATH . '/public/' . $folder . $nama)) {
                return $folder . $nama;
            }
        }
        return null;
    }
}