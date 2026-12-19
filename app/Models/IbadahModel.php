<?php

namespace App\Models;

use CodeIgniter\Model;

class IbadahModel extends Model
{
    protected $table            = 'ibadah_rayon';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'tanggal',
        'lokasi_tuan_rumah',
        'alamat_ibadah',
        'nama_rayon',
        'hadir_dewasa',
        'hadir_anak_anak',
        'total_persembahan',
        'kas_rayon_nominal',
        'kas_jemaat_nominal',
        'kas_pembangunan',
        'sisa_saldo',
        'akhir_dari_potong_pk',
    ];

    protected $useTimestamps = false;
}