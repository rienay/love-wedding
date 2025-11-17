<?php namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\VendorModel;
use App\Models\FavoritModel;

class Profil extends BaseController
{
    protected $bookingModel;
    protected $vendorModel;
    protected $favoritModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->vendorModel = new VendorModel();
        $this->favoritModel = new FavoritModel();
        helper(['form']);
    }

    public function index()
    {
        $user = user();
        $bookings = $this->bookingModel->findAll();
        $favorits = $this->vendorModel->findAll();
        return view('profil/index', ['user' => $user, 'bookings' => $bookings, 'favorits' => $favorits]);
    }
    
    // public function index()
    // {
    //     $user = user();
    //     $bookings = $this->bookingModel->where('user_id', $user->id)->findAll();
    //     $favorits = $this->vendorModel->join('favorit f', 'vendor.id = f.vendor_id')
    //                                   ->where('f.user_id', $user->id)->findAll();
    //     return view('profil/index', ['user' => $user, 'bookings' => $bookings, 'favorits' => $favorits]);
    // }

    public function update()
    {
        $user = user();
        $rules = [
            'nama_lengkap' => 'required',
            'nama_pasangan' => 'required',
            'email' => 'required|valid_email',
            'no_telepon' => 'required',
            'lokasi' => 'required',
            'tanggal_pernikahan' => 'required'
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }
        $data = $this->request->getPost();
        $file = $this->request->getFile('foto');
        if ($file && $file->isValid()) {
            $fileName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads', $fileName);
            $data['foto'] = $fileName;
        }
        $userModel = new \Myth\Auth\Models\UserModel();
        $userModel->update($user->id, $data);
        session()->setFlashdata('success', 'Profil berhasil diperbarui');
        return redirect()->to('/profil');
    }
}