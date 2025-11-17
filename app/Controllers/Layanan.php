<?php namespace App\Controllers;

use App\Models\LayananModel;

class Layanan extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new LayananModel();
        helper(['form']);
    }

    public function index()
    {
        $layanans = $this->model->findAll();
        return view('layanan/index', ['layanans' => $layanans]);
    }

    public function create()
    {
        return view('layanan/create');
    }

    public function store()
    {
        $rules = ['nama' => 'required', 'deskripsi' => 'required', 'icon' => 'required'];
        if (!$this->validate($rules)) {
            return view('layanan/create', ['validation' => $this->validator]);
        }
        $this->model->save($this->request->getPost());
        session()->setFlashdata('success', 'Layanan berhasil ditambah');
        return redirect()->to('/layanan');
    }

    public function edit($id)
    {
        $layanan = $this->model->find($id);
        return view('layanan/edit', ['layanan' => $layanan]);
    }

    public function update($id)
    {
        $rules = ['nama' => 'required', 'deskripsi' => 'required', 'icon' => 'required'];
        if (!$this->validate($rules)) {
            return view('layanan/edit', ['layanan' => $this->model->find($id), 'validation' => $this->validator]);
        }
        $this->model->update($id, $this->request->getPost());
        session()->setFlashdata('success', 'Layanan berhasil diperbarui');
        return redirect()->to('/layanan');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('success', 'Layanan berhasil dihapus');
        return redirect()->to('/layanan');
    }
}