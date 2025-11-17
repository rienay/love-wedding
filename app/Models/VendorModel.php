<?php namespace App\Models;

use CodeIgniter\Model;

class VendorModel extends Model {
    protected $table = 'vendor';
    protected $allowedFields = ['nama', 'kategori', 'rating', 'jumlah_review', 'lokasi', 'no_telepon', 'foto'];
}