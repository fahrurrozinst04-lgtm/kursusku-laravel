<?php
/**
 * Menyambungkan fitur login ke project KursusKu yang sudah ada.
 * Pemakaian (dari folder project): php patch-project.php
 * - routes/web.php   : tambah require auth-p13.php
 * - layouts/app.blade: tambah menu Login/Logout ke navbar
 * Setiap file yang diubah dibackup dulu (*.bak-p13). Aman dijalankan berulang.
 */
$root = getcwd();
if (!file_exists("$root/artisan")) { fwrite(STDERR, "Jalankan dari folder project Laravel.\n"); exit(1); }

function patch(string $file, callable $fn, string $label): void {
    if (!file_exists($file)) { echo "[LEWAT] $label: file tidak ditemukan\n"; return; }
    $old = file_get_contents($file);
    $new = $fn($old);
    if ($new === null)  { echo "[SUDAH]  $label\n"; return; }
    if ($new === false) { echo "[MANUAL] $label: pola tidak ditemukan, lihat catatan manual\n"; return; }
    if (!file_exists($file.'.bak-p13')) copy($file, $file.'.bak-p13');
    file_put_contents($file, $new);
    echo "[OK]     $label\n";
}

patch("$root/routes/web.php", function ($s) {
    if (str_contains($s, 'auth-p13.php')) return null;
    return rtrim($s)."\n\nrequire __DIR__.'/auth-p13.php';\n";
}, 'routes/web.php');

patch("$root/resources/views/layouts/app.blade.php", function ($s) {
    if (str_contains($s, 'partials.auth-menu')) return null;
    $nav = stripos($s, '</nav>');
    if ($nav === false) return false;
    $ul = strripos(substr($s, 0, $nav), '</ul>');
    if ($ul === false) return false;
    return substr($s, 0, $ul)."    @include('partials.auth-menu')\n".substr($s, $ul);
}, 'layouts/app.blade.php (menu Login/Logout)');

patch("$root/.env", function ($s) {
    if (preg_match('/^MAIL_MAILER=log\s*$/m', $s)) return null;
    if (preg_match('/^MAIL_MAILER=.*$/m', $s)) return preg_replace('/^MAIL_MAILER=.*$/m', 'MAIL_MAILER=log', $s, 1);
    return rtrim($s)."\nMAIL_MAILER=log\n";
}, '.env (MAIL_MAILER=log)');

echo "\nCatatan manual jika ada [MANUAL]: tambahkan @include('partials.auth-menu') di dalam <ul> navbar pada layouts/app.blade.php.\n";
