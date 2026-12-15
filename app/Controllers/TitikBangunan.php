<?php

namespace App\Controllers;

use App\Models\TitikBangunanKegiatanModel;
use CodeIgniter\Shield\Entities\User;
use Config\Database;

class TitikBangunan extends BaseController
{
    private TitikBangunanKegiatanModel $model;
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->model = new TitikBangunanKegiatanModel();
        $this->db    = Database::connect();
    }

    public function index()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->model->bolehLihat($idKegiatan, $idUser)) {
            return redirect()->to(base_url('access-denied'));
        }

        helper('csrf');

        // Nama kegiatan: dari sesi Kegiatan.php atau KegiatanCell; fallback query.
        $namaKegiatan = trim((string) session('nama_kegiatan'));
        if ($namaKegiatan === '' && $idKegiatan > 0) {
            $row = $this->db->table('kegiatan')
                ->select('nama_kegiatan')
                ->where('id', $idKegiatan)
                ->get()->getRowArray();
            if ($row) {
                $namaKegiatan = (string) ($row['nama_kegiatan'] ?? '');
            }
        }

        return view('titikBangunan/index', [
            'title'        => 'Titik Bangunan per Kegiatan',
            'kegiatan'     => $idKegiatan,
            'namaKegiatan' => $namaKegiatan,
            'bolehKelola'  => $this->model->bolehKelola($idKegiatan, $idUser),
            'bolehEkspor'  => $this->model->bolehEkspor(),
            'listWilayah'  => $this->listWilayah($idKegiatan, $idUser),
            'namaUser'     => auth()->user() instanceof User ? (string) auth()->user()->name : 'Pengguna',
            'csrfToken'    => csrf_token(),
            'csrfHeader'   => csrf_header(),
        ]);
    }

    /** GET /titik-bangunan/points?id_wilayah=... — JSON list untuk map/polling. */
    public function points()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->model->bolehLihat($idKegiatan, $idUser)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Akses ditolak.',
            ]);
        }

        $idWilayah = trim((string) ($this->request->getGet('id_wilayah') ?? ''));
        if ($idWilayah === '') {
            return $this->response->setJSON(['success' => true, 'data' => []]);
        }

        $role = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin', 'operator'], true)
            && ! $this->model->bolehLihatWilayah($idKegiatan, $idUser, $idWilayah)
        ) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Wilayah bukan tugas Anda.',
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $this->model->listByWilayah($idKegiatan, $idWilayah),
        ]);
    }

    public function boundary()
    {
        $idWilayah = trim((string) ($this->request->getGet('id_wilayah') ?? ''));
        if ($idWilayah === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Parameter id_wilayah wajib diisi.',
            ]);
        }

        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();
        $role       = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin', 'operator'], true)
            && ! $this->model->bolehLihatWilayah($idKegiatan, $idUser, $idWilayah)
        ) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Wilayah bukan tugas Anda.',
            ]);
        }

        $row = $this->db->table('wilayah_geojson')
            ->select('idsubsls, geojson')
            ->where('idsubsls', $idWilayah)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Batas wilayah belum tersedia untuk sub SLS ini.',
            ]);
        }

        $geojson = json_decode((string) $row['geojson'], true);
        return $this->response->setJSON([
            'success' => true,
            'geojson' => is_array($geojson) ? $geojson : null,
        ]);
    }

    /** POST /titik-bangunan/store — tambah titik bangunan. */
    public function store()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->model->bolehKelola($idKegiatan, $idUser)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Hanya PPL yang ditugaskan boleh menambah titik.',
            ]);
        }

        $idWilayah   = trim((string) ($this->request->getPost('id_wilayah') ?? ''));
        $noBangunan  = trim((string) ($this->request->getPost('no_bangunan') ?? ''));
        $namaKrt     = trim((string) ($this->request->getPost('nama_krt') ?? ''));
        $lat         = (float)  ($this->request->getPost('latitude') ?? 0);
        $lng         = (float)  ($this->request->getPost('longitude') ?? 0);
        $sumber      = trim((string) ($this->request->getPost('sumber_koordinat') ?? 'manual'));

        if (! $this->model->bolehKelolaWilayah($idKegiatan, $idUser, $idWilayah)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Wilayah ini bukan tugas PPL Anda pada kegiatan aktif.',
            ]);
        }

        if ($noBangunan === '' || strlen($noBangunan) > 20) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nomor bangunan wajib dan maksimal 20 karakter.',
            ]);
        }

        if ($namaKrt === '' || strlen($namaKrt) > 255) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nama KRT wajib dan maksimal 255 karakter.',
            ]);
        }

        if (! $this->model->sumberValid($sumber)) {
            $sumber = 'manual';
        }

        if (! $this->model->koordinatValid($lat, $lng)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Koordinat tidak valid (rentang latitude -90..90, longitude -180..180, bukan 0,0).',
            ]);
        }

        $data = [
            'id_kegiatan'      => $idKegiatan,
            'id_wilayah'       => $idWilayah,
            'no_bangunan'      => $noBangunan,
            'nama_krt'         => $namaKrt,
            'latitude'         => $lat,
            'longitude'        => $lng,
            'sumber_koordinat' => $sumber,
            'id_pembuat'       => $idUser,
        ];

        $id = $this->model->insert($data, true);

        if ($id === false) {
            $err = $this->model->db()->error();
            if (isset($err['code']) && (int) $err['code'] === 1062) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Nomor bangunan sudah dipakai untuk wilayah + kegiatan ini.',
                ]);
            }
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . ($err['message'] ?? 'unknown'),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'id'      => (int) $id,
            'data'    => $this->model->find((int) $id),
        ]);
    }

    /** POST /titik-bangunan/update/{id} — edit/geser titik. */
    public function update($id)
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->model->bolehKelola($idKegiatan, $idUser)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Hanya PPL yang ditugaskan boleh mengubah titik.',
            ]);
        }

        $row = $this->model->findScoped((int) $id, $idKegiatan);
        if ($row === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Titik tidak ditemukan pada kegiatan aktif.',
            ]);
        }

        if (! $this->model->bolehKelolaWilayah($idKegiatan, $idUser, (string) $row['id_wilayah'])) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Titik ini bukan di wilayah tugas PPL Anda.',
            ]);
        }

        $noBangunan = trim((string) ($this->request->getPost('no_bangunan') ?? ''));
        $namaKrt    = trim((string) ($this->request->getPost('nama_krt') ?? ''));
        $lat        = $this->request->getPost('latitude');
        $lng        = $this->request->getPost('longitude');
        $sumber     = trim((string) ($this->request->getPost('sumber_koordinat') ?? ''));

        $update = ['id_pengubah' => $idUser];

        if ($noBangunan !== '') {
            if (strlen($noBangunan) > 20) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Nomor bangunan maksimal 20 karakter.',
                ]);
            }
            $update['no_bangunan'] = $noBangunan;
        }

        if ($namaKrt !== '') {
            if (strlen($namaKrt) > 255) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Nama KRT maksimal 255 karakter.',
                ]);
            }
            $update['nama_krt'] = $namaKrt;
        }

        if ($lat !== null && $lng !== null) {
            $latF = (float) $lat;
            $lngF = (float) $lng;
            if (! $this->model->koordinatValid($latF, $lngF)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Koordinat tidak valid.',
                ]);
            }
            $update['latitude']   = $latF;
            $update['longitude']  = $lngF;
            $update['sumber_koordinat'] = ($sumber !== '' && $this->model->sumberValid($sumber)) ? $sumber : 'geser';
        }

        $ok = $this->model->update((int) $id, $update);
        if ($ok === false) {
            $err = $this->model->db()->error();
            if (isset($err['code']) && (int) $err['code'] === 1062) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Nomor bangunan sudah dipakai untuk wilayah + kegiatan ini.',
                ]);
            }
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan perubahan: ' . ($err['message'] ?? 'unknown'),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $this->model->find((int) $id),
        ]);
    }

    /** POST /titik-bangunan/delete/{id} — hapus titik. */
    public function delete($id)
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->model->bolehKelola($idKegiatan, $idUser)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Hanya PPL yang ditugaskan boleh menghapus titik.',
            ]);
        }

        $row = $this->model->findScoped((int) $id, $idKegiatan);
        if ($row === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Titik tidak ditemukan pada kegiatan aktif.',
            ]);
        }

        if (! $this->model->bolehKelolaWilayah($idKegiatan, $idUser, (string) $row['id_wilayah'])) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Titik ini bukan di wilayah tugas PPL Anda.',
            ]);
        }

        $this->model->delete((int) $id);

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Daftar sub SLS yang boleh dikelola/lihat pada kegiatan aktif.
     * Mitra -> hanya wilayah dengan penugasan (PPL kelola; PML/Koseka pantau).
     * Organik/admin -> semua sub SLS.
     */
    private function listWilayah(int $idKegiatan, int $idUser): array
    {
        $role = (string) session('aktif_role');

        $builder = $this->db->table('wilayah_tugas wt')
            ->select('wt.id_wilayah, w.nm_sls, w.kd_subsls, w.kd_sls, w.kd_des, w.nm_des, w.kd_kec, w.nm_kec, w.kd_kab, w.nm_kab')
            ->join('wilayah w', 'w.id = wt.id_wilayah', 'left')
            ->where('wt.id_kegiatan', $idKegiatan)
            ->distinct()
            ->orderBy('wt.id_wilayah', 'ASC');

        if (! in_array($role, ['superadmin', 'admin', 'operator'], true)) {
            $builder->groupStart()
                ->where('wt.id_ppl', $idUser)
                ->orWhere('wt.id_pml', $idUser)
                ->orWhere('wt.id_koseka', $idUser)
            ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    /** GET /titik-bangunan/export-csv?id_wilayah=... — unduh CSV untuk QGIS. */
    public function exportCsv()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        if (! $this->model->bolehEkspor()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Hanya organik yang boleh mengunduh CSV.',
            ]);
        }
        if ($idKegiatan <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Tidak ada kegiatan aktif.',
            ]);
        }

        $idsubsls = trim((string) ($this->request->getGet('id_wilayah') ?? ''));
        $rows = $this->model->findExportRows($idKegiatan, $idsubsls !== '' ? $idsubsls : null);

        $headers = [
            'id_kegiatan','id_wilayah','kd_kab','kd_kec','kd_des','kd_sls','kd_subsls','nm_sls',
            'no_bangunan','nama_krt','latitude','longitude','sumber_koordinat',
            'id_pembuat','id_pengubah','date_created','date_updated',
        ];

        $fname = 'titik-bangunan-keg' . $idKegiatan
                . ($idsubsls !== '' ? '-' . $idsubsls : '')
                . '-' . date('Ymd-His') . '.csv';

        $this->response->setHeader('Content-Type', 'text/csv; charset=utf-8');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $fname . '"');
        $this->response->setHeader('X-Kegiatan', (string) $idKegiatan);

        $fp = fopen('php://temp', 'r+b');
        // BOM UTF-8 agar Excel auto-detect UTF-8
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, $headers, ',', '"', '\\');
        foreach ($rows as $r) {
            $line = [];
            foreach ($headers as $h) {
                $line[] = $r[$h] ?? '';
            }
            fputcsv($fp, $line, ',', '"', '\\');
        }
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return $this->response->setBody($csv);
    }

    /** GET /titik-bangunan/export-geojson?id_wilayah=... — unduh GeoJSON untuk QGIS. */
    public function exportGeojson()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        if (! $this->model->bolehEkspor()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Hanya organik yang boleh mengunduh GeoJSON.',
            ]);
        }
        if ($idKegiatan <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Tidak ada kegiatan aktif.',
            ]);
        }

        $idsubsls = trim((string) ($this->request->getGet('id_wilayah') ?? ''));
        $rows = $this->model->findExportRows($idKegiatan, $idsubsls !== '' ? $idsubsls : null);

        $features = [];
        foreach ($rows as $r) {
            $lng = isset($r['longitude'])  ? (float) $r['longitude']  : null;
            $lat = isset($r['latitude'])   ? (float) $r['latitude']   : null;
            $props = [
                'id_kegiatan'      => (int) ($r['id_kegiatan'] ?? 0),
                'id_wilayah'       => (string) ($r['id_wilayah'] ?? ''),
                'kd_kab'           => (string) ($r['kd_kab'] ?? ''),
                'kd_kec'           => (string) ($r['kd_kec'] ?? ''),
                'kd_des'           => (string) ($r['kd_des'] ?? ''),
                'kd_sls'           => (string) ($r['kd_sls'] ?? ''),
                'kd_subsls'        => (string) ($r['kd_subsls'] ?? ''),
                'nm_sls'           => (string) ($r['nm_sls'] ?? ''),
                'no_bangunan'      => (string) ($r['no_bangunan'] ?? ''),
                'nama_krt'         => (string) ($r['nama_krt'] ?? ''),
                'sumber_koordinat' => (string) ($r['sumber_koordinat'] ?? ''),
                'date_updated'     => (string) ($r['date_updated'] ?? ''),
            ];
            $features[] = [
                'type'       => 'Feature',
                'geometry'   => ($lng === null || $lat === null)
                    ? null
                    : ['type' => 'Point', 'coordinates' => [$lng, $lat]],
                'properties' => $props,
            ];
        }

        $collection = [
            'type'     => 'FeatureCollection',
            'name'     => 'titik_bangunan_kegiatan',
            'metadata' => [
                'id_kegiatan'  => $idKegiatan,
                'id_wilayah'   => $idsubsls !== '' ? $idsubsls : null,
                'generated_at' => date('c'),
                'count'        => count($features),
            ],
            'features' => $features,
        ];

        $fname = 'titik-bangunan-keg' . $idKegiatan
                . ($idsubsls !== '' ? '-' . $idsubsls : '')
                . '-' . date('Ymd-His') . '.geojson';

        $this->response->setHeader('Content-Type', 'application/geo+json; charset=utf-8');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $fname . '"');
        $this->response->setHeader('X-Kegiatan', (string) $idKegiatan);

        return $this->response->setBody(json_encode($collection, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /** GET /titik-bangunan/export-boundary?id_wilayah=... — unduh boundary GeoJSON
     *  SLS dari tabel wilayah_geojson untuk render QGIS Layout WSS. */
    public function exportBoundary()
    {
        $idsubsls = trim((string) ($this->request->getGet('id_wilayah') ?? ''));
        if ($idsubsls === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Parameter id_wilayah wajib diisi untuk unduhan boundary.',
            ]);
        }
        if (! $this->model->bolehEkspor()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Hanya organik yang boleh mengunduh boundary.',
            ]);
        }

        $row = $this->db->table('wilayah_geojson')
            ->select('idsubsls, geojson')
            ->where('idsubsls', $idsubsls)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Boundary tidak tersedia untuk sub SLS ini.',
            ]);
        }

        $geojson = json_decode((string) $row['geojson'], true);
        if (! is_array($geojson)) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Isi kolom geojson tidak valid.',
            ]);
        }

        $fname = 'boundary-subsls-' . $idsubsls . '-' . date('Ymd-His') . '.geojson';
        $this->response->setHeader('Content-Type', 'application/geo+json; charset=utf-8');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $fname . '"');

        return $this->response->setBody(json_encode($geojson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}

