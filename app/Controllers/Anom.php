<?php

namespace App\Controllers;

use \App\Models\AnomaliModel;
use App\Models\KatAnomaliModel;
use App\Models\LogUploadModel;
// use App\Models\AnomaliKegiatanWilayahTugasModel;
use Config\Services;
use Faker\Provider\Lorem;

use function PHPUnit\Framework\returnArgument;

class Anom extends BaseController
{
    // Di atas batas ini xlsx butuh >500MB dan belasan detik, jadi CSV yang dikirim.
    private const XLSX_MAX_ROWS = 20000;

    protected $anomaliModel;
    protected $katAnomaliModel;
    protected $akwtModel;
    protected $validation;
    protected $logModel;

    public function __construct()
    {
        $this->anomaliModel = new AnomaliModel();
        $this->katAnomaliModel = new KatAnomaliModel();
        $this->logModel = new LogUploadModel();
        // $this->akwtModel = new AnomaliKegiatanWilayahTugasModel();
        $this->validation = \Config\Services::validation();
    }

    public function list($isEdit = '0')
    {
        // cek is edit jika ada inisial value
        $userWilayah = auth()->user()->wilayah_kerja;
        $data['isEdit'] = $isEdit == '1' ?: ($this->request->getGet('isEdit') == '1' ?? '0');
        $data['filterWilayah'] = $this->request->getGet('fil-wilayah') ?? ($userWilayah !== '1300' ? $userWilayah : '');
        $data['filterLevel'] = $this->request->getGet('fil-level') ?? '';
        $data['filterKategori'] = $this->request->getGet('fil-kategori') ?? '';
        $data['filterFlag'] = $this->request->getGet('fil-flag') ?? '';
        $data['filterStatus'] = $this->request->getGet('fil-stat') ?? 1;
        $data['message'] = null;
        $isRT = (session()->get('is_rt') == 1);

        $data['title'] = 'List Anomali';
        $data['listLevel'] = [
            [
                'id' => '',
                'nama' => "Semua Anomali",
            ],
        ];
        $data['listWilayah'] = [
            [
                'value' => '1300',
                'nama' => "Sumatera Barat",
            ],
        ];
        $data['listSelFlag'] = [];
        $data['listSelKdAnom'] = [
            [
                'id' => '',
                'nama' => 'Semua Anomali',
            ],
        ];
        $data['listStatus'] = [
            [
                'value' => 1,
                'nama' => "Aktif"
            ],
            [
                'value' => 0,
                'nama' => "Clean"
            ],
        ];

        $listSelKdAnom = $this->anomaliModel->getKdAnomaliByUser() ?? [];
        $listSelFlag = $this->anomaliModel->getFlagByUser() ?? [];
        $listSelLevel = $this->anomaliModel->getLevelAnomByUser() ?? [];
        $listSelWilayah = $this->anomaliModel->getWilayahAnomByUser() ?? [];

        $data['listSelKdAnom'] = array_merge($data['listSelKdAnom'], $listSelKdAnom ?? []);
        $data['listSelFlag'] = array_merge($data['listSelFlag'], $listSelFlag ?? []);
        $data['listLevel'] = array_merge($data['listLevel'], $listSelLevel ?? []);
        $data['listWilayah'] = $listSelWilayah;

        // memunculkan isian
        if (true) {
            try {
                $data['listAnom'] = $this->anomaliModel->getAnomaliByWilayah(
                    $data['filterWilayah'],
                    $data['isEdit'],
                    $data['filterKategori'],
                    $data['filterFlag'],
                    $data['filterLevel'],
                    $isRT,
                    $data['filterStatus']
                );
            } catch (\Throwable $th) {
                $data['listAnom'] = [];
                $data['message'] = "Gagal memuat data: " . $th->getMessage();
            };
        } else {
            $data['listAnom'] = $this->akwtModel->getAnomaliByWilayah(
                $data['filterWilayah'],
                $data['isEdit'],
                $data['filterKategori'],
                $data['filterFlag'],
                $data['filterLevel'],
                $isRT
            );
        }


        return view('anomali/listAnomali', $data);
    }

    public function listDetil()
    {
        // fungsi yang di panggil dari js accordion
        $data['title'] = 'List Anomali';
        $data['listAnom'] = null;
        $data['id'] = null;
        $data['jenis'] = null;

        // apakah base rumahtangga
        $isRT = ((int)session()->get('is_rt') === 1);
        $level_wilayah = (int)session()->get('level_wilayah');

        // Mendapatkan nilai filter dari request GET
        $filterLevel    = $this->request->getGet('fil-level') ?? '';
        $id             = $this->request->getGet('id-anomali') ?? '';
        $filterKategori = $this->request->getGet('fil-kategori') ?? '';
        $filterFlag     = $this->request->getGet('fil-flag') ?? '';
        $getEdit         = $this->request->getGet('is-edit') ?? '';
        $isEdit  = ($getEdit === 'true' || $getEdit === '1') ? true : false;
        $filterStatus = $this->request->getGet('fil-stat') ?? '';
        // dd($filterStatus);

        // Deteksi keberadaan separator '_' untuk mengenali entitas jeroan ruta/art
        $parts = explode('_', $id);
        $countParts = count($parts);

        if ($isRT) {
            // --- JALUR BASE RUMAH TANGGA / SOSIAL ---
            if ($countParts === 1) {
                // Jika belum ada underscore, berarti masih proses drill-down wilayah murni
                if (strlen($id) === $level_wilayah) {
                    $data['jenis'] = 'Ruta'; // Menampilkan daftar perusahaan/entitas usaha
                } else {
                    switch (strlen($id)) {
                        case 4:
                            $data['jenis'] = 'Kec';
                            break;
                        case 7:
                            $data['jenis'] = 'Des';
                            break;
                        case 10:
                            $data['jenis'] = 'SLS';
                            break;
                        case 16:
                            $data['jenis'] = 'Ruta';
                            break; // Batas wilayah maksimal (SLS)
                        default:
                            $data['jenis'] = 'Kec';
                            break;
                    }
                }
            } else {
                // Jika sudah ada underscore (Proses masuk ke jeroan Ruta/ART)
                if ($countParts === 2) {
                    // Format: [kdwilayah]_[kdAssigment] -> Menampilkan daftar Anggota Rumah Tangga (Roster)
                    $data['jenis'] = 'Art';
                } elseif ($countParts === 3) {
                    // Format: [kdwilayah]_[kdAssigment]_[kdRoster] -> MENAMPILKAN DETAIL DAFTAR ANOMALI INDIVIDU
                    $data['jenis'] = 'Anom';
                    return $this->listAnom($id, $isEdit, $filterKategori, $filterFlag, $filterLevel, $filterStatus);
                }
            }
        } else {
            // dd($countParts);
            // --- JALUR NON Roster RUMAH TANGGA / EKONOMI ---
            if ($countParts === 1) {
                $len = strlen($id);
                if ($len === $level_wilayah) {
                    $data['jenis'] = 'Ruta'; // Menampilkan daftar perusahaan/entitas usaha
                } else {
                    switch ($len) {
                        case 4:
                            $data['jenis'] = 'Kec';
                            break;
                        case 7:
                            $data['jenis'] = 'Des';
                            break;
                        case 10:
                            $data['jenis'] = 'SLS';
                            break;
                        default:
                            $data['jenis'] = 'Kec';
                            break;
                    }
                }
            } else {
                // Jika non-RT memiliki underscore (Format: [kdwilayah]_[kdAssigment])
                // Berarti sudah klik pada entitas usaha tersebut, langsung tampilkan rincian kesalahan/anomali
                $data['jenis'] = 'Anom';
                return $this->listAnom($id, $isEdit, $filterKategori, $filterFlag, $filterLevel);
            }
        }

        try {
            // mengambail anomali menurut wilayah
            $data['listAnom'] = $this->anomaliModel->getAnomaliByWilayah(
                $id,
                $isEdit,
                $filterKategori,
                $filterFlag,
                $filterLevel,
                $isRT,
                $filterStatus
            );
        } catch (\Throwable $e) {
            $data['listAnom'] = null;
        }

        // dd($data['listAnom']);
        return view('anomali/listAnomaliPart', $data);
    }

