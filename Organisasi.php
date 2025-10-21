<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <title>Ekstrakurikuler Sekolah</title>

  <style>

    html, body {
      height: 100%;
    }
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    main {
      flex: 1;
    }
    .card:hover {
  transform: translateY(-10px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease;
}
  </style>
</head>
<body>
  <?php include 'component/navbar.php'; ?>

  <main>
    <div class="container">
      <div class="col text-center mt-5 pt-5 pb-5 mb-5">
        <h1>ORGANISASI SISWA</h1>
      </div>

      <?php
      $organisasi = [
        ["img" => "https://smkn4tsm-frida.vercel.app/_nuxt/mpk.CJQoldjo.png", "nama" => "MPK"],
        ["img" => "https://smkn4tsm-frida.vercel.app/_nuxt/osis.BxfLHll2.png", "nama" => "OSIS"],
        ["img" => "https://smkn4tsm-frida.vercel.app/_nuxt/pub.C7gcMgJy.png", "nama" => "PUB"],
      ];
      ?>

      <div class="d-flex flex-row justify-content-center gap-3 flex-wrap mb-5 my-5">
        <?php foreach($organisasi as $item): ?>
          <div class="card shadow text-center" style="width: 16rem; min-height: 270px;">
            <img src="<?= $item['img'] ?>" class="card-img-top object-fit-contain mt-3" alt="<?= htmlspecialchars($item['nama']) ?>" style="height:150px; width:120px; margin:auto;">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($item['nama']) ?></h5>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>

  <?php include 'component/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
