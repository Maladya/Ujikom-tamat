<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Ekstrakurikuler Sekolah</title>
</head>
<body>
    <?php include 'component/navbar.php'; ?>

        <div class="container">
      <style>
        .card:hover {
  transform: translateY(-10px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease;
}
</style>

      <div class="col text-center mt-5 ">
        <h1>EKSTRAKURIKULER</h1>
      </div>
            <?php
            $eskul = [
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pks.Dq5fCjv5.png", "nama"=>"PKS"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/paskibra.CUSrUT02.png", "nama"=>"PASKIBRA"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pramuka._o46wF_H.png", "nama"=>"PRAMUKA"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/plh.CiRRajfk.png", "nama"=>"PLH"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pmr.DcEPzLrL.png", "nama"=>"PMR"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pd.BOb73STp.jpg", "nama"=>"Perisai Diri"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/irma.DWG1-rKq.png", "nama"=>"Irma"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/volly.Cc0VXRG-.jpeg", "nama"=>"Voli"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/cinematography.BbBViTYp.png", "nama"=>"Cinematography"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/itclub.git_ccFJ.png", "nama"=>"IT Club"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/englishclub.B6WEchF5.png", "nama"=>"English Club"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/bulutangkis.BNw_YZPx.png", "nama"=>"Bulutangkis"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/laskarpustaka.DDtrwf_K.png", "nama"=>"Laskar Pustaka"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/basket.BWLdsiHC.png", "nama"=>"Basket"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/futsal.CyJOdm1z.png", "nama"=>"Futsal"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/sepakbola.B13aM3Fk.jpeg", "nama"=>"Laskar Pustaka"],
            ];
            $chunk = array_chunk($eskul, 4);
            foreach($chunk as $row) {
            ?>
            <div class="d-flex flex-row justify-content-center gap-3 flex-wrap mb-5 my-5">
                <?php foreach($row as $item) { ?>
                <div class="card shadow text-center" style="width: 16rem; min-height: 270px;">
                    <img src="<?= $item['img'] ?>" class="card-img-top object-fit-contain mt-3" alt="..." style="height:150px; width:120px; margin:auto;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $item['nama'] ?></h5>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php } ?>

        </div>
        </div>


    <?php include 'component/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>