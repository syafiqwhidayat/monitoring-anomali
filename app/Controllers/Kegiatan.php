<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KegiatanModel;
use App\Models\WilayahTugasModel;

class Kegiatan extends BaseController
{
    protected $kegiatanModel;

    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
    }

    /** Hanya superadmin atau admin provinsi (wilayah_kerja 1300). */
    private function bolehKelola(): bool
    {
        $role = (string) session('aktif_role');
        if ($role === 'superadmin') {
            return true;
        }

        $user = auth()->user();

        return $role === 'admin' && $user && (string) $user->wilayah_kerja === '1300';
    }

    private function guardKelola()
    {
        if (! $this->bolehKelola()) {
            return redirect()->to(base_url('access-denied'));
        }

        return null;
    }

    public function index()
    {
        if ($deny = $this->guardKelola()) {
            return $deny;
        }

        $perPage = 10;
        $model   = $this->kegiatanModel->orderBy('id', 'DESC');

        $data = [
            'title'       => 'Manajemen Kegiatan',
            'listKegiatan' => $model->paginate($perPage, 'kegiatan'),
            'pager'       => $this->kegiatanModel->pager,
            'currentPage' => $this->kegiatanModel->pager->getCurrentPage('kegiatan'),
            'perPage'     => $perPage,
        ];

        return view('manajKegiatan/index', $data);
    }

    public function create()
    {
        if ($deny = $this->guardKelola()) {
            return $deny;
        }

        return view('manajKegiatan/form', [
            'title'    => 'Tambah Kegiatan',
            'kegiatan' => null,
            'action'   => base_url('/manajemen-kegiatan/store'),
        ]);
    }

    public function store()
    {
        if ($deny = $this->guardKelola()) {
            return $deny;
        }

        $rules = [
            'kode_kegiatan' => 'required|max_length[50]|is_unique[kegiatan.kode_kegiatan]',
            'nama_kegiatan' => 'required|max_length[255]',
            'detil_kegiatan' => 'permit_empty|max_length[5000]',
            'is_rt'         => 'required|in_list[0,1]',
            'level_wilayah' => 'required|in_list[4,7,10,14,16]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kegiatanModel->insert($this->payload());

        return redirect()->to('/manajemen-kegiatan')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if ($deny = $this->guardKelola()) {
            return $deny;
        }

        $kegiatan = $this->kegiatanModel->find($id);
        if (! $kegiatan) {
            return redirect()->to('/manajemen-kegiatan')->with('error', 'Kegiatan tidak ditemukan.');
        }

        return view('manajKegiatan/form', [
            'title'    => 'Edit Kegiatan',
            'kegiatan' => $kegiatan,
            'action'   => base_url('/manajemen-kegiatan/update/' . $id),
        ]);
    }

    public function update($id)
    {
        if ($deny = $this->guardKelola()) {
            return $deny;
        }

        $kegiatan = $this->kegiatanModel->find($id);
        if (! $kegiatan) {
            return redirect()->to('/manajemen-kegiatan')->with('error', 'Kegiatan tidak ditemukan.');
        }

        $rules = [
            'kode_kegiatan' => "required|max_length[50]|is_unique[kegiatan.kode_kegiatan,id,{$id}]",
            'nama_kegiatan' => 'required|max_length[255]',
            'detil_kegiatan' => 'permit_empty|max_length[5000]',
            'is_rt'         => 'required|in_list[0,1]',
            'level_wilayah' => 'required|in_list[4,7,10,14,16]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kegiatanModel->update($id, $this->payload());

        return redirect()->to('/manajemen-kegiatan')->with('success', 'Kegiatan berhasil diperbarui. Perubahan nama/level berlaku saat kegiatan dipilih ulang.');
    }

    private function payload(): array
    {
        return [
            'kode_kegiatan'  => trim((string) $this->request->getPost('kode_kegiatan')),
            'nama_kegiatan'  => trim((string) $this->request->getPost('nama_kegiatan')),
            'detil_kegiatan' => trim((string) $this->request->getPost('detil_kegiatan')),
            'is_rt'          => (int) $this->request->getPost('is_rt'),
            'level_wilayah'  => (int) $this->request->getPost('level_wilayah'),
        ];
    }

    public function set($id)
    {
        $wilayahTugasModel = new WilayahTugasModel();
        $userId = auth()->id();

        $hasAccess = false;

        if (auth()->user()->getGroups()[0] == 'mitra') {
            $daftar_kegiatan = $wilayahTugasModel->getKegiatanByUser($userId);
            $semua_id = array_column($daftar_kegiatan, 'id');
            if (in_array($id, $semua_id)) {
                $hasAccess = true;
            }
        } else {
            $hasAccess = true;
        }

        if ($hasAccess) {
            // Ambil detail kegiatan untuk mendapatkan namanya
            $kegiatan = $this->kegiatanModel->find($id);
            if ($kegiatan) {
                session()->set('aktif_kegiatan', $kegiatan['id']);
                session()->set('nama_kegiatan', $kegiatan['nama_kegiatan']);
                session()->set('is_rt', $kegiatan['is_rt']);
                session()->set('level_wilayah', $kegiatan['level_wilayah']);
            }
        }

        // Kembali ke halaman yang sedang dibuka (Refresh)
        $target = $this->request->getGet('return') ?? base_url('/');
        return redirect()->to($target)->with('message', 'Kegiatan berhasil diubah ke: ' . session()->get('nama_kegiatan'));
    }
}
