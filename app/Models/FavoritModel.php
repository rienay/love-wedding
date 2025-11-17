<?php namespace App\Models;

use CodeIgniter\Model;

class FavoritModel extends Model {
    protected $table = 'favorit';
    protected $allowedFields = ['user_id', 'vendor_id'];
}