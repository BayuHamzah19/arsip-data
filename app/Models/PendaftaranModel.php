<?php
namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table      = 'pendaftaran'; // nama tabel
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'username',
        'nama_lengkap',
        'nik',
        'nip',
        'jenis_kelamin',
        'agama',
        'kabupaten',
        'kecamatan',
        'desa_kelurahan',
        'alamat_lengkap',
        'jenis_pendaftaran',
        'email',
        'nomor_hp',
        'ktp_file',
        'ijazah_file',
        'transkrip_file', // tambahkan ini
        'status',
        'keterangan_ktp',
        'keterangan_ijazah',
        'keterangan_transkrip',
        'lokasi_tes',      // ✅ ditambahkan
        'waktu_tes', 
        'foto',       // ✅ ditambahkan
        'c1', 
        'c2',
        'c3', 
        'c4',
        'nilai_ktp',
        'nilai_ijazah',
        'nilai_transkrip',

    ];
}