    public function listAnom($idArt, $isEdit, $filterKategori, $filterFlag, $filterLevel, $filterStatus = null)
    {

        $data['listAnom'] = $this->anomaliModel->getListAnomali($idArt, $isEdit, $filterKategori, $filterFlag, $filterLevel, $filterStatus);

        // Riwayat dua arah: catatan perbaikan untuk assigment yang sama.
        $idKegiatan = (int) session('aktif_kegiatan');
        $db = \Config\Database::connect();
        $asg = $db->table('assigment')
            ->select('id, kd_assigment')
            ->where('kd_assigment', $idArt)
            ->where('id_kegiatan', $idKegiatan)
            ->get()
            ->getRowArray();
        $data['catatanTerkait'] = [];
        $data['assigmentTerkait'] = $asg;
        if ($asg) {
            $data['catatanTerkait'] = $db->table('catatan_perbaikan cp')
                ->select('cp.id, cp.kode_catatan, cp.status, cp.date_created, u.name AS nm_pembuat')
                ->join('users u', 'u.id = cp.id_pembuat', 'left')
                ->where('cp.id_assigment', (int) $asg['id'])
                ->orderBy('cp.date_created', 'ASC')
                ->get()
                ->getResultArray();
        }

        return view('anomali/listAnomaliDetil', $data);
    }

    public function upload()
    {
        $data = [
            "title" => "Upload Anomali"
        ];
        return view('anomali/upload', $data);
    }

