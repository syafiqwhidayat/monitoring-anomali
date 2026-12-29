<!doctype html>
<html lang="id">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS Tabler -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" />
    <!-- CSS Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" integrity="sha384-CfCrinSRH2IR6a4e6fy2q6ioOX7O6Mtm1L9vRvFZ1trBncWmMePhzvafv7oIcWiW" crossorigin="anonymous"> -->
    <!-- my css -->
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- css tom select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/custom.css'); ?>">
    <?= $this->renderSection('styles'); ?>
    <title><?= $title; ?></title>
    <!-- Ini kodenya -->
    <link rel="icon" type="image/png" href="<?= base_url('img/logoBulat.png'); ?>">
</head>

<body>

    <div class="page">
        <!-- Sidebar -->
        <?= $this->include('layout/sidebar'); ?>
        <!-- Body Page -->
        <div class="page-wrapper">
            <?= $this->include('layout/header'); ?>
            <!-- <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h1>Page Header</h1>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="page-body px-3">
                <!-- <div class="card">
                    <div class="card-body"> -->
                <?= $this->renderSection('content'); ?>
                <!-- </div>
                </div> -->
            </div>
        </div>
    </div>

    <!-- js tabler -->
    <script
        src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js">
    </script>
    <script src="<?= base_url('js/script.js'); ?>"></script>
    <!-- js tom select -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <div id="appToastWrap" style="position:fixed;right:16px;bottom:16px;z-index:1080;display:flex;flex-direction:column;gap:8px;max-width:min(360px,calc(100vw - 32px));"></div>
    <script>
      // Global: filter accordion default (desktop open, mobile closed)
      document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.app-filter-collapse').forEach(function (el) {
          var desktop = window.matchMedia('(min-width: 768px)').matches;
          el.classList.toggle('show', desktop);
          var btn = document.querySelector('[data-bs-target="#' + el.id + '"].app-filter-toggle');
          var setBtn = function(open){
            if (!btn || btn.hasAttribute('data-filter-label-custom')) return;
            btn.innerHTML = open
              ? '<i class="bi bi-funnel me-1"></i>Sembunyikan Filter'
              : '<i class="bi bi-funnel me-1"></i>Tampilkan Filter';
          };
          setBtn(desktop);
          el.addEventListener('shown.bs.collapse', function () { setBtn(true); });
          el.addEventListener('hidden.bs.collapse', function () { setBtn(false); });
        });
      });
      // Global: flip card (delegated, works on all pages)
      document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-flip]');
        if (!btn) return;
        var card = document.querySelector(btn.getAttribute('data-flip'));
        if (card) card.classList.toggle('is-flipped');
      });
      // Global: toast bottom-right
      function showToast(msg, ok) {
        var wrap = document.getElementById('appToastWrap'); if (!wrap) return;
        var el = document.createElement('div');
        el.className = 'alert shadow-sm mb-0 ' + (ok ? 'alert-success' : 'alert-danger');
        el.style.cssText = 'pointer-events:auto;min-width:240px;';
        el.textContent = msg;
        wrap.appendChild(el);
        setTimeout(function(){ el.remove(); }, ok ? 2200 : 3500);
      }
    </script>
</body>

</html>