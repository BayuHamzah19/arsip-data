<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiCATModel extends Model
{
    protected $table            = 'nilai_cat';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['user_id', 'c1', 'c2', 'c3', 'c4'];

    // Jika ingin otomatis ambil 1 record berdasarkan user_id
    public function getByUser($userId)
    {
        return $this->where('user_id', $userId)->first();
    }
}
