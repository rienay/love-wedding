<?php namespace App\Models;

use CodeIgniter\Model;

class LayananModel extends Model {
    protected $table = 'layanan';
    protected $allowedFields = ['nama', 'deskripsi', 'icon'];
}