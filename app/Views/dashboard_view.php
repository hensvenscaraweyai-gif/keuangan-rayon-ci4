<?php
$rp      = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$errors  = session('errors');
$keyword = $keyword ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Dashboard Keuangan Rayon') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-8 px-4">
  <div class="max-w-6xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Keuangan Ibadah Rayon</h1>
        <p class="text-sm text-slate-500">GBI Patmos Kloofkamp Jayapura</p>
      </div>
      <a href="<?= base_url('keuangan') ?>" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
        + Input Ibadah Baru
      </a>
    </div>

    <?php if (session()->getFlashdata('pesan')): ?>
      <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
        <?= esc(session()->getFlashdata('pesan')) ?>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>

    <?php if (is_array($errors) && $errors !== []): ?>
      <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
        <p class="font-semibold mb-1">Periksa kembali isian:</p>
        <ul class="list-disc list-inside space-y-0.5">
          <?php foreach ($errors as $err): ?>
            <li><?= esc($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- BAGIAN 1: UMUM -->
    <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-slate-900">Bagian 1 — Ringkasan Umum</h2>
        <span class="text-xs px-3 py-1 rounded-full bg-slate-100 text-slate-600 font-medium">Akses Publik</span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
          <span class="text-xs text-slate-500">Total Kehadiran</span>
          <p class="text-xl font-bold text-slate-900 mt-1"><?= (int) ($totalHadir ?? 0) ?> org</p>
        </div>
        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
          <span class="text-xs text-slate-500">Total Uang Masuk</span>
          <p class="text-xl font-bold text-slate-900 mt-1"><?= esc($rp($totalPersembahan ?? 0)) ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
          <span class="text-xs text-slate-500">80% Kas Rayon</span>
          <p class="text-xl font-bold text-slate-900 mt-1"><?= esc($rp($totalKasRayon ?? 0)) ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
          <span class="text-xs text-slate-500">20% Kas Jemaat</span>
          <p class="text-xl font-bold text-slate-900 mt-1"><?= esc($rp($totalKasJemaat ?? 0)) ?></p>
        </div>
        <div class="rounded-xl border border-amber-200 p-4 bg-amber-50">
          <span class="text-xs text-amber-700 font-medium">Kas Pembangunan (Terpisah)</span>
          <p class="text-xl font-bold text-amber-900 mt-1"><?= esc($rp($totalPembangunan ?? 0)) ?></p>
        </div>
      </div>

      <!-- Form Pencarian -->
      <form action="<?= base_url('dashboard') ?>" method="get" class="flex flex-wrap items-center gap-2.5">
        <input
          type="text"
          name="keyword"
          value="<?= esc($keyword) ?>"
          placeholder="Cari tuan rumah, alamat, rayon, atau tanggal (YYYY-MM-DD)..."
          class="flex-1 min-w-[220px] rounded-xl border border-slate-300 px-3.5 py-2 text-sm"
        >
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-700">
          Cari
        </button>
        <?php if ($keyword !== ''): ?>
          <a href="<?= base_url('dashboard') ?>" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
            Reset
          </a>
        <?php endif; ?>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-200 text-slate-600">
              <th class="py-2.5 px-3">Tanggal</th>
              <th class="py-2.5 px-3">Tuan Rumah / Alamat</th>
              <th class="py-2.5 px-3">Pelayan PK</th>
              <th class="py-2.5 px-3">Hadir</th>
              <th class="py-2.5 px-3 text-right">Uang Masuk</th>
              <th class="py-2.5 px-3 text-right">80% Rayon</th>
              <th class="py-2.5 px-3 text-right">20% Jemaat</th>
              <th class="py-2.5 px-3 text-right">Pembangunan</th>
              <?php if (!empty($isBendahara)): ?>
                <th class="py-2.5 px-3 text-center">Aksi</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php if (empty($ibadahList)): ?>
              <tr>
                <td colspan="<?= !empty($isBendahara) ? 9 : 8 ?>" class="py-6 text-center text-slate-500">
                  <?= $keyword !== '' ? 'Tidak ada catatan ibadah yang cocok dengan pencarian.' : 'Belum ada catatan ibadah rayon.' ?>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($ibadahList as $row): ?>
                <?php
                  $hadirRow  = (int) ($row['hadir_dewasa'] ?? 0) + (int) ($row['hadir_anak_anak'] ?? 0);
                  $pelayanPk = $row['pelayan_pk'] ?? [];
                ?>
                <tr>
                  <td class="py-2.5 px-3 whitespace-nowrap"><?= esc($row['tanggal']) ?></td>
                  <td class="py-2.5 px-3">
                    <div class="font-medium text-slate-900"><?= esc($row['lokasi_tuan_rumah']) ?></div>
                    <?php if (!empty($row['alamat_ibadah'])): ?>
                      <div class="text-xs text-slate-500"><?= esc($row['alamat_ibadah']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="py-2.5 px-3 text-xs text-slate-600">
                    <?php if ($pelayanPk === []): ?>
                      <span class="text-slate-400">-</span>
                    <?php else: ?>
                      <div class="space-y-0.5">
                        <?php foreach ($pelayanPk as $pk): ?>
                          <div>
                            <span class="font-medium text-slate-800"><?= esc($pk['peran_pelayan']) ?>:</span>
                            <?= esc($pk['nama_pelayan'] ?: '-') ?>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td class="py-2.5 px-3 whitespace-nowrap"><?= $hadirRow ?> org</td>
                  <td class="py-2.5 px-3 text-right whitespace-nowrap"><?= esc($rp($row['total_persembahan'] ?? 0)) ?></td>
                  <td class="py-2.5 px-3 text-right whitespace-nowrap"><?= esc($rp($row['kas_rayon_nominal'] ?? 0)) ?></td>
                  <td class="py-2.5 px-3 text-right whitespace-nowrap"><?= esc($rp($row['kas_jemaat_nominal'] ?? 0)) ?></td>
                  <td class="py-2.5 px-3 text-right whitespace-nowrap"><?= esc($rp($row['kas_pembangunan'] ?? 0)) ?></td>
                  <?php if (!empty($isBendahara)): ?>
                    <td class="py-2.5 px-3 text-center whitespace-nowrap">
                      <a href="<?= base_url('keuangan/edit/' . (int) $row['id']) ?>" class="inline-block px-2.5 py-1 rounded-lg bg-amber-500 text-white text-xs hover:bg-amber-600 mr-1">
                        Edit
                      </a>
                      <form action="<?= base_url('keuangan/hapus/' . (int) $row['id']) ?>" method="post" class="inline" onsubmit="return confirm('Hapus catatan ibadah ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-xs hover:bg-rose-700">Hapus</button>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if (isset($pager)): ?>
        <div class="pt-2 flex flex-wrap items-center justify-between gap-3 text-sm">
          <span class="text-slate-500">
            Menampilkan <?= count($ibadahList) ?> data pada halaman ini (maks. 5/halaman)
          </span>
          <div class="[&>ul]:flex [&>ul]:items-center [&>ul]:gap-1 [&_a]:px-3 [&_a]:py-1.5 [&_a]:rounded-lg [&_a]:border [&_a]:border-slate-300 [&_a]:bg-white [&_a]:hover:bg-slate-50 [&_li.active_a]:bg-blue-600 [&_li.active_a]:text-white [&_li.active_a]:border-blue-600">
            <?= $pager->links('ibadah') ?>
          </div>
        </div>
      <?php endif; ?>
    </section>

    <!-- BAGIAN 2: BENDAHARA RAYON -->
    <section id="bagian-2" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-lg font-bold text-slate-900">Bagian 2 — Khusus Bendahara Rayon</h2>
          <p class="text-xs text-slate-500">Rincian PK pelayan, pengeluaran kas rayon, dan sisa saldo akhir</p>
        </div>
        <?php if (!empty($isBendahara)): ?>
          <form action="<?= base_url('bendahara/logout') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-medium hover:bg-slate-700">
              Kunci Bendahara
            </button>
          </form>
        <?php endif; ?>
      </div>

      <?php if (empty($isBendahara)): ?>
        <form action="<?= base_url('bendahara/login') ?>" method="post" class="flex flex-wrap items-center gap-3 max-w-md">
          <?= csrf_field() ?>
          <input
            type="password"
            name="kode_akses"
            placeholder="Masukkan kode akses bendahara"
            class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm"
            required
          >
          <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
            Masuk
          </button>
        </form>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
            <span class="text-xs text-slate-500">Total PK Pelayan</span>
            <p class="text-xl font-bold text-slate-900 mt-1"><?= esc($rp($totalPkAll ?? 0)) ?></p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
            <span class="text-xs text-slate-500">Total Pengeluaran Kas Rayon</span>
            <p class="text-xl font-bold text-rose-700 mt-1"><?= esc($rp($totalPengeluaranKas ?? 0)) ?></p>
          </div>
          <div class="rounded-xl border border-emerald-200 p-4 bg-emerald-50">
            <span class="text-xs text-emerald-700 font-medium">Sisa Saldo Setelah Potong PK</span>
            <p class="text-xl font-bold text-emerald-900 mt-1"><?= esc($rp($sisaSaldoSetelahPotongPk ?? 0)) ?></p>
          </div>
        </div>

        <form action="<?= base_url('pengeluaran/simpan') ?>" method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-6 gap-3 pt-2 items-center">
          <?= csrf_field() ?>
          <input type="date" name="tanggal" value="<?= esc(old('tanggal', date('Y-m-d'))) ?>" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" required>
          <input type="text" name="nama_barang" value="<?= esc(old('nama_barang')) ?>" placeholder="Nama barang / kebutuhan" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" required>
          <input type="number" name="jumlah_unit" min="1" value="<?= esc(old('jumlah_unit', '1')) ?>" placeholder="Unit" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" required>
          <input type="number" name="nominal_pengeluaran" min="1" step="any" value="<?= esc(old('nominal_pengeluaran')) ?>" placeholder="Nominal (Rp)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm" required>
          <input type="file" name="bukti_nota" accept=".jpg,.jpeg,.png,.pdf" class="rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs bg-white file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
          <button type="submit" class="rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 px-4 py-2">
            Catat Pengeluaran
          </button>
        </form>

        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-200 text-slate-600">
                <th class="py-2 px-3">Tanggal</th>
                <th class="py-2 px-3">Barang / Keterangan</th>
                <th class="py-2 px-3 text-center">Unit</th>
                <th class="py-2 px-3 text-right">Nominal</th>
                <th class="py-2 px-3 text-center">Bukti Nota</th>
                <th class="py-2 px-3 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php if (empty($pengeluaranList)): ?>
                <tr>
                  <td colspan="6" class="py-4 text-center text-slate-500">Belum ada pengeluaran kas rayon.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($pengeluaranList as $p): ?>
                  <tr>
                    <td class="py-2 px-3 whitespace-nowrap"><?= esc($p['tanggal']) ?></td>
                    <td class="py-2 px-3"><?= esc($p['nama_barang']) ?></td>
                    <td class="py-2 px-3 text-center"><?= (int) ($p['jumlah_unit'] ?? 1) ?></td>
                    <td class="py-2 px-3 text-right whitespace-nowrap"><?= esc($rp($p['nominal_pengeluaran'] ?? 0)) ?></td>
                    <td class="py-2 px-3 text-center whitespace-nowrap">
                      <?php if (!empty($p['bukti_nota'])): ?>
                        <a href="<?= base_url('uploads/nota/' . $p['bukti_nota']) ?>" target="_blank" class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-blue-700 text-xs font-medium hover:bg-slate-200">
                          Lihat Nota
                        </a>
                      <?php else: ?>
                        <span class="text-xs text-slate-400">-</span>
                      <?php endif; ?>
                    </td>
                    <td class="py-2 px-3 text-center whitespace-nowrap">
                      <a href="<?= base_url('pengeluaran/edit/' . (int) $p['id']) ?>" class="inline-block px-2.5 py-1 rounded-lg bg-amber-500 text-white text-xs hover:bg-amber-600 mr-1">
                        Edit
                      </a>
                      <form action="<?= base_url('pengeluaran/hapus/' . (int) $p['id']) ?>" method="post" class="inline" onsubmit="return confirm('Hapus pengeluaran ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-xs hover:bg-rose-700">Hapus</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>
</body>
</html>