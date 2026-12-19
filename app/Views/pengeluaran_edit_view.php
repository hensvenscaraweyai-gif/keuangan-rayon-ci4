<?php
$errors = session('errors');
$id     = (int) ($pengeluaran['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Edit Pengeluaran Kas Rayon') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-8 px-4">
  <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Edit Pengeluaran Kas Rayon</h1>
        <p class="text-sm text-slate-500">GBI Patmos Kloofkamp Jayapura</p>
      </div>
      <a href="<?= base_url('dashboard') ?>#bagian-2" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-medium hover:bg-slate-700">
        Kembali ke Dashboard
      </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm mb-4">
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>

    <?php if (is_array($errors) && $errors !== []): ?>
      <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm mb-5">
        <p class="font-semibold mb-1">Periksa kembali isian:</p>
        <ul class="list-disc list-inside space-y-0.5">
          <?php foreach ($errors as $err): ?>
            <li><?= esc($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('pengeluaran/update/' . $id) ?>" method="post" enctype="multipart/form-data" class="space-y-4">
      <?= csrf_field() ?>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Tanggal</label>
          <input
            type="date"
            name="tanggal"
            value="<?= esc(old('tanggal', $pengeluaran['tanggal'] ?? date('Y-m-d'))) ?>"
            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
            required
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Jumlah Unit</label>
          <input
            type="number"
            name="jumlah_unit"
            min="1"
            value="<?= esc(old('jumlah_unit', (string) ($pengeluaran['jumlah_unit'] ?? 1))) ?>"
            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
            required
          >
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Nama Barang / Kebutuhan</label>
        <input
          type="text"
          name="nama_barang"
          value="<?= esc(old('nama_barang', $pengeluaran['nama_barang'] ?? '')) ?>"
          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
          required
        >
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Keterangan (Opsional)</label>
        <input
          type="text"
          name="keterangan"
          value="<?= esc(old('keterangan', $pengeluaran['keterangan'] ?? '')) ?>"
          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
        >
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Nominal Pengeluaran (Rp)</label>
        <input
          type="number"
          name="nominal_pengeluaran"
          min="1"
          step="any"
          value="<?= esc(old('nominal_pengeluaran', (string) ($pengeluaran['nominal_pengeluaran'] ?? 0))) ?>"
          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
          required
        >
      </div>

      <div class="space-y-2 border-t border-slate-200 pt-4">
        <label class="block text-sm font-medium">Bukti Nota (Maks. 2MB, JPG/PNG/PDF)</label>

        <?php if (! empty($pengeluaran['bukti_nota'])): ?>
          <div class="flex flex-wrap items-center gap-3 text-sm">
            <a href="<?= base_url('uploads/nota/' . $pengeluaran['bukti_nota']) ?>" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 text-blue-700 font-medium hover:bg-slate-200">
              Lihat Nota Saat Ini
            </a>
            <label class="inline-flex items-center gap-2 text-xs text-rose-700 cursor-pointer">
              <input type="checkbox" name="hapus_nota" value="1" class="rounded border-slate-300">
              Hapus nota saat ini
            </label>
          </div>
        <?php endif; ?>

        <input
          type="file"
          name="bukti_nota"
          accept=".jpg,.jpeg,.png,.pdf"
          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"
        >
      </div>

      <div class="pt-3 flex justify-end gap-3">
        <a href="<?= base_url('dashboard') ?>#bagian-2" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
          Batal
        </a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</body>
</html>