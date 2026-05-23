<?php

namespace App\Models;

use CodeIgniter\Model;

class PembinaModel extends Model
{
    protected $table      = 'pembina';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'user_id', 'ekskul_id'];

    public function getByUserId($user_id)
    {
        return $this->where('user_id', $user_id)->first();
    }
}