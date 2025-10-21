<div class="sticky-top">
  <nav class="navbar navbar-expand-lg bg-primary shadow" data-bs-theme="dark">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="https://smkn4tsm-frida.vercel.app/_nuxt/LOGO-SMK4.Ba-Cc_BE.png" width="50" height="55" alt="Logo SMK" class="me-3">
        <span>SMK NEGERI 4 TASIKMALAYA</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <?php
          if (!isset($active)) {
            $active = '';
          }

          // Menu utama (tanpa beranda)
          $menus = [
            'GALERI' => 'galeri.php',
          ];

          // Dropdown Profil Sekolah
          $profilSubmenus = [
            'Identitas' => 'identitas.php',
            'Sejarah' => 'sejarah.php',
            'Visi & Misi' => 'visi-misi.php',
          ];

          // Dropdown Ekstrakurikuler
          $eskulSubmenus = [
            'Ekstrakurikuler' => 'eskul.php',
            'Organisasi' => 'Organisasi.php',
          ];
        ?>

        <!-- Tambahkan margin kanan: me-4 -->
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 me-4">
          <!-- BERANDA (hanya satu) -->
          <li class="nav-item">
            <a class="nav-link<?php echo ($active === 'BERANDA') ? ' active' : ''; ?>" href="index.php" <?php echo ($active === 'BERANDA') ? 'aria-current="page"' : ''; ?>>
              BERANDA
            </a>
          </li>

          <!-- PROFIL SEKOLAH -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle<?php echo ($active === 'PROFIL SEKOLAH') ? ' active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              PROFIL SEKOLAH
            </a>
            <ul class="dropdown-menu">
              <?php foreach ($profilSubmenus as $sublabel => $subhref): ?>
                <li><a class="dropdown-item" href="<?php echo $subhref; ?>"><?php echo $sublabel; ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <!-- KESISWAAN -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle<?php echo ($active === 'EKSTRAKURIKULER') ? ' active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              KESISWAAN
            </a>
            <ul class="dropdown-menu">
              <?php foreach ($eskulSubmenus as $eskulLabel => $eskulHref): ?>
                <li><a class="dropdown-item" href="<?php echo $eskulHref; ?>"><?php echo $eskulLabel; ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <!-- MENU LAIN (contoh: GALERI) -->
          <?php foreach ($menus as $label => $href): ?>
            <li class="nav-item">
              <a class="nav-link<?php echo ($label === $active) ? ' active' : ''; ?>" href="<?php echo $href; ?>" <?php echo ($label === $active) ? 'aria-current="page"' : ''; ?>>
                <?php echo $label; ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </nav>
</div>
