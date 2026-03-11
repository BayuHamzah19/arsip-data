<?php

namespace App\Models;

use CodeIgniter\Model;

class UploadDocModel extends Model
{
    protected $table      = 'upload_documents';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'user_id',
        'dokumen1_keterangan','dokumen1_bobot','dokumen1_file','dokumen1_status',
        'dokumen2_keterangan','dokumen2_bobot','dokumen2_file','dokumen2_status',
        'dokumen3_keterangan','dokumen3_bobot','dokumen3_file','dokumen3_status',
        'dokumen4_keterangan','dokumen4_bobot','dokumen4_file','dokumen4_status',
        'dokumen5_keterangan','dokumen5_bobot','dokumen5_file','dokumen5_status',
        'dokumen6_keterangan','dokumen6_bobot','dokumen6_file','dokumen6_status',
        'dokumen7_keterangan','dokumen7_bobot','dokumen7_file','dokumen7_status',
        'dokumen8_keterangan','dokumen8_bobot','dokumen8_file','dokumen8_status',
        'dokumen9_keterangan','dokumen9_bobot','dokumen9_file','dokumen9_status',
        'dokumen10_keterangan','dokumen10_bobot','dokumen10_file','dokumen10_status',
        'dokumen11_keterangan','dokumen11_bobot','dokumen11_file','dokumen11_status',
        'dokumen12_keterangan','dokumen12_bobot','dokumen12_file','dokumen12_status',
        'dokumen13_keterangan','dokumen13_bobot','dokumen13_file','dokumen13_status',
        'dokumen14_keterangan','dokumen14_bobot','dokumen14_file','dokumen14_status',
    ];

    protected $useTimestamps = true;
}
