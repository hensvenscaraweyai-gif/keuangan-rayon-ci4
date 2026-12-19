<?php
$errors = session('errors');
$id     = (int) ($ibadah['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Edit Catatan Ibadah Rayon') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-8 px-4">
  <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Edit Catatan Ibadah Rayon</h1>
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
        <p class="font-semibold mb-1">Periksa kembali isian form:</p>
        <ul class="list-disc list-inside space-y-0.5">
          <?php foreach ($errors as $error): ?>
            <li><?= esc($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('keuangan/update/' . $id) ?>" method="post" class="space-y-4">
      <?= csrf_field() ?>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Tanggal Ibadah</label>
          <input
            type="date"
            name="tanggal"
            value="<?= esc(old('tanggal', $ibadah['tanggal'] ?? date('Y-m-d'))) ?>"
            class="w-full rounded-xl border <?= isset($errors['tanggal']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
            required
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Nama Rayon</label>
          <input
            type="text"
            name="nama_rayon"
            value="<?= esc(old('nama_rayon', $ibadah['nama_rayon'] ?? 'Rayon 2')) ?>"
            class="w-full rounded-xl border <?= isset($errors['nama_rayon']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
            required
          >
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Orang yang Dikunjungi / Tuan Rumah</label>
          <input
            type="text"
            name="lokasi_tuan_rumah"
            value="<?= esc(old('lokasi_tuan_rumah', $ibadah['lokasi_tuan_rumah'] ?? '')) ?>"
            class="w-full rounded-xl border <?= (isset($errors['lokasi_tuan_rumah']) || isset($errors['orang_dikunjungi'])) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
            required
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Alamat Ibadah</label>
          <input
            type="text"
            name="alamat_ibadah"
            value="<?= esc(old('alamat_ibadah', $ibadah['alamat_ibadah'] ?? '')) ?>"
            class="w-full rounded-xl border <?= isset($errors['alamat_ibadah']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
          >
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Hadir Dewasa</label>
          <input
            type="number"
            name="hadir_dewasa"
            min="0"
            value="<?= esc(old('hadir_dewasa', (string) ($ibadah['hadir_dewasa'] ?? 0))) ?>"
            class="w-full rounded-xl border <?= isset($errors['hadir_dewasa']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Hadir Anak-Anak</label>
          <input
            type="number"
            name="hadir_anak_anak"
            min="0"
            value="<?= esc(old('hadir_anak_anak', (string) ($ibadah['hadir_anak_anak'] ?? 0))) ?>"
            class="w-full rounded-xl border <?= isset($errors['hadir_anak_anak']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
          >
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Total Persembahan / Uang Masuk (Rp)</label>
          <input
            type="number"
            name="total_persembahan"
            id="total_persembahan"
            min="0"
            step="100"
            value="<?= esc(old('total_persembahan', (string) ($ibadah['total_persembahan'] ?? 0))) ?>"
            class="w-full rounded-xl border <?= isset($errors['total_persembahan']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
            required
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Kas Pembangunan (Rp — Terpisah)</label>
          <input
            type="number"
            name="kas_pembangunan"
            id="kas_pembangunan"
            min="0"
            step="100"
            value="<?= esc(old('kas_pembangunan', (string) ($ibadah['kas_pembangunan'] ?? 0))) ?>"
            class="w-full rounded-xl border <?= isset($errors['kas_pembangunan']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
          >
        </div>
      </div>

      <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
        <div>
          <span class="text-slate-500 block">80% Kas Rayon</span>
          <strong id="preview_80" class="text-slate-900">Rp 0</strong>
        </div>
        <div>
          <span class="text-slate-500 block">20% Kas Jemaat</span>
          <strong id="preview_20" class="text-slate-900">Rp 0</strong>
        </div>
        <div>
          <span class="text-slate-500 block">Kas Pembangunan (Terpisah)</span>
          <strong id="preview_pembangunan" class="text-slate-900">Rp 0</strong>
        </div>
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

  <script>
    const totalInput   = document.getElementById('total_persembahan');
    const bangInput    = document.getElementById('kas_pembangunan');
    const p80          = document.getElementById('preview_80');
    const p20          = document.getElementById('preview_20');
    const pPembangunan = document.getElementById('preview_pembangunan');

    function formatRp(n) {
      return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function hitungPreview() {
      const total = parseFloat(totalInput.value) || 0;
      const bang  = parseFloat(bangInput.value) || 0;
      p80.textContent          = formatRp(total * 0.80);
      p20.textContent          = formatRp(total * 0.20);
      pPembangunan.textContent = formatRp(bang);
    }

    totalInput.addEventListener('input', hitungPreview);
    bangInput.addEventListener('input', hitungPreview);
    hitungPreview();
  </script>
</body>
</html>