    public function updateKonfirmasi()
    {
        $data = [
            "title" => "Upload Anomali",
        ];

        if ($this->request->getPost('bulk')) {
            return $this->updateKonfirmasiBulk();
        }

        $datum['id'] = $this->request->getPost('id');
        $datum['konfirmasi'] = $this->request->getVar('konfirmasi');
        $datum['is_lap'] = $this->request->getVar('kondisi_lapangan') ?? 0;
        $datum['date_konfirmasi'] = date('Y-m-d H:i:s');
        $rules = [
            'id'           => 'required|is_natural_no_zero',
            'konfirmasi' => [
                'required',
                'trim',
                'regex_match[/^[A-Za-z0-9~!#\$%&\*\-_+=\|:\., ]+$/]', // Menggunakan pipa di sini sepenuhnya aman
                'min_length[5]'
            ]
        ];
        $this->validation->reset();
        $this->validation->setRules($rules);
        if (!$this->validation->run($datum)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal: ' . $this->validation->getError('konfirmasi') // Kirim pesan error spesifik
            ]);
        }
        $id = $datum['id'];
        unset($datum['id']);
        $this->anomaliModel->update($id, $datum);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Konfirmasi berhasil disimpan.',
            'id_updated' => $id
        ]);
    }

    public function updateKonfirmasiBulk()
    {
        // filter terpilih
        $data['filterAnomali'] = $this->request->getVar('id-kat') ?? null;
        $data['sel_prov'] = $this->request->getVar('kd-prov') ?? 13;
        $data['sel_kab'] = ($data['sel_prov']) ? $this->request->getVar('kd-kab') ?? null : null;
        $data['sel_kec'] = ($data['sel_kab']) ? $this->request->getVar('kd-kec') ?? null : null;
        $data['sel_des'] = ($data['sel_kec']) ? $this->request->getVar('kd-des') ?? null : null;
        $idWilayah = $data['sel_prov'] . $data['sel_kab'] . $data['sel_kec'] . $data['sel_des'];
        $len = strlen($idWilayah);

        $data['konfirmasi'] = $this->request->getVar('konfirmasi');
        $data['is_lap'] = $this->request->getVar('kondisi_lapangan') ?? 0;
        $data['id_kode_anomali'] = $this->request->getVar('id-kat');
        $data['konfirmasi'] = strip_tags($data['konfirmasi']);
        $rules = [
            'konfirmasi' => 'required|trim|alpha_numeric_punct|min_length[5]'
        ];
        $this->validation->reset();
        $this->validation->setRules($rules);
        if (!$this->validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $this->validation->getErrors());
        }

        $jumlah = 0;

        $hasil = $this->anomaliModel
            ->where("left(id_wilayah,$len)", $idWilayah)
            ->where('konfirmasi', '')
            ->where('id_kategori_anomali', $data['id_kode_anomali']);
        $hasil
            ->set([
                'konfirmasi' => $data['konfirmasi'],
                'is_lap' => $data['is_lap'],
                'date_konfirmasi' => date('Y-m-d H:i:s')
            ])
            ->update();
        if ($hasil) {
            $jumlah = $this->anomaliModel->db->affectedRows();
        } else {
            dd("gagal");
        }

        return redirect()->to(base_url('/anomali/konfirmasiBulk'))->with('message', 'Konfirmasi berhasil disimpan. Berhasil mempengaruhi ' . $jumlah . ' anomali');

        // dd($konfirmasi);
    }

    public function tanyaAnom()
    {
        $data = [
            'title' => 'Tanya Anomali',
        ];

        return view('anomali/tanya', $data);
    }


    public function konfirmasiBulk()
    {
        $userWialyah = auth()->user()->wilayah_kerja;
        $userWialyah = substr($userWialyah, -2);

        $data = [
            'title' => 'Konfirmasi Bulk Anomali',
        ];

        // filter terpilih
        $data['filterAnomali'] = $this->request->getGet('fil-anomali') ?? null;
        $oldFilter = $this->request->getGet('fil-anomali-old') ?? null;

        // filter wilayah
        $data['sel_prov'] = $this->request->getGet('sel-prov') ?? 13;
        $data['sel_kab'] = ($userWialyah === '00') ? $data['sel_prov'] ? $this->request->getGet('sel-kab') ?? null : null : $userWialyah;
        // reset filter wilayah ketika ganti filter
        if ($oldFilter !== $data['filterAnomali']) {
            $data['sel_kab'] = ($userWialyah === '00') ? $data['sel_prov'] ? $this->request->getGet('sel-kab') ?? null : null : $userWialyah;
        }
        $data['sel_kec'] = $data['sel_kab'] ? $this->request->getGet('sel-kec') ?? null : null;
        $data['sel_des'] = $data['sel_kec'] ? $this->request->getGet('sel-des') ?? null : null;



        $data['listKodeAnom'] = [[
            'id' => '',
            'nama' => "Pilih Kode Anomali",
            'level' => ''
        ]];
        $listAnom = $this->anomaliModel->getKdAnomaliByUser() ?? [];

        $data['listKodeAnom'] = array_merge($data['listKodeAnom'], $listAnom);

        // jika bukan provinsi
        if ($userWialyah !== '00') {
            $data['list_kab'] = $this->anomaliModel->getWilayah('kab', $data['filterAnomali'], $data['sel_prov'], $data['sel_kab']);
        } else {
            $data['list_kab'] = $this->anomaliModel->getWilayah('kab', $data['filterAnomali'], $data['sel_prov']);
        }
        $data['list_kec'] = $this->anomaliModel->getWilayah('kec', $data['filterAnomali'], $data['sel_prov'], $data['sel_kab']);
        $data['list_des'] = $this->anomaliModel->getWilayah('des', $data['filterAnomali'], $data['sel_prov'], $data['sel_kab'], $data['sel_kec']);

        // jika tidak ada anomali yg terpilih, maka mengembalikan data null
        if (!empty($data['filterAnomali'])) {
            $data['data'] = $this->katAnomaliModel->find($data['filterAnomali']);

            $idWilayah = $data['sel_prov'] . $data['sel_kab'] . $data['sel_kec'] . $data['sel_des'];
            $len = strlen($idWilayah);
            $hasil = $this->anomaliModel->builder()
                ->where("left(id_wilayah,$len)", $idWilayah)
                ->where('konfirmasi', '')
                ->where('id_kategori_anomali', $data['filterAnomali'])
                ->countAllResults();
            // dd($this->anomaliModel->getLastQuery());

            $data['jumlah_anomali'] = $hasil;
        } else {
            $data['data'] = null;
            $data['jumlah_anomali'] = 0;
        }

        return view('anomali/konfirmasiBulk', $data);
    }

    public function hasAksesView($wilayahAnomali = null): bool
    {
        $currentUser = auth()->user();
        if ($currentUser->inGroup('superadmin')) {
            // jika super admin punya akses untuk seluruh wilayah dan seluruh level anomali.
            return true;
        } else {
            if ($currentUser->wilayah_kerja === $wilayahAnomali) {
                return true;
            } else {
                return false;
            }
        }
    }

    public function hasAksesEdit($levelAnomali, $wilayahAnomali)
    {
        $currentUser = auth()->user();
        if ($currentUser->inGroup('superadmin')) {
            return true;
        } elseif ($currentUser->inGroup('admin')) {
            if ($currentUser->wilayah_kerja == $wilayahAnomali) {
                return true;
            } else {
                return false;
            }
        } elseif ($currentUser->inGroup('operator', 'mitra')) {
            return false;
        }
    }

    public function konfirFasih()
    {
        $userWilayah = auth()->user()->wilayah_kerja;
        $aktifKegiatan = session()->get('aktif_kegiatan');
        $currentUser = auth()->user();


        // Aturan Hak Akses Wilayah (Jika 1300 bebas pilih, jika kab/kota kunci ke wilayahnya)
        if ($userWilayah !== '1300') {
            $data['filterWilayah'] = $userWilayah;
            $data['isKunciWilayah'] = true;
        } else {
            $data['filterWilayah'] = $this->request->getGet('fil-wilayah') ?? '';
            $data['isKunciWilayah'] = false;
        }

        $data['filterLevel'] = $this->request->getGet('fil-level') ?? '';
        $data['filterKategori'] = $this->request->getGet('fil-kategori') ?? '';
        $data['filterFlag'] = $this->request->getGet('fil-flag') ?? '';
        $data['filterStatus'] = $this->request->getGet('fil-stat') ?? 1;
        $data['message'] = null;
        $data['title'] = 'Konfirmasi Anomali Fasih';
        $data['filterTglMulai'] = $this->request->getGet('fil-tgl-mulai') ?? '';
        $filterIsLap = $this->request->getGet('fil-lap');
        $data['filterIsLap'] = ($filterIsLap !== null && $filterIsLap !== '') ? $filterIsLap : '0';
        $data['filterCheck'] = $this->request->getGet('fil-check') ?? '';
        $data['filterSubSls'] = $this->request->getGet('fil-subsls') ?? '';

        // Setup Dropdown Filter sesuai standar fungsi list() Anda
        $data['listLevel'] = [
            ['id' => '', 'nama' => "Semua Level Anomali"]
        ];
        $data['listWilayah'] = [];
        $data['listSelKdAnom'] = [['id' => '', 'nama' => "Semua Jenis Anomali"]];
        $data['listSelFlag']   = [['value' => '', 'nama' => "Semua Flag"]];

        $listSelKdAnom = $this->anomaliModel->getKdAnomaliByUser() ?? [];
        $listSelFlag = $this->anomaliModel->getFlagByUser() ?? [];
        $listSelLevel = $this->anomaliModel->getLevelAnomByUser() ?? [];
        $listSelWilayah = $this->anomaliModel->getWilayahAnomByUser() ?? [];

        $data['listSelKdAnom'] = array_merge($data['listSelKdAnom'], $listSelKdAnom ?? []);
        $data['listSelFlag'] = array_merge($data['listSelFlag'], $listSelFlag ?? []);
        $data['listLevel'] = array_merge($data['listLevel'], $listSelLevel ?? []);
        $data['listWilayah'] = $listSelWilayah;

        // AMBIL DATA OPTION UNTUK FILTER SUB SLS (wilayah_tugas JOIN wilayah)
        $db = \Config\Database::connect();
        $builderWt = $db->table('wilayah_tugas wt')
            ->select('wt.id_wilayah, w.nm_sls')
            ->join('wilayah w', 'w.id = wt.id_wilayah', 'inner')
            ->where('wt.id_kegiatan', $aktifKegiatan);

        if (session('aktif_role') === 'mitra') {
            $idUser = $currentUser->id;
            $builderWt->groupStart()
                ->where('wt.id_ppl', $idUser)
                ->orWhere('wt.id_pml', $idUser)
                ->orWhere('wt.id_koseka', $idUser)
                ->groupEnd();
        }

        $data['listSubSls'] = $builderWt->orderBy('wt.id_wilayah', 'ASC')->get()->getResultArray();

        // Cek apakah request untuk download Excel
        $isExport = $this->request->getGet('export') === 'excel';

        try {
            // Menggunakan cara aman: Panggil builder langsung dari instance model
            $this->anomaliModel->select('anomali.id AS id_anomali, anomali.id_wilayah, anomali.konfirmasi, anomali.date_konfirmasi, anomali.is_lap,
                                     anomali.is_check,anomali.chat,
                                     art.kd_assigment, art.nm_krt, art.nm_art, art.nm_nrt, art.kd_krt as kd_krt,
                                     k.kode_anomali, k.detil_anomali, k.level_anomali, k.flag,anomali.isi_fasih,
                                     u_ppl.name as nm_ppl, u_pml.name as nm_pml,
                                     w.nm_sls as nm_sls')
                ->join('assigment art', 'art.id = anomali.id_assigment', 'left')
                ->join('kategori_anomali k', 'k.id = anomali.id_kategori_anomali', 'left')
                ->join('wilayah_tugas wt', 'wt.id_wilayah = anomali.id_wilayah AND wt.id_kegiatan = k.id_kegiatan', 'left')
                ->join('users u_ppl', 'u_ppl.id = wt.id_ppl', 'left')
                ->join('users u_pml', 'u_pml.id = wt.id_pml', 'left')
                ->join('wilayah w', 'anomali.id_wilayah = w.id');

            // LOGIKA UTAMA EVALUASI:
            // Konfirmasi terisi, is_lap = 0, tetapi masih muncul di update terbaru (is_insert = 1)
            $this->anomaliModel
                ->where('LENGTH (anomali.konfirmasi) > 0')
                // ->where('anomali.konfirmasi IS NOT NULL')
                // ->where('anomali.konfirmasi !=', '')
                // ->where('anomali.is_lap', 0)
                ->where('anomali.is_insert', 1)
                ->where('k.is_show', 1)
                ->where('k.id_kegiatan', session()->get('aktif_kegiatan'));

            $this->anomaliModel->where('anomali.is_lap', (int)$data['filterIsLap']);

            // filter hanya yg aktif
            // $this->anomaliModel->where('k.is_show = 1');

            // FILTER Status Cek (is_check)
            if ($data['filterCheck'] !== '') {
                $this->anomaliModel->where('anomali.is_check', (int)$data['filterCheck']);
            }

            // FILTER Specific Sub SLS (id_wilayah)
            if (!empty($data['filterSubSls'])) {
                $this->anomaliModel->where('anomali.id_wilayah', $data['filterSubSls']);
            }

            // Filter Level Anomali jika dipilih
            if (!empty($data['filterLevel'])) {
                $this->anomaliModel->where('k.level_anomali', $data['filterLevel']);
            }

            // 2. Filter Jenis / Kode Anomali
            if (!empty($data['filterKategori'])) {
                $this->anomaliModel->where('anomali.id_kategori_anomali', $data['filterKategori']);
            }

            // 3. Filter Flag Prioritas
            if (!empty($data['filterFlag'])) {
                $this->anomaliModel->where('k.flag_anomali', $data['filterFlag']);
            }

            // Filter Wilayah Kerja tingkat Kab/Kota (dari filter harian atau lock akun organik)
            if (!empty($data['filterWilayah'])) {
                $this->anomaliModel->like('anomali.id_wilayah', $data['filterWilayah'], 'after');
            }

            // filter menurt tanggal
            if (!empty($data['filterTglMulai'])) {
                // Memfilter dari awal hari (00:00:00) pada tanggal yang dipilih
                $this->anomaliModel->where('anomali.date_konfirmasi >=', $data['filterTglMulai'] . ' 00:00:00');
            }

            // Menyesuaikan dengan standar pengecekan role/group di aplikasi Anda
            if (session('aktif_role') === 'mitra') {
                $idUser = $currentUser->id;

                $this->anomaliModel->groupStart()
                    ->where('wt.id_ppl', $idUser)
                    ->orWhere('wt.id_pml', $idUser)
                    ->orWhere('wt.id_koseka', $idUser)
                    ->groupEnd();
            }

            $this->anomaliModel
                ->orderBy('art.kd_krt', 'ASC')
                ->orderBy('art.nm_art', 'ASC');

            if ($isExport) {
                // Ambil semua data tanpa limit halaman untuk dilempar ke Excel
                $data['listAnom'] = $this->anomaliModel->findAll();
                return view('anomali/excelKonfirFasih', $data);
            } else {
                $totalRows = $this->anomaliModel->countAllResults(false);
                $page = $this->request->getVar('page_group_assignment') ?? 1;
                $perPage = 15;
                $offset = ($page - 1) * $perPage;

                $data['listAnom'] = $this->anomaliModel->get($perPage, $offset)->getResultArray();

                // makeLinks() ini menghasilkan STRING HTML dari template 'my_pager'
                $pager = \Config\Services::pager();
                $data['pager'] = $pager->makeLinks($page, $perPage, $totalRows, 'my_pager', 0, 'group_assignment');

                // Cara native CI4 mendistribusikan custom query ke pagination bawaan model
                // $data['listAnom'] = $this->anomaliModel->paginate(15, 'group_catatan');
                // $data['pager'] = $this->anomaliModel->pager;
            }
        } catch (\Throwable $th) {
            $data['listAnom'] = [];
            $data['message'] = "Gagal memuat data catatan evaluasi: " . $th->getMessage();
        }

        return view('anomali/konfirFasih', $data);
    }

    public function rekapAnomali()
    {
        $userWilayah = auth()->user()->wilayah_kerja;

        // Filter Wilayah Kerja (1300 bisa pilih, Kab/Kota dikunci)
        if ($userWilayah !== '1300') {
            $data['filterWilayah'] = $userWilayah;
            $data['isKunciWilayah'] = true;
        } else {
            $data['filterWilayah'] = $this->request->getGet('fil-wilayah') ?? '';
            $data['isKunciWilayah'] = false;
        }

        // Ambil filter lainnya sesuai standar list() Anda
        $data['filterLevel'] = $this->request->getGet('fil-level') ?? '';
        $data['filterKategori'] = $this->request->getGet('fil-kategori') ?? '';
        $data['filterFlag'] = $this->request->getGet('fil-flag') ?? '';
        $data['filterKonfirmasi'] = $this->request->getGet('fil-konfirmasi') ?? ''; // Filter Baru
        $data['filterStatus'] = $this->request->getGet('fil-status') ?? ''; // Filter Baru

        $data['message'] = null;
        $data['title'] = 'Rekap Jawaban Anomali per Assignment';

        // Persiapan data dropdown filter dari model
        $data['listLevel'] = [['id' => '', 'nama' => "Semua Level"]];
        $data['listWilayah'] = [];
        $data['listSelKdAnom'] = [['id' => '', 'nama' => 'Semua Kode Anomali']];
        $data['listSelFlag'] = [];

        $data['listLevel'] = array_merge($data['listLevel'], $this->anomaliModel->getLevelAnomByUser() ?? []);
        $data['listWilayah'] = $this->anomaliModel->getWilayahAnomByUser() ?? [];
        $data['listSelKdAnom'] = array_merge($data['listSelKdAnom'], $this->anomaliModel->getKdAnomaliByUser() ?? []);
        $data['listSelFlag'] = array_merge($data['listSelFlag'], $this->anomaliModel->getFlagByUser() ?? []);

        $export = $this->request->getGet('export');
        $isExport = $export === 'excel';
        $isTemplate = $export === 'template';
        $isCsv = $export === 'csv';

        try {
            $builder = $this->anomaliModel->builder();

            // SELECT dengan tambahan nama PPL dan PML dari tabel master user/petugas Anda
            $builder->select('anomali.id AS id_anomali, anomali.id_wilayah, anomali.konfirmasi, anomali.is_lap, anomali.is_insert, anomali.date_konfirmasi,
                              art.id AS id_assignment_obj, art.kd_assigment, art.kd_krt,art.kd_art,art.nm_krt, art.nm_art,anomali.date_updated,
                              k.kode_anomali, k.detil_anomali, k.level_anomali, k.flag,
                              u_ppl.name as nama_ppl, u_pml.name as nama_pml') // Sesuaikan field nama di tabel user Anda (misal: 'nama' atau 'username')
                ->join('assigment art', 'art.id = anomali.id_assigment', 'left')
                ->join('kategori_anomali k', 'k.id = anomali.id_kategori_anomali', 'left')
                ->join('wilayah_tugas wt', 'wt.id_wilayah = anomali.id_wilayah AND wt.id_kegiatan = k.id_kegiatan', 'left')
                // Join mencari nama PPL dan PML
                ->join('users u_ppl', 'u_ppl.id = wt.id_ppl', 'left')
                ->join('users u_pml', 'u_pml.id = wt.id_pml', 'left');

            // === FILTER WAJIB: HANYA MENGAMBIL KEGIATAN YANG SEDANG AKTIF ===
            $builder->where('k.id_kegiatan', session()->get('aktif_kegiatan'));
            // ===============================================================

            // --- Logika Filter Baru: Isi Konfirmasi ---
            if ($data['filterKonfirmasi'] === 'terisi') {
                $builder->where('anomali.konfirmasi IS NOT NULL')
                    ->where('anomali.konfirmasi !=', '');
            } elseif ($data['filterKonfirmasi'] === 'kosong') {
                $builder->groupStart()
                    ->where('anomali.konfirmasi', null)
                    ->orWhere('anomali.konfirmasi', '')
                    ->groupEnd();
            }

            // --- Logika Filter Baru: Status Anomali (is_insert) ---
            if ($data['filterStatus'] === 'aktif') {
                $builder->where('anomali.is_insert', 1);
            } elseif ($data['filterStatus'] === 'clean') {
                $builder->where('anomali.is_insert', 0);
            }

            // Kondisi Filter Dinamis
            if (!empty($data['filterLevel'])) {
                $builder->where('k.level_anomali', $data['filterLevel']);
            }
            if (!empty($data['filterKategori'])) {
                $builder->where('k.id', $data['filterKategori']);
            }
            if (!empty($data['filterFlag'])) {
                $builder->where('k.flag', $data['filterFlag']);
            }
            if (!empty($data['filterWilayah'])) {
                $builder->like('anomali.id_wilayah', $data['filterWilayah'], 'after');
            }

            // Proteksi Jika Akun adalah Mitra Lapangan
            if (session()->get('aktif_role') === 'mitra') {
                $idUser = auth()->user()->id;
                $builder->groupStart()
                    ->where('wt.id_ppl', $idUser)
                    ->orWhere('wt.id_pml', $idUser)
                    ->groupEnd();
            }

            // Diurutkan berdasarkan objek tugas (assignment) agar rowspan bekerja sempurna di view
            $builder->orderBy('anomali.id_wilayah', 'ASC')
                ->orderBy('k.kode_anomali', 'ASC');

            $totalRows = $builder->countAllResults(false);
            $data['totalRows'] = $totalRows;
            $data['xlsxMaxRows'] = self::XLSX_MAX_ROWS;

            // Data besar selalu CSV supaya tidak ada unduhan yang gagal karena kehabisan memori.
            if ($isCsv || ($isExport && $totalRows > self::XLSX_MAX_ROWS)) {
                return $this->streamRekapCsv($builder);
            }

            if ($isExport) {
                $data['listAnom'] = $builder->get()->getResultArray();
                return view('anomali/excelRekapAnom', $data);
            } elseif ($isTemplate) {
                $data['listAnom'] = $builder->get()->getResultArray();
                return view('anomali/excelRekapTemplate', $data);
            } else {
                $page = $this->request->getVar('page_group_assignment') ?? 1;
                $perPage = 25;
                $offset = ($page - 1) * $perPage;

                $data['listAnom'] = $builder->get($perPage, $offset)->getResultArray();

                // makeLinks() ini menghasilkan STRING HTML dari template 'my_pager'
                $pager = \Config\Services::pager();
                $data['pager'] = $pager->makeLinks($page, $perPage, $totalRows, 'my_pager', 0, 'group_assignment');
            }
        } catch (\Throwable $th) {
            $data['listAnom'] = [];
            $data['message'] = "Gagal memuat rekap assignment: " . $th->getMessage();
        }
        // dd($data['listAnom']);
        return view('anomali/rekapAnom', $data);
    }

    /** Kirim rekap sebagai CSV baris per baris, tanpa menahan seluruh hasil di memori. */
    private function streamRekapCsv($builder)
    {
        $db = db_connect();
        $isMysqli = $db instanceof \CodeIgniter\Database\MySQLi\Connection;
        $resultMode = null;
        if ($isMysqli) {
            $resultMode = $db->resultMode;
            $db->resultMode = MYSQLI_USE_RESULT;
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Rekap_Anomali_Per_Assignment_' . date('Ymd_His') . '.csv"');
        header('Cache-Control: max-age=0');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8 agar Excel tidak salah baca

        fputcsv($output, [
            'Kode Wilayah', 'Kode KRT', 'Kode ART', 'Nama KRT', 'Nama Roster', 'Nama PPL', 'Nama PML',
            'Kode Anomali', 'Detil Anomali', 'Konfirmasi', 'Kondisi Lapangan', 'Status Anomali', 'Waktu Update',
        ], ';', '"', ''); // escape '' = RFC 4180, sekaligus menghindari deprecation fputcsv PHP 8.5

        $query = $builder->get();
        while ($row = $query->getUnbufferedRow('array')) {
            $values = [
                ($row['id_wilayah'] ?? '') . ' ', // spasi agar kode 16 digit tidak jadi notasi ilmiah di Excel
                $row['kd_krt'] ?? '',
                $row['kd_art'] ?? '',
                $row['nm_krt'] ?? $row['nm_nrt'] ?? '-',
                $row['nm_art'] ?? '-',
                $row['nama_ppl'] ?? '-',
                $row['nama_pml'] ?? '-',
                $row['kode_anomali'] ?? '',
                $row['detil_anomali'] ?? '',
                !empty($row['konfirmasi']) ? $row['konfirmasi'] : '[ Belum Ada Konfirmasi ]',
                ((int) ($row['is_lap'] ?? 0) === 1) ? 'Kondisi Lapangan' : 'Perbaikan Fasih',
                ((int) ($row['is_insert'] ?? 0) === 1) ? 'Anomali Aktif' : 'Anomali Clean',
                !empty($row['date_updated']) ? date('Y-m-d H:i', strtotime($row['date_updated'])) : '-',
            ];
            // Karakter tak terlihat (enter/tab/spasi berderet) diratakan supaya 1 record = 1 baris,
            // dan koma diganti titik karena Excel ber-locale koma memecah baris di koma.
            $values = array_map(
                fn($v) => is_string($v) ? str_replace(',', '.', preg_replace('/[\s\p{Cc}\x{00A0}\x{200B}\x{FEFF}]+/u', ' ', $v)) : $v,
                $values
            );
            fputcsv($output, $values, ';', '"', '');
        }
        $query->freeResult();
        fclose($output);

        if ($isMysqli) {
            $db->resultMode = $resultMode;
        }
        exit;
    }

    public function log()
    {
        $data['title'] = "Upload Konfirmasi";
        $userWilayah = auth()->user()->wilayah_kerja;

        // filter
        $data['filterLevel'] = $this->request->getGet('fil-level') ?? '';
        // data filter
        $data['listLevel'] = [
            [
                'id' => '',
                'nama' => "Semua Anomali",
            ],
        ];
        $listSelLevel = $this->anomaliModel->getLevelAnomByUser() ?? [];
        $data['listLevel'] = array_merge($data['listLevel'], $listSelLevel ?? []);

        $data['logs'] = [];

        $datalog = $this->logModel->select('log_upload.*,idn.secret AS email')
            ->join('auth_identities idn', 'id_user = idn.user_id')
            ->where('id_kegiatan', session()->get('aktif_kegiatan'))
            ->where('jenis', 'konfirmasi')
            ->orderBy('created_at', 'DESC');

        if ($data['filterLevel'] != '') {
            $datalog->where('log_upload.wilayah', $data['filterLevel']);
        }
        if ($userWilayah !== '1300') {
            $datalog->where('wilayah', $userWilayah);
        }

        $data['logs'] = $datalog->findAll();


        return view('anomali/logUploadKonfirmasi', $data);
    }

    public function store()
    {
        // dd('ini dijalankan');
        $file = $this->request->getFile('file_anomali');

        if ($file->isValid() && !$file->hasMoved()) {
            // 1. Simpan file ke folder writable/uploads
            $oldName = $file->getName();
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);
            $idKegiatan = session()->get('aktif_kegiatan');
            $isRT = session()->get('is_rt');
            $wilayah = auth()->user()->wilayah_kerja;

            // 2. Buat catatan awal di tabel upload_logs (status: pending)
            $logId = $this->logModel->insert([
                'nama_file' => $newName,
                'nama_file_awal' => $oldName,
                'status'    => 'pending',
                'id_user'   => auth()->id(), // Siapa yang upload
                'id_kegiatan' => session()->get('aktif_kegiatan'),
                'jenis' => 'konfirmasi',
                'wilayah' => auth()->user()->wilayah_kerja,
            ]);

            // 3. PANGGIL COMMAND DI BACKGROUND
            // Kita kirimkan Nama File dan ID Log sebagai parameter
            // Tanda '&' di akhir perintah adalah kunci agar berjalan di background
            // $command = "php " . FCPATH . "../spark proses:wilayah " . $newName . " " . $logId . " > /dev/null 2>&1 &"; //command linux
            // $command = "start /B php " . FCPATH . "../spark proses:anomali " . $newName . " " . $logId . " " . $idKegiatan .  " " . $levelAnom; //command windows
            // $command = "start /B php " . FCPATH . "../spark proses:anomali " . $newName . " " . $logId . " " . $idKegiatan . " " . $levelAnom . " > NUL 2> NUL";
            // shell_exec($command);
            $command = 'cmd /C "start /B php ' . FCPATH . '../spark proses:konfirmasi ' . $newName . ' ' . $logId . ' ' . $wilayah . ' > NUL 2>&1"';
            // 2. Gunakan blok try-catch untuk menangkap jika fungsi dilarang
            try {
                if (function_exists('popen')) {
                    \pclose(\popen($command, "r"));
                } elseif (function_exists('shell_exec')) {
                    \shell_exec($command);
                } else {
                    // Catat di log jika semua fungsi eksekusi mati
                    log_message('error', 'Semua fungsi eksekusi shell (popen, shell_exec) dinonaktifkan di server.');

                    // buat agar pesan akan di proses secara berkala
                    $this->logModel->update($logId, [
                        'status' => 'pending',
                        'error_details' => json_encode([['baris' => '-', 'data' => 'Sistem', 'messages' => 'File akan di proses secara berkala sesuai antrian']])
                    ]);
                }
            } catch (\Exception $e) {
                log_message('error', $e->getMessage());
            }

            return redirect()->to('/anomali/log')->with('message', 'Upload berhasil! Sistem sedang memproses data di latar belakang.');
        }
    }

    public function logDetil($id)
    {
        $log = $this->logModel->find($id);
        $errors = json_decode($log['error_details'], true);
        // dd($errors);
        $data['errors'] = $errors;

        if (empty($errors)) {
            return '
        <div class="text-center p-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-muted icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
            <p class="text-secondary">Tidak ada rincian kesalahan untuk ID ini atau proses berhasil 100%.</p>
        </div>';
        }

        // Susun Tabel HTML dengan format Tabler
        $html = '<div class="table-responsive">
                <table class="table table-vcenter card-table table-striped">
                    <thead>
                        <tr>
                            <th class="w-1">Baris</th>
                            <th>Nama/Data</th>
                            <th>Keterangan Error</th>
                        </tr>
                    </thead>
                    <tbody>';

        // dd($errors);
        foreach ($errors as $err) {
            $pesanTampil = '';
            if (is_array($err['messages'])) {
                $pesanTampil = implode(', ', $err['messages']);
            } else {
                $pesanTampil = $err['messages'];
            }
            $html .= '<tr>
                    <td><span class="badge bg-red-lt">' . $err['baris'] . '</span></td>
                    <td class="small fw-bold text-uppercase">' . $err['data'] . '</td>
                    <td class="text-danger small">' . $pesanTampil . '</td>
                  </tr>';
        }

        $html .= '    </tbody>
                </table>
            </div>';

        return view('log_upload/log_comp_error', $data);
    }

    public function toggleIsLap()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $idAnomali = $this->request->getPost('id_anomali');

        if (empty($idAnomali)) {
            return $this->response->setJSON(['success' => false, 'message' => 'ID Anomali tidak ditemukan']);
        }

        // Ambil data anomali saat ini
        $anomali = $this->anomaliModel->find($idAnomali);
        if (!$anomali) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        // Toggle nilai: jika 1 jadi 0, jika 0 jadi 1
        $newIsLap = ((int)$anomali['is_lap'] === 1) ? 0 : 1;
        $now = date('Y-m-d H:i:s');

        // Update is_lap dan date_konfirmasi
        $updated = $this->anomaliModel->update($idAnomali, [
            'is_lap'          => $newIsLap,
            'date_konfirmasi' => $now,
            'date_updated'    => $now
        ]);

        if ($updated) {
            // Set flashdata sukses untuk ditampilkan setelah reload
            $label = ($newIsLap === 1) ? 'Kondisi Lapangan (1)' : 'Bukan Kondisi Lapangan (0)';
            session()->setFlashdata('success', "Status berhasil diubah menjadi <strong>{$label}</strong> dan waktu konfirmasi telah diperbarui.");

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status berhasil diperbarui'
            ]);
        }

        session()->setFlashdata('error', 'Gagal memperbarui status kondisi lapangan.');
        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui data']);
    }

    public function toggleCheck()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $idAnomali = $this->request->getPost('id_anomali');
        $anomali   = $this->anomaliModel->find($idAnomali);

        if (!$anomali) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        // Balik nilai is_check (0 jadi 1, 1 jadi 0)
        $currentCheck = (int)($anomali['is_check'] ?? 0);
        $newCheck     = ($currentCheck === 1) ? 0 : 1;

        // Lakukan update secara langsung
        $updated = $this->anomaliModel->update($idAnomali, [
            'is_check' => $newCheck,
            // Jika tabel ada kolom date_updated, uncomment baris di bawah:
            // 'date_updated' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON([
            'success'  => (bool)$updated,
            'is_check' => $newCheck,
            'message'  => 'Status cek berhasil diperbarui'
        ]);
    }

    public function getChat()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $idAnomali = $this->request->getGet('id_anomali');
        $anomali   = $this->anomaliModel->find($idAnomali);

        if (!$anomali) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        $chatData = !empty($anomali['chat']) ? json_decode($anomali['chat'], true) : [];

        return $this->response->setJSON([
            'success'    => true,
            'chat'       => $chatData ?? [],
            'user_email' => auth()->user()->email ?? 'user@bps.go.id'
        ]);
    }

    public function sendChat()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $idAnomali = $this->request->getPost('id_anomali');
        $pesan     = trim((string)$this->request->getPost('pesan'));
        $userEmail = auth()->user()->email ?? 'unknown@bps.go.id';

        if (empty($idAnomali) || empty($pesan)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesan tidak boleh kosong']);
        }

        // Validasi Regex: Hanya Huruf, Angka, Spasi, Titik (.), Koma (,), dan Tanda Tanya (?)
        if (!preg_match('/^[a-zA-Z0-9\s.,?]+$/', $pesan)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesan hanya boleh berisi huruf, angka, titik, koma, dan tanda tanya.'
            ]);
        }

        $anomali = $this->anomaliModel->find($idAnomali);
        if (!$anomali) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        $existingChat = !empty($anomali['chat']) ? json_decode($anomali['chat'], true) : [];
        if (!is_array($existingChat)) {
            $existingChat = [];
        }

        // Append percakapan baru
        $existingChat[] = [
            'email' => $userEmail,
            'pesan' => $pesan,
            'waktu' => date('Y-m-d H:i:s')
        ];

        $updated = $this->anomaliModel->update($idAnomali, [
            'chat'         => json_encode($existingChat),
            'date_updated' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON([
            'success' => (bool)$updated,
            'chat'    => $existingChat,
            'message' => $updated ? 'Pesan terkirim' : 'Gagal menyimpan pesan'
        ]);
    }

    /**
     * Menampilkan daftar anomali yang belum dicek dan memiliki percakapan/chat
     */
    public function pesanList()
    {
        $userWilayah = auth()->user()->wilayah_kerja;
        $aktifKegiatan = session()->get('aktif_kegiatan');
        $currentUser = auth()->user();


        // Aturan Hak Akses Wilayah (Jika 1300 bebas pilih, jika kab/kota kunci ke wilayahnya)
        if ($userWilayah !== '1300') {
            $data['filterWilayah'] = $userWilayah;
            $data['isKunciWilayah'] = true;
        } else {
            $data['filterWilayah'] = $this->request->getGet('fil-wilayah') ?? '';
            $data['isKunciWilayah'] = false;
        }

        $data['filterLevel'] = $this->request->getGet('fil-level') ?? '';
        $data['filterKategori'] = $this->request->getGet('fil-kategori') ?? '';
        $data['filterFlag'] = $this->request->getGet('fil-flag') ?? '';
        $data['filterStatus'] = $this->request->getGet('fil-stat') ?? 1;
        $data['message'] = null;
        $data['title'] = 'Chat Diskusi Anomali';
        $data['filterTglMulai'] = $this->request->getGet('fil-tgl-mulai') ?? '';
        $filterIsLap = $this->request->getGet('fil-lap');
        $data['filterIsLap'] = ($filterIsLap !== null && $filterIsLap !== '') ? (string)$filterIsLap : '';
        // $data['filterCheck'] = $this->request->getGet('fil-check') ?? '';
        $data['filterSubSls'] = $this->request->getGet('fil-subsls') ?? '';

        // Setup Dropdown Filter sesuai standar fungsi list() Anda
        $data['listLevel'] = [
            ['id' => '', 'nama' => "Semua Level Anomali"]
        ];
        $data['listWilayah'] = [];
        $data['listSelKdAnom'] = [['id' => '', 'nama' => "Semua Jenis Anomali"]];
        $data['listSelFlag']   = [['value' => '', 'nama' => "Semua Flag"]];

        $listSelKdAnom = $this->anomaliModel->getKdAnomaliByUser() ?? [];
        $listSelFlag = $this->anomaliModel->getFlagByUser() ?? [];
        $listSelLevel = $this->anomaliModel->getLevelAnomByUser() ?? [];
        $listSelWilayah = $this->anomaliModel->getWilayahAnomByUser() ?? [];

        $data['listSelKdAnom'] = array_merge($data['listSelKdAnom'], $listSelKdAnom ?? []);
        $data['listSelFlag'] = array_merge($data['listSelFlag'], $listSelFlag ?? []);
        $data['listLevel'] = array_merge($data['listLevel'], $listSelLevel ?? []);
        $data['listWilayah'] = $listSelWilayah;

        // AMBIL DATA OPTION UNTUK FILTER SUB SLS (wilayah_tugas JOIN wilayah)
        $db = \Config\Database::connect();
        $builderWt = $db->table('wilayah_tugas wt')
            ->select('wt.id_wilayah, w.nm_sls')
            ->join('wilayah w', 'w.id = wt.id_wilayah', 'inner')
            ->where('wt.id_kegiatan', $aktifKegiatan);

        if (session('aktif_role') === 'mitra') {
            $idUser = $currentUser->id;
            $builderWt->groupStart()
                ->where('wt.id_ppl', $idUser)
                ->orWhere('wt.id_pml', $idUser)
                ->orWhere('wt.id_koseka', $idUser)
                ->groupEnd();
        }

        $data['listSubSls'] = $builderWt->orderBy('wt.id_wilayah', 'ASC')->get()->getResultArray();

        // Cek apakah request untuk download Excel
        $isExport = $this->request->getGet('export') === 'excel';

        try {
            // Menggunakan cara aman: Panggil builder langsung dari instance model
            $this->anomaliModel->select('anomali.id AS id_anomali, anomali.id_wilayah, anomali.konfirmasi, anomali.date_konfirmasi, anomali.is_lap,
                                     anomali.is_check,anomali.chat,
                                     art.kd_assigment, art.nm_krt, art.nm_art, art.nm_nrt, art.kd_krt as kd_krt,
                                     k.kode_anomali, k.detil_anomali, k.level_anomali, k.flag,anomali.isi_fasih,
                                     u_ppl.name as nm_ppl, u_pml.name as nm_pml,
                                     w.nm_sls as nm_sls')
                ->join('assigment art', 'art.id = anomali.id_assigment', 'left')
                ->join('kategori_anomali k', 'k.id = anomali.id_kategori_anomali', 'left')
                ->join('wilayah_tugas wt', 'wt.id_wilayah = anomali.id_wilayah AND wt.id_kegiatan = k.id_kegiatan', 'left')
                ->join('users u_ppl', 'u_ppl.id = wt.id_ppl', 'left')
                ->join('users u_pml', 'u_pml.id = wt.id_pml', 'left')
                ->join('wilayah w', 'anomali.id_wilayah = w.id');

            // LOGIKA UTAMA EVALUASI:
            // Konfirmasi terisi, is_lap = 0, tetapi masih muncul di update terbaru (is_insert = 1)
            $this->anomaliModel
                ->where('LENGTH (anomali.konfirmasi) > 0')
                // ->where('anomali.konfirmasi IS NOT NULL')
                // ->where('anomali.konfirmasi !=', '')
                // ->where('anomali.is_lap', 0)
                ->where('anomali.is_insert', 1)
                ->where('k.is_show', 1)
                ->where('k.id_kegiatan', session()->get('aktif_kegiatan'));

            if ($data['filterIsLap'] !== '') {
                $this->anomaliModel->where('anomali.is_lap', (int)$data['filterIsLap']);
            }

            // filter hanya yg aktif
            // $this->anomaliModel->where('k.is_show = 1');

            // FILTER Status Cek (is_check)
            $this->anomaliModel
                ->where('anomali.is_check', 0)
                ->where('anomali.chat IS NOT NULL')
                ->where('anomali.chat !=', '')
                ->where('anomali.chat !=', '[]');

            // FILTER Specific Sub SLS (id_wilayah)
            if (!empty($data['filterSubSls'])) {
                $this->anomaliModel->where('anomali.id_wilayah', $data['filterSubSls']);
            }

            // Filter Level Anomali jika dipilih
            if (!empty($data['filterLevel'])) {
                $this->anomaliModel->where('k.level_anomali', $data['filterLevel']);
            }

            // 2. Filter Jenis / Kode Anomali
            if (!empty($data['filterKategori'])) {
                $this->anomaliModel->where('anomali.id_kategori_anomali', $data['filterKategori']);
            }

            // 3. Filter Flag Prioritas
            if (!empty($data['filterFlag'])) {
                $this->anomaliModel->where('k.flag_anomali', $data['filterFlag']);
            }

            // Filter Wilayah Kerja tingkat Kab/Kota (dari filter harian atau lock akun organik)
            if (!empty($data['filterWilayah'])) {
                $this->anomaliModel->like('anomali.id_wilayah', $data['filterWilayah'], 'after');
            }

            // Menyesuaikan dengan standar pengecekan role/group di aplikasi Anda
            if (session('aktif_role') === 'mitra') {
                $idUser = $currentUser->id;

                $this->anomaliModel->groupStart()
                    ->where('wt.id_ppl', $idUser)
                    ->orWhere('wt.id_pml', $idUser)
                    ->orWhere('wt.id_koseka', $idUser)
                    ->groupEnd();
            }

            $this->anomaliModel
                ->orderBy('art.kd_krt', 'ASC')
                ->orderBy('art.nm_art', 'ASC');

            if ($isExport) {
                // Ambil semua data tanpa limit halaman untuk dilempar ke Excel
                $allData = $this->anomaliModel->findAll();

                // Sort array berdasarkan chat terbaru (Descending)
                usort($allData, function ($a, $b) {
                    $chatA = !empty($a['chat']) ? json_decode($a['chat'], true) : [];
                    $chatB = !empty($b['chat']) ? json_decode($b['chat'], true) : [];

                    $lastChatA = (is_array($chatA) && !empty($chatA)) ? (end($chatA)['waktu'] ?? '') : '';
                    $lastChatB = (is_array($chatB) && !empty($chatB)) ? (end($chatB)['waktu'] ?? '') : '';

                    return strcmp($lastChatB, $lastChatA);
                });

                $data['listAnom'] = $allData;
                return view('anomali/excelKonfirFasih', $data);
            } else {
                // 1. Ambil SEMUA data hasil query filter (tanpa limit get)
                $allData = $this->anomaliModel->findAll();
                $totalRows = count($allData);

                // 2. Lakukan Sorting Array di Controller (Chat Terbaru ke Terlama)
                usort($allData, function ($a, $b) {
                    $chatA = !empty($a['chat']) ? json_decode($a['chat'], true) : [];
                    $chatB = !empty($b['chat']) ? json_decode($b['chat'], true) : [];

                    $lastChatA = (is_array($chatA) && !empty($chatA)) ? (end($chatA)['waktu'] ?? '') : '';
                    $lastChatB = (is_array($chatB) && !empty($chatB)) ? (end($chatB)['waktu'] ?? '') : '';

                    return strcmp($lastChatB, $lastChatA); // Descending (Terbaru di atas)
                });

                // 3. Paginasi Manual (Slice Array sesuai Halaman Aktif)
                $page    = (int) ($this->request->getVar('page_group_assignment') ?? 1);
                $perPage = 15;
                $offset  = ($page - 1) * $perPage;

                // Ambil 15 data sesuai halaman setelah di-sort
                $data['listAnom'] = array_slice($allData, $offset, $perPage);

                // 4. Generate Pager
                $pager = \Config\Services::pager();
                $data['pager'] = $pager->makeLinks($page, $perPage, $totalRows, 'my_pager', 0, 'group_assignment');
            }
        } catch (\Throwable $th) {
            $data['listAnom'] = [];
            $data['message'] = "Gagal memuat data catatan evaluasi: " . $th->getMessage();
        }

        return view('anomali/pesanList', $data);
    }

    // ===================== Konfirmasi Anomali Desktop (baru, additive) =====================

    private function desktopScope(): array
    {
        $role = (string) session('aktif_role');
        $user = auth()->user();
        $wilayahKerja = (string) ($user->wilayah_kerja ?? '');
        if ($role === 'mitra') {
            return ['mode' => 'mitra', 'kab' => null, 'user_id' => (int) $user->id];
        }
        // superadmin / admin-prov (pola existing: 1300) => semua wilayah
        if ($role === 'superadmin' || $wilayahKerja === '1300' || $wilayahKerja === '') {
            return ['mode' => 'all', 'kab' => null, 'user_id' => (int) $user->id];
        }
        // admin/operator kab-kota
        return ['mode' => 'kab', 'kab' => $wilayahKerja, 'user_id' => (int) $user->id];
    }

    public function desktop()
    {
        $data['title'] = 'Konfirmasi Anomali Desktop';
        $idKegiatan = (int) session('aktif_kegiatan');
        $data['namaKegiatan'] = (string) (session('nama_kegiatan') ?? '');
        $scope = $this->desktopScope();
        $data['scopeMode'] = $scope['mode'];

        $data['filterKategori'] = $this->request->getGet('id_kategori') ?? '';
        $data['filterStatusKonfirmasi'] = $this->request->getGet('status_konfirmasi') ?? 'belum';
        $data['filterStatusData'] = $this->request->getGet('status_data') ?? '1';
        $data['filterWilayah'] = $this->request->getGet('wilayah') ?? '';
        $data['filterQ'] = $this->request->getGet('q') ?? '';

        $data['listKategori'] = $this->anomaliModel->getKdAnomaliByUser() ?? [];
        // opsi wilayah (kabupaten) sesuai scope
        try {
            $db = \Config\Database::connect();
            if ($scope['mode'] === 'mitra') {
                $data['listWilayah'] = $db->table('wilayah_tugas wt')
                    ->select('LEFT(wt.id_wilayah,4) as id, w.nm_kab as nama')
                    ->join('wilayah w', 'w.id = wt.id_wilayah', 'left')
                    ->where('wt.id_kegiatan', $idKegiatan)
                    ->groupStart()->where('wt.id_ppl', $scope['user_id'])->orWhere('wt.id_pml', $scope['user_id'])->orWhere('wt.id_koseka', $scope['user_id'])->groupEnd()
                    ->groupBy('LEFT(wt.id_wilayah,4), w.nm_kab')->orderBy('w.nm_kab', 'ASC')->get()->getResultArray();
            } else {
                $wb = $db->table('wilayah')->select('LEFT(id,4) as id, nm_kab as nama')->where('kd_kab !=', '')->groupBy('LEFT(id,4), nm_kab')->orderBy('nm_kab', 'ASC');
                if ($scope['mode'] === 'kab' && $scope['kab']) $wb->where('LEFT(id,4)', $scope['kab']);
                $data['listWilayah'] = $wb->get()->getResultArray();
            }
        } catch (\Throwable $e) {
            $data['listWilayah'] = [];
        }

        return view('anomali/desktop', $data);
    }

    public function desktopData()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $scope = $this->desktopScope();
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $limit = 20;
        $f = [
            'id_kegiatan' => $idKegiatan,
            'mode' => $scope['mode'],
            'kab' => $scope['kab'],
            'user_id' => $scope['user_id'],
            'status_konfirmasi' => (string) ($this->request->getGet('status_konfirmasi') ?? 'belum'),
            'status_data' => $this->request->getGet('status_data') ?? '1',
            'id_kategori' => $this->request->getGet('id_kategori') ?? '',
            'wilayah' => $this->request->getGet('wilayah') ?? '',
            'q' => $this->request->getGet('q') ?? '',
            'limit' => $limit,
            'offset' => ($page - 1) * $limit,
        ];
        $res = $this->anomaliModel->getDesktopList($f);
        return $this->response->setJSON([
            'status' => 'ok',
            'rows' => $res['rows'],
            'total' => $res['total'],
            'page' => $page,
            'limit' => $limit,
        ]);
    }

    public function desktopDetail($idAssigment = null)
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idAssigment = (int) ($idAssigment ?? $this->request->getGet('id_assigment') ?? 0);
        $idKategori = $this->request->getGet('id_kategori');
        $idKategori = ($idKategori === '' || $idKategori === null) ? null : (int) $idKategori;
        if ($idAssigment <= 0) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'ID assignment tidak valid.']);

        $scope = $this->desktopScope();
        $data = $this->anomaliModel->getDesktopDetail($idKegiatan, $idAssigment, $idKategori, $scope['mode'], $scope['kab'], $scope['user_id']);
        if (! $data) return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Assignment tidak ditemukan / tidak berhak akses.']);

        return $this->response->setJSON(['status' => 'ok'] + $data);
    }

    public function desktopSimpan()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $scope = $this->desktopScope();
        $idAssigment = (int) ($this->request->getPost('id_assigment') ?? $this->request->getJSON(true)['id_assigment'] ?? 0);
        $items = $this->request->getPost('items');
        if ($items === null) {
            $json = $this->request->getJSON(true);
            $items = $json['items'] ?? null;
        }
        if ($idAssigment <= 0 || ! is_array($items) || count($items) === 0) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Data simpan tidak valid.', 'csrf' => csrf_hash()]);
        }

        // validasi akses assignment
        $detail = $this->anomaliModel->getDesktopDetail($idKegiatan, $idAssigment, null, $scope['mode'], $scope['kab'], $scope['user_id']);
        if (! $detail) return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Assignment tidak ditemukan / tidak berhak akses.', 'csrf' => csrf_hash()]);

        $allowed = [];
        foreach ($detail['anomali'] as $a) $allowed[(int) $a['id']] = true;

        $now = date('Y-m-d H:i:s');
        $updates = [];
        foreach ($items as $it) {
            $id = (int) ($it['id'] ?? 0);
            $konfirmasi = trim((string) ($it['konfirmasi'] ?? ''));
            $isLap = (int) ($it['is_lap'] ?? 0) ? 1 : 0;
            if ($id <= 0 || ! isset($allowed[$id])) continue; // skip yang tidak berhak/tdk termasuk assignment
            if ($konfirmasi === '' || strlen($konfirmasi) < 5) {
                return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Konfirmasi minimal 5 karakter untuk anomali yang disimpan.', 'csrf' => csrf_hash()]);
            }
            // sanitize ringan konsisten existing
            if (! preg_match('/^[A-Za-z0-9~!#\$%&\*\-_+=\|:\., \/\n\r()]+$/u', $konfirmasi)) {
                return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Konfirmasi mengandung karakter tidak diizinkan.', 'csrf' => csrf_hash()]);
            }
            $updates[] = ['id' => $id, 'konfirmasi' => $konfirmasi, 'is_lap' => $isLap, 'date_konfirmasi' => $now];
        }
        if (empty($updates)) return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Tidak ada anomali valid untuk disimpan.']);

        $db = \Config\Database::connect();
        $db->transStart();
        foreach ($updates as $u) {
            $db->table('anomali')->where('id', $u['id'])->update([
                'konfirmasi' => $u['konfirmasi'],
                'is_lap' => $u['is_lap'],
                'date_konfirmasi' => $u['date_konfirmasi'],
            ]);
        }
        $db->transComplete();
        if (! $db->transStatus()) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan konfirmasi.', 'csrf' => csrf_hash()]);
        }
        return $this->response->setJSON(['status' => 'ok', 'message' => 'Konfirmasi berhasil disimpan.', 'updated_count' => count($updates), 'csrf' => csrf_hash()]);
    }
}
