<?php namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\LayananModel;

class Booking extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new BookingModel();
        helper(['form']);
    }

    public function index()
    {
        $layanans = (new LayananModel())->findAll();
        return view('booking/index', ['layanans' => $layanans]);
    }

    public function create()
    {
        $rules = [
            'nama_lengkap' => 'required',
            'email' => 'required|valid_email',
            'no_telepon' => 'required',
            'tanggal_pernikahan' => 'required',
            'waktu_konsultasi' => 'required',
            'jumlah_tamu' => 'required|integer',
            'layanan_id' => 'required',
            'pesan' => 'required'
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }
        $data = $this->request->getPost();
        $data['user_id'] = user()->id;
        $this->model->save($data);
        session()->setFlashdata('success', 'Booking berhasil dikirim');
        return redirect()->to('/profil');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('success', 'Booking berhasil dihapus');
        return redirect()->to('/profil');
    }
}