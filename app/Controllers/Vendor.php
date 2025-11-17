<?php namespace App\Controllers;

use App\Models\VendorModel;

class Vendor extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new VendorModel();
        helper(['form']);
    }

    public function index()
    {
        $vendors = $this->model->findAll();
        return view('vendor/index', ['vendors' => $vendors]);
    }

    public function create()
    {
        return view('vendor/create');
    }

    public function store()
    {
        $rules = [
            'nama' => 'required',
            'kategori' => 'required',
            'rating' => 'required|decimal',
            'jumlah_review' => 'required|integer',
            'lokasi' => 'required',
            'no_telepon' => 'required',
            'foto' => 'uploaded[foto]|max_size[foto,1024]|is_image[foto]'
        ];
        if (!$this->validate($rules)) {
            return view('vendor/create', ['validation' => $this->validator]);
        }
        $file = $this->request->getFile('foto');
        $fileName = $file->getRandomName();
        $file->move(WRITEPATH . '../public/uploads', $fileName);
        $data = $this->request->getPost();
        $data['foto'] = $fileName;
        $this->model->save($data);
        session()->setFlashdata('success', 'Vendor berhasil ditambah');
        return redirect()->to('/vendor');
    }

    public function edit($id)
    {
        $vendor = $this->model->find($id);
        return view('vendor/edit', ['vendor' => $vendor]);
    }

    public function update($id)
    {
        $rules = [
            'nama' => 'required',
            'kategori' => 'required',
            'rating' => 'required|decimal',
            'jumlah_review' => 'required|integer',
            'lokasi' => 'required',
            'no_telepon' => 'required'
        ];
        if (!$this->validate($rules)) {
            return view('vendor/edit', ['vendor' => $this->model->find($id), 'validation' => $this->validator]);
        }
        $data = $this->request->getPost();
        $file = $this->request->getFile('foto');
        if ($file && $file->isValid()) {
            $fileName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads', $fileName);
            $data['foto'] = $fileName;
        }
        $this->model->update($id, $data);
        session()->setFlashdata('success', 'Vendor berhasil diperbarui');
        return redirect()->to('/vendor');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('success', 'Vendor berhasil dihapus');
        return redirect()->to('/vendor');
    }
}