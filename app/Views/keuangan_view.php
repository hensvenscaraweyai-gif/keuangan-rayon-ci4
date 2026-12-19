<?php
$errors     = session('errors');
$oldPeran   = old('pk_peran');
$oldNama    = old('pk_nama');
$oldNominal = old('pk_nominal');

if (!is_array($oldPeran) || $oldPeran === []) {
    $oldPeran   = ['Pengkhotbah', 'Pelayan Pujian'];
    $oldNama    = ['', ''];
    $oldNominal = ['0', '0'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Input Keuangan Rayon') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-8 px-4">
  <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Input Keuangan Ibadah Rayon</h1>
        <p class="text-sm text-slate-500">GBI Patmos Kloofkamp Jayapura</p>
      </div>
      <a href="<?= base_url('dashboard') ?>" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-medium hover:bg-slate-700">
        Lihat Dashboard
      </a>
    </div>

    <?php if (session()->getFlashdata('pesan')): ?>
      <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm mb-4">
        <?= esc(session()->getFlashdata('pesan')) ?>
      </div>
    <?php endif; ?>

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

    <form action="<?= base_url('keuangan/simpan') ?>" method="post" class="space-y-4">
      <?= csrf_field() ?>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Tanggal Ibadah</label>
          <input
            type="date"
            name="tanggal"
            value="<?= esc(old('tanggal', date('Y-m-d'))) ?>"
            class="w-full rounded-xl border <?= isset($errors['tanggal']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
            required
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Nama Rayon</label>
          <input
            type="text"
            name="nama_rayon"
            value="<?= esc(old('nama_rayon', 'Rayon 2')) ?>"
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
            value="<?= esc(old('lokasi_tuan_rumah', old('orang_dikunjungi', ''))) ?>"
            placeholder="Contoh: Kel. Pak Budi"
            class="w-full rounded-xl border <?= (isset($errors['lokasi_tuan_rumah']) || isset($errors['orang_dikunjungi'])) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
            required
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Alamat Ibadah</label>
          <input
            type="text"
            name="alamat_ibadah"
            value="<?= esc(old('alamat_ibadah')) ?>"
            placeholder="Contoh: Jl. Percetakan / Kloofkamp"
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
            value="<?= esc(old('hadir_dewasa', '0')) ?>"
            class="w-full rounded-xl border <?= isset($errors['hadir_dewasa']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
          >
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Hadir Anak-Anak</label>
          <input
            type="number"
            name="hadir_anak_anak"
            min="0"
            value="<?= esc(old('hadir_anak_anak', '0')) ?>"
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
            value="<?= esc(old('total_persembahan')) ?>"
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
            value="<?= esc(old('kas_pembangunan', '0')) ?>"
            class="w-full rounded-xl border <?= isset($errors['kas_pembangunan']) ? 'border-rose-500' : 'border-slate-300' ?> px-3 py-2 text-sm"
          >
        </div>
      </div>

      <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
        <div>
          <span class="text-slate-500 block">80% Kas Rayon</span>
          <strong id="preview_80" class="text-slate-900">Rp 0</strong>
        </div>
        <div>
          <span class="text-slate-500 block">20% Kas Jemaat</span>
          <strong id="preview_20" class="text-slate-900">Rp 0</strong>
        </div>
        <div>
          <span class="text-slate-500 block">Estimasi Setelah PK</span>
          <strong id="preview_akhir_pk" class="text-emerald-700">Rp 0</strong>
        </div>
        <div>
          <span class="text-slate-500 block">Kas Pembangunan (Terpisah)</span>
          <strong id="preview_pembangunan" class="text-amber-700">Rp 0</strong>
        </div>
      </div>

      <div class="border-t border-slate-200 pt-4 space-y-3">
        <div class="flex items-center justify-between gap-2">
          <div>
            <h2 class="text-sm font-semibold text-slate-800">Rincian PK Pelayan (Opsional)</h2>
            <p class="text-xs text-slate-500">Bisa untuk Pengkhotbah, Pelayan Pujian, WL, Singer, atau Pemusik</p>
          </div>
          <button
            type="button"
            id="btn_tambah_pk"
            class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-800 text-xs font-semibold hover:bg-slate-200"
          >
            + Tambah Pelayan
          </button>
        </div>

        <div id="pk_rows" class="space-y-2.5">
          <?php foreach ($oldPeran as $i => $peran): ?>
            <?php
              $namaVal    = is_array($oldNama) ? ($oldNama[$i] ?? '') : '';
              $nominalVal = is_array($oldNominal) ? ($oldNominal[$i] ?? '0') : '0';
            ?>
            <div class="pk-row grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center">
              <div class="md:col-span-4">
                <input
                  type="text"
                  name="pk_peran[]"
                  list="daftar_peran_pelayan"
                  value="<?= esc((string) $peran) ?>"
                  placeholder="Peran (mis. Pelayan Pujian)"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                >
              </div>
              <div class="md:col-span-4">
                <input
                  type="text"
                  name="pk_nama[]"
                  value="<?= esc((string) $namaVal) ?>"
                  placeholder="Nama pelayan"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                >
              </div>
              <div class="md:col-span-3">
                <input
                  type="number"
                  name="pk_nominal[]"
                  min="0"
                  step="100"
                  value="<?= esc((string) $nominalVal) ?>"
                  placeholder="Nominal PK"
                  class="pk-nominal w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                >
              </div>
              <div class="md:col-span-1 text-right">
                <button
                  type="button"
                  class="btn-hapus-pk px-2.5 py-2 rounded-xl border border-rose-200 text-rose-600 text-xs hover:bg-rose-50"
                  title="Hapus baris"
                >
                  ✕
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <datalist id="daftar_peran_pelayan">
          <option value="Pengkhotbah">
          <option value="Pelayan Pujian">
          <option value="Worship Leader">
          <option value="Singer">
          <option value="Pemusik">
        </datalist>
      </div>

      <div class="pt-3 flex justify-end gap-3">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
          Simpan Catatan
        </button>
      </div>
    </form>
  </div>

  <script>
    const totalInput   = document.getElementById('total_persembahan');
    const bangInput    = document.getElementById('kas_pembangunan');
    const p80          = document.getElementById('preview_80');
    const p20          = document.getElementById('preview_20');
    const pAkhirPk     = document.getElementById('preview_akhir_pk');
    const pPembangunan = document.getElementById('preview_pembangunan');
    const pkRows       = document.getElementById('pk_rows');
    const btnTambahPk  = document.getElementById('btn_tambah_pk');

    function formatRp(n) {
      return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function hitungTotalPk() {
      let totalPk = 0;
      pkRows.querySelectorAll('.pk-nominal').forEach((input) => {
        totalPk += Math.max(0, parseFloat(input.value) || 0);
      });
      return totalPk;
    }

    function hitungPreview() {
      const total   = parseFloat(totalInput.value) || 0;
      const bang    = parseFloat(bangInput.value) || 0;
      const r80     = total * 0.80;
      const r20     = total * 0.20;
      const akhirPk = r80 - hitungTotalPk();

      p80.textContent          = formatRp(r80);
      p20.textContent          = formatRp(r20);
      pAkhirPk.textContent     = formatRp(akhirPk);
      pPembangunan.textContent = formatRp(bang);
    }

    function bindRowEvents(row) {
      const nominalInput = row.querySelector('.pk-nominal');
      const hapusBtn     = row.querySelector('.btn-hapus-pk');

      nominalInput?.addEventListener('input', hitungPreview);
      hapusBtn?.addEventListener('click', () => {
        const rows = pkRows.querySelectorAll('.pk-row');
        if (rows.length > 1) {
          row.remove();
        } else {
          row.querySelectorAll('input').forEach((inp) => {
            inp.value = inp.classList.contains('pk-nominal') ? '0' : '';
          });
        }
        hitungPreview();
      });
    }

    btnTambahPk.addEventListener('click', () => {
      const div = document.createElement('div');
      div.className = 'pk-row grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center';
      div.innerHTML = `
        <div class="md:col-span-4">
          <input type="text" name="pk_peran[]" list="daftar_peran_pelayan" value="Pelayan Pujian" placeholder="Peran" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="md:col-span-4">
          <input type="text" name="pk_nama[]" value="" placeholder="Nama pelayan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="md:col-span-3">
          <input type="number" name="pk_nominal[]" min="0" step="100" value="0" placeholder="Nominal PK" class="pk-nominal w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="md:col-span-1 text-right">
          <button type="button" class="btn-hapus-pk px-2.5 py-2 rounded-xl border border-rose-200 text-rose-600 text-xs hover:bg-rose-50" title="Hapus baris">✕</button>
        </div>
      `;
      pkRows.appendChild(div);
      bindRowEvents(div);
      hitungPreview();
    });

    pkRows.querySelectorAll('.pk-row').forEach(bindRowEvents);
    totalInput.addEventListener('input', hitungPreview);
    bangInput.addEventListener('input', hitungPreview);
    hitungPreview();
  </script>
</body>
</html>