<?php

namespace App\Models;

use CodeIgniter\Model;

class EkskulModel extends Model
{
    protected $table      = 'ekskul';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama'];
}