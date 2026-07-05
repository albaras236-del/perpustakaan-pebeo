<?php
// Tentukan halaman aktif berdasarkan nama file saat ini, untuk highlight menu
$current = basename($_SERVER['PHP_SELF']);
function navClass($file, $current) {
    return $file === $current ? 'sidebar-link active' : 'sidebar-link';
}
?>
<aside class="sidebar">
  <div class="sidebar-brand"><i class="ti ti-books"></i> SIM Perpustakaan</div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="<?= navClass('dashboard.php', $current) ?>" data-label="Dashboard"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
    <a href="anggota.php" class="<?= navClass('anggota.php', $current) ?>" data-label="Anggota"><i class="ti ti-users"></i> Anggota</a>
    <a href="buku.php" class="<?= navClass('buku.php', $current) ?>" data-label="Buku"><i class="ti ti-book-2"></i> Buku</a>
    <a href="penerbit.php" class="<?= navClass('penerbit.php', $current) ?>" data-label="Penerbit"><i class="ti ti-building"></i> Penerbit</a>
    <a href="pengarang.php" class="<?= navClass('pengarang.php', $current) ?>" data-label="Pengarang"><i class="ti ti-feather"></i> Pengarang</a>
    <a href="peminjaman.php" class="<?= navClass('peminjaman.php', $current) ?>" data-label="Peminjaman"><i class="ti ti-arrows-exchange"></i> Peminjaman</a>
    <a href="pengembalian.php" class="<?= navClass('pengembalian.php', $current) ?>" data-label="Pengembalian"><i class="ti ti-corner-up-left"></i> Pengembalian</a>
    <a href="denda.php" class="<?= navClass('denda.php', $current) ?>" data-label="Denda"><i class="ti ti-alert-triangle"></i> Denda</a>
    <a href="laporan.php" class="<?= navClass('laporan.php', $current) ?>" data-label="Laporan"><i class="ti ti-chart-bar"></i> Laporan</a>
  </nav>
  <div class="sidebar-footer">
    <a href="logout.php" data-label="Keluar"><i class="ti ti-logout"></i> Keluar</a>
  </div>
</aside>