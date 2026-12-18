<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];
    protected $data = [];
    var $nama = null;
    var $daftarKegiatan = null;

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        //  memnggunakan base_url
        helper(['url', 'auth', 'form']); // Memuat helper URL, auth, form

        // Preload any models, libraries, etc, here.

        // inisiasi model

        // E.g.: $this->session = service('session');
        $this->nama = 'Syafiq';
        $daftarKegiatan = null;
        // fallback untuk kegiatan aktif kalau sessionya masih ada.
        // dd(auth()->user()->getIdentities()[0]->secret);
        if (auth()->loggedIn() && !session()->has('aktif_kegiatan') && !session()->has('aktif_role')) {
            $wilayahTugasModel = new \App\Models\WilayahTugasModel();
            $kegiatanModel = new \App\Models\KegiatanModel();
            $terbaru = null;
            $daftarKegiatan = null;
            $isOrganik = str_ends_with(auth()->user()->getIdentities()[0]->secret, '@bps.go.id');
            session()->set('aktif_role', auth()->user()->getGroups()[0]);
            if (session()->get('aktif_role') == 'mitra') {
                $daftarKegiatan = $wilayahTugasModel->getKegiatanByUser(auth()->id());
                try {
                    $pengolahanPetugasModel = new \App\Models\PengolahanPetugasModel();
                    $kegPengolahan = $pengolahanPetugasModel->getKegiatanByUser((int) auth()->id());
                    if (!empty($kegPengolahan)) {
                        $seen = [];
                        foreach ($daftarKegiatan as $kg) {
                            $seen[(int) $kg['id']] = true;
                        }
                        foreach ($kegPengolahan as $kg) {
                            if (empty($seen[(int) $kg['id']])) {
                                $daftarKegiatan[] = $kg;
                                $seen[(int) $kg['id']] = true;
                            }
                        }
                        usort($daftarKegiatan, static fn($a, $b) => (int) $b['id'] <=> (int) $a['id']);
                    }
                } catch (\Throwable $e) {
                    // Tabel pengolahan_petugas belum ada (sebelum P2). Abaikan.
                }
                $terbaru = $daftarKegiatan[0] ?? null;
            } else {
                $daftarKegiatan = $kegiatanModel->getKegiatanDesc();
                $terbaru = $daftarKegiatan[0] ?? null;
            }

            if (!empty($daftarKegiatan) && $terbaru) {
                session()->set('aktif_kegiatan', $terbaru['id']);
                session()->set('nama_kegiatan', $terbaru['nama']);
                session()->set('is_rt', $terbaru['is_rt']);
                session()->set('level_wilayah', $terbaru['level_wilayah']);
            }
            if ($isOrganik) {
                session()->set('isOrganik', $isOrganik);
            }
        }
    }
}
