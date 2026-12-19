<?php

namespace App\Controllers;

use App\Models\IbadahModel;

class Keuangan extends BaseController
{
    private const KODE_BENDAHARA = 'rayon2';

    protected IbadahModel $ibadahModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->ibadahModel = new IbadahModel();
    }

    public function index()
    {
        return view('keuangan_view', [
            'title' => 'Input Keuangan Ibadah Rayon',
        ]);
    }

    private function rulesIbadah(): array
    {
        return [
            'tanggal'           => 'required|valid_date[Y-m-d]',
            'alamat_ibadah'     => 'permit_empty|max_length[255]',
            'nama_rayon'        => 'required|min_length[2]|max_length[150]',
            'hadir_dewasa'      => 'permit_empty|integer|greater_than_equal_to[0]',
            'hadir_anak_anak'   => 'permit_empty|integer|greater_than_equal_to[0]',
            'total_persembahan' => 'required|numeric|greater_than_equal_to[0]',
            'kas_pembangunan'   => 'permit_empty|numeric|greater_than_equal_to[0]',
        ];
    }

    private function rulesPengeluaran(): array
    {
        return [
            'tanggal'             => 'required|valid_date[Y-m-d]',
            'nama_barang'         => 'required|min_length[2]|max_length[150]',
            'keterangan'          => 'permit_empty|max_length[255]',
            'jumlah_unit'         => 'required|integer|greater_than_equal_to[1]',
            'nominal_pengeluaran' => 'required|numeric|greater_than[0]',
        ];
    }

    public function simpan()
    {
        $rules = $this->rulesIbadah();

        $hasOrangField = $this->request->getPost('orang_dikunjungi') !== null;
        $rules[$hasOrangField ? 'orang_dikunjungi' : 'lokasi_tuan_rumah'] = 'required|min_length[2]|max_length[150]';

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Data belum valid. Periksa kembali isian form.');
        }

        $lokasi = trim((string) (
            $this->request->getPost('orang_dikunjungi')
            ?? $this->request->getPost('lokasi_tuan_rumah')
        ));

        $totalPersembahan = (float) $this->request->getPost('total_persembahan');
        $kasPembangunan   = (float) ($this->request->getPost('kas_pembangunan') ?: 0);
        $hadirDewasa      = (int) ($this->request->getPost('hadir_dewasa') ?: 0);
        $hadirAnak        = (int) ($this->request->getPost('hadir_anak_anak') ?: 0);

        $kasRayonNominal  = round($totalPersembahan * 0.80, 2);
        $kasJemaatNominal = round($totalPersembahan * 0.20, 2);
        $sisaSaldo        = $kasRayonNominal;

        $pkList  = $this->request->getPost('pk_nominal');
        $totalPk = 0.0;
        if (is_array($pkList)) {
            foreach ($pkList as $nominal) {
                $totalPk += max(0, (float) $nominal);
            }
        }
        $akhirPotongPk = round($sisaSaldo - $totalPk, 2);

        $ibadahId = $this->ibadahModel->insert([
            'tanggal'              => $this->request->getPost('tanggal'),
            'lokasi_tuan_rumah'    => $lokasi,
            'alamat_ibadah'        => trim((string) $this->request->getPost('alamat_ibadah')) ?: null,
            'nama_rayon'           => trim((string) $this->request->getPost('nama_rayon')),
            'hadir_dewasa'         => $hadirDewasa,
            'hadir_anak_anak'      => $hadirAnak,
            'total_persembahan'    => $totalPersembahan,
            'kas_rayon_nominal'    => $kasRayonNominal,
            'kas_jemaat_nominal'   => $kasJemaatNominal,
            'kas_pembangunan'      => $kasPembangunan,
            'sisa_saldo'           => $sisaSaldo,
            'akhir_dari_potong_pk' => $akhirPotongPk,
        ], true);

        if (! $ibadahId) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan catatan ibadah rayon.');
        }

        $peranList = $this->request->getPost('pk_peran');
        $namaList  = $this->request->getPost('pk_nama');
        if (is_array($pkList)) {
            $db = \Config\Database::connect();
            foreach ($pkList as $i => $nominal) {
                $val = (float) $nominal;
                if ($val > 0) {
                    $db->table('detail_pelayan_pk')->insert([
                        'ibadah_id'      => $ibadahId,
                        'peran_pelayan'  => trim((string) ($peranList[$i] ?? 'Pelayan')),
                        'nama_pelayan'   => trim((string) ($namaList[$i] ?? '')) ?: null,
                        'jumlah_nominal' => $val,
                    ]);
                }
            }
        }

        return redirect()->to(base_url('dashboard'))
            ->with('pesan', 'Catatan ibadah rayon berhasil disimpan.');
    }

    public function edit(int $id)
    {
        if (! session()->get('is_bendahara_rayon')) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Akses bendahara diperlukan untuk mengedit data.');
        }

        $ibadah = $this->ibadahModel->find($id);
        if (! $ibadah) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Data ibadah tidak ditemukan.');
        }

        return view('keuangan_edit_view', [
            'title'  => 'Edit Catatan Ibadah Rayon',
            'ibadah' => $ibadah,
        ]);
    }

    public function update(int $id)
    {
        if (! session()->get('is_bendahara_rayon')) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Akses bendahara diperlukan untuk mengubah data.');
        }

        $existing = $this->ibadahModel->find($id);
        if (! $existing) {
            return redirect()->to(base_url('dashboard'))
                ->with('error', 'Data ibadah tidak ditemukan.');
        }

        $rules         = $this->rulesIbadah();
        $hasOrangField = $this->request->getPost('orang_dikunjungi') !== null;
        $rules[$hasOrangField ? 'orang_dikunjungi' : 'lokasi_tuan_rumah'] = 'required|min_length[2]|max_length[150]';

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Perubahan gagal disimpan karena ada isian yang tidak valid.');
        }

        $lokasi = trim((string) (
            $this->request->getPost('orang_dikunjungi')
            ?? $this->request->getPost('lokasi_tuan_rumah')
        ));

        $totalPersembahan = (float) $this->request->getPost('total_persembahan');
        $kasPembangunan   = (float) ($this->request->getPost('kas_pembangunan') ?: 0);
        $kasRayonNominal  = round($totalPersembahan * 0.80, 2);
        $kasJemaatNominal = round($totalPersembahan * 0.20, 2);
        $sisaSaldo        = $kasRayonNominal;

        $db       = \Config\Database::connect();
        $pkSumRow = $db->table('detail_pelayan_pk')
            ->selectSum('jumlah_nominal', 'total_pk')
            ->where('ibadah_id', $id)
            ->get()
            ->getRowArray();
        $totalPkItem   = (float) ($pkSumRow['total_pk'] ?? 0);
        $akhirPotongPk = round($sisaSaldo - $totalPkItem, 2);

        $this->ibadahModel->update($id, [
            'tanggal'              => $this->request->getPost('tanggal'),
            'lokasi_tuan_rumah'    => $lokasi,
            'alamat_ibadah'        => trim((string) $this->request->getPost('alamat_ibadah')) ?: null,
            'nama_rayon'           => trim((string) $this->request->getPost('nama_rayon')),
            'hadir_dewasa'         => (int) ($this->request->getPost('hadir_dewasa') ?: 0),
            'hadir_anak_anak'      => (int) ($this->request->getPost('hadir_anak_anak') ?: 0),
            'total_persembahan'    => $totalPersembahan,
            'kas_rayon_nominal'    => $kasRayonNominal,
            'kas_jemaat_nominal'   => $kasJemaatNominal,
            'kas_pembangunan'      => $kasPembangunan,
            'sisa_saldo'           => $sisaSaldo,
            'akhir_dari_potong_pk' => $akhirPotongPk,
        ]);

        return redirect()->to(base_url('dashboard') . '#bagian-2')
            ->with('pesan', 'Catatan ibadah rayon berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        if (! session()->get('is_bendahara_rayon')) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Akses bendahara diperlukan untuk menghapus data.');
        }

        $existing = $this->ibadahModel->find($id);
        if (! $existing) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Data ibadah tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->table('detail_pelayan_pk')->where('ibadah_id', $id)->delete();
        $this->ibadahModel->delete($id);

        return redirect()->to(base_url('dashboard') . '#bagian-2')
            ->with('pesan', 'Catatan ibadah rayon berhasil dihapus.');
    }

    public function simpanPengeluaran()
    {
        if (! session()->get('is_bendahara_rayon')) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Silakan masuk dengan kode bendahara terlebih dahulu.');
        }

        $rules               = $this->rulesPengeluaran();
        $rules['bukti_nota'] = 'permit_empty|max_size[bukti_nota,2048]|ext_in[bukti_nota,jpg,jpeg,png,pdf]';

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Pengeluaran kas rayon atau file nota belum valid (maks. 2MB, JPG/PNG/PDF).');
        }

        $namaFileNota = null;
        $fileNota     = $this->request->getFile('bukti_nota');

        if ($fileNota && $fileNota->isValid() && ! $fileNota->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/nota';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $namaFileNota = $fileNota->getRandomName();
            $fileNota->move($uploadDir, $namaFileNota);
        }

        $db = \Config\Database::connect();
        $db->table('pengeluaran_kas_rayon')->insert([
            'tanggal'             => $this->request->getPost('tanggal'),
            'nama_barang'         => trim((string) $this->request->getPost('nama_barang')),
            'keterangan'          => trim((string) $this->request->getPost('keterangan')) ?: null,
            'jumlah_unit'         => (int) $this->request->getPost('jumlah_unit'),
            'nominal_pengeluaran' => (float) $this->request->getPost('nominal_pengeluaran'),
            'bukti_nota'          => $namaFileNota,
        ]);

        return redirect()->to(base_url('dashboard') . '#bagian-2')
            ->with('pesan', 'Pengeluaran kas rayon berhasil dicatat.');
    }

    public function editPengeluaran(int $id)
    {
        if (! session()->get('is_bendahara_rayon')) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Akses bendahara diperlukan untuk mengedit pengeluaran.');
        }

        $db  = \Config\Database::connect();
        $row = $db->table('pengeluaran_kas_rayon')->where('id', $id)->get()->getRowArray();

        if (! $row) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Data pengeluaran tidak ditemukan.');
        }

        return view('pengeluaran_edit_view', [
            'title'       => 'Edit Pengeluaran Kas Rayon',
            'pengeluaran' => $row,
        ]);
    }

    public function updatePengeluaran(int $id)
    {
        if (! session()->get('is_bendahara_rayon')) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Akses bendahara diperlukan untuk mengubah pengeluaran.');
        }

        $db  = \Config\Database::connect();
        $row = $db->table('pengeluaran_kas_rayon')->where('id', $id)->get()->getRowArray();

        if (! $row) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Data pengeluaran tidak ditemukan.');
        }

        $rules               = $this->rulesPengeluaran();
        $rules['bukti_nota'] = 'permit_empty|max_size[bukti_nota,2048]|ext_in[bukti_nota,jpg,jpeg,png,pdf]';

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Perubahan pengeluaran atau file nota belum valid (maks. 2MB, JPG/PNG/PDF).');
        }

        $namaFileNota = $row['bukti_nota'] ?? null;
        $hapusNota    = (bool) $this->request->getPost('hapus_nota');
        $fileNota     = $this->request->getFile('bukti_nota');

        if ($fileNota && $fileNota->isValid() && ! $fileNota->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/nota';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            if (! empty($namaFileNota)) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $namaFileNota;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $namaFileNota = $fileNota->getRandomName();
            $fileNota->move($uploadDir, $namaFileNota);
        } elseif ($hapusNota) {
            if (! empty($namaFileNota)) {
                $oldPath = FCPATH . 'uploads/nota' . DIRECTORY_SEPARATOR . $namaFileNota;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $namaFileNota = null;
        }

        $db->table('pengeluaran_kas_rayon')
            ->where('id', $id)
            ->update([
                'tanggal'             => $this->request->getPost('tanggal'),
                'nama_barang'         => trim((string) $this->request->getPost('nama_barang')),
                'keterangan'          => trim((string) $this->request->getPost('keterangan')) ?: null,
                'jumlah_unit'         => (int) $this->request->getPost('jumlah_unit'),
                'nominal_pengeluaran' => (float) $this->request->getPost('nominal_pengeluaran'),
                'bukti_nota'          => $namaFileNota,
            ]);

        return redirect()->to(base_url('dashboard') . '#bagian-2')
            ->with('pesan', 'Pengeluaran kas rayon berhasil diperbarui.');
    }

    public function hapusPengeluaran(int $id)
    {
        if (! session()->get('is_bendahara_rayon')) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Akses bendahara diperlukan untuk menghapus pengeluaran.');
        }

        $db  = \Config\Database::connect();
        $row = $db->table('pengeluaran_kas_rayon')->where('id', $id)->get()->getRowArray();

        if (! $row) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Data pengeluaran tidak ditemukan.');
        }

        if (! empty($row['bukti_nota'])) {
            $filePath = FCPATH . 'uploads/nota/' . $row['bukti_nota'];
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $db->table('pengeluaran_kas_rayon')->where('id', $id)->delete();

        return redirect()->to(base_url('dashboard') . '#bagian-2')
            ->with('pesan', 'Pengeluaran kas rayon berhasil dihapus.');
    }

    public function loginBendahara()
    {
        $kode = trim((string) $this->request->getPost('kode_akses'));
        if ($kode !== self::KODE_BENDAHARA) {
            return redirect()->to(base_url('dashboard') . '#bagian-2')
                ->with('error', 'Kode akses bendahara salah.');
        }

        session()->set('is_bendahara_rayon', true);

        return redirect()->to(base_url('dashboard') . '#bagian-2')
            ->with('pesan', 'Akses Bendahara Rayon dibuka.');
    }

    public function logoutBendahara()
    {
        session()->remove('is_bendahara_rayon');

        return redirect()->to(base_url('dashboard') . '#bagian-2')
            ->with('pesan', 'Akses Bendahara Rayon dikunci kembali.');
    }
}