<?php

namespace App\Controllers;

use App\Models\IbadahModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db          = \Config\Database::connect();
        $ibadahModel = new IbadahModel();

        $keyword = trim((string) $this->request->getGet('keyword'));
        $perPage = 5;

        $allIbadah = $ibadahModel->findAll();

        $pkRows     = $db->table('detail_pelayan_pk')->get()->getResultArray();
        $pkByIbadah = [];
        $pkListById = [];
        $totalPkAll = 0.0;

        foreach ($pkRows as $row) {
            $idIbadah = (int) ($row['ibadah_id'] ?? 0);
            $nominal  = (float) ($row['jumlah_nominal'] ?? 0);

            $pkByIbadah[$idIbadah]   = ($pkByIbadah[$idIbadah] ?? 0.0) + $nominal;
            $pkListById[$idIbadah][] = $row;
            $totalPkAll += $nominal;
        }

        $pengeluaranList = $db->table('pengeluaran_kas_rayon')
            ->orderBy('tanggal', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $totalPersembahan = 0.0;
        $totalKasRayon    = 0.0;
        $totalKasJemaat   = 0.0;
        $totalPembangunan = 0.0;
        $totalHadir       = 0;

        foreach ($allIbadah as $item) {
            $persembahan = (float) ($item['total_persembahan'] ?? 0);
            $kas80       = (float) ($item['kas_rayon_nominal'] ?? ($persembahan * 0.80));
            $kas20       = (float) ($item['kas_jemaat_nominal'] ?? ($persembahan * 0.20));
            $pembangunan = (float) ($item['kas_pembangunan'] ?? 0);

            $totalPersembahan += $persembahan;
            $totalKasRayon    += $kas80;
            $totalKasJemaat   += $kas20;
            $totalPembangunan += $pembangunan;
            $totalHadir       += (int) ($item['hadir_dewasa'] ?? 0) + (int) ($item['hadir_anak_anak'] ?? 0);
        }

        $query = $ibadahModel
            ->orderBy('tanggal', 'DESC')
            ->orderBy('id', 'DESC');

        if ($keyword !== '') {
            $query->groupStart()
                ->like('lokasi_tuan_rumah', $keyword)
                ->orLike('alamat_ibadah', $keyword)
                ->orLike('nama_rayon', $keyword)
                ->orLike('tanggal', $keyword)
                ->groupEnd();
        }

        $ibadahList = $query->paginate($perPage, 'ibadah');
        $pager      = $ibadahModel->pager;

        foreach ($ibadahList as &$item) {
            $idIbadah = (int) $item['id'];
            $kas80    = (float) ($item['kas_rayon_nominal'] ?? ((float) ($item['total_persembahan'] ?? 0) * 0.80));
            $pkItem   = $pkByIbadah[$idIbadah] ?? 0.0;

            $item['total_pk_item']    = $pkItem;
            $item['sisa_bersih_item'] = $kas80 - $pkItem;
            $item['pelayan_pk']       = $pkListById[$idIbadah] ?? [];
        }
        unset($item);

        $totalPengeluaranKas = 0.0;
        foreach ($pengeluaranList as $p) {
            $totalPengeluaranKas += (float) ($p['nominal_pengeluaran'] ?? 0);
        }

        $totalSetelahPotongPk     = $totalKasRayon - $totalPkAll;
        $sisaSaldoSetelahPotongPk = $totalSetelahPotongPk - $totalPengeluaranKas;

        return view('dashboard_view', [
            'title'                    => 'Dashboard Keuangan Ibadah Rayon',
            'isBendahara'              => (bool) session()->get('is_bendahara_rayon'),
            'keyword'                  => $keyword,
            'ibadahList'               => $ibadahList,
            'pager'                    => $pager,
            'pengeluaranList'          => $pengeluaranList,
            'totalPersembahan'         => $totalPersembahan,
            'totalKasRayon'            => $totalKasRayon,
            'totalKasJemaat'           => $totalKasJemaat,
            'totalPembangunan'         => $totalPembangunan,
            'totalHadir'               => $totalHadir,
            'totalPkAll'               => $totalPkAll,
            'totalPengeluaranKas'      => $totalPengeluaranKas,
            'totalSetelahPotongPk'     => $totalSetelahPotongPk,
            'sisaSaldoSetelahPotongPk' => $sisaSaldoSetelahPotongPk,
        ]);
    }
}