<?php namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model {
    protected $table = 'booking';
    protected $allowedFields = ['user_id', 'layanan_id', 'vendor_id', 'tanggal_pernikahan', 'waktu_konsultasi', 'jumlah_tamu', 'pesan', 'status'];
}