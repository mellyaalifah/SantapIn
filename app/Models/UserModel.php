<?php
/**
 * UserModel: akses tabel users (skema dari santapin.sql).
 * Kolom: user_id (VARCHAR 10, diisi manual), nim, full_name, email, password, phone_number.
 */
class UserModel
{
    /** Cari user berdasarkan NIM, atau null. */
    public static function cariByNim(string $nim): ?array
    {
        $st = Database::connect()->prepare('SELECT * FROM users WHERE nim = :nim LIMIT 1');
        $st->execute([':nim' => $nim]);
        return $st->fetch() ?: null;
    }

    /** Cari user berdasarkan email, atau null. */
    public static function cariByEmail(string $email): ?array
    {
        $st = Database::connect()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $st->execute([':email' => $email]);
        return $st->fetch() ?: null;
    }

    /** Cari user berdasarkan NIM atau email (untuk Login), atau null. */
    public static function cariByIdentitas(string $identitas): ?array
    {
        $st = Database::connect()->prepare(
            'SELECT * FROM users WHERE nim = :a OR email = :b LIMIT 1'
        );
        $st->execute([':a' => $identitas, ':b' => strtolower($identitas)]);
        return $st->fetch() ?: null;
    }

    /** Buat user_id berikutnya: U001, U002, ... (maks 10 karakter). */
    private static function idBerikutnya(): string
    {
        $st = Database::connect()->query(
            "SELECT user_id FROM users ORDER BY LENGTH(user_id) DESC, user_id DESC LIMIT 1"
        );
        $terakhir = $st->fetchColumn();
        $angka = $terakhir ? (int) preg_replace('/\D/', '', (string) $terakhir) : 0;
        return 'U' . str_pad((string) ($angka + 1), 3, '0', STR_PAD_LEFT);
    }

    /** Simpan user baru. Password di-hash di sini. Mengembalikan user_id. */
    public static function buat(string $nama, string $nim, string $email, string $passwordAsli): string
    {
        $id = self::idBerikutnya();
        $st = Database::connect()->prepare(
            'INSERT INTO users (user_id, full_name, nim, email, password)
             VALUES (:id, :nama, :nim, :email, :pw)'
        );
        $st->execute([
            ':id'    => $id,
            ':nama'  => $nama,
            ':nim'   => $nim,
            ':email' => $email,
            ':pw'    => password_hash($passwordAsli, PASSWORD_DEFAULT),
        ]);
        return $id;
    }
}