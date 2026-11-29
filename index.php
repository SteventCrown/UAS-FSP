<?php
session_start();
require_once("soal.php");
require_once("jawaban.php");

$soalObj = new soal();
$jawabanObj = new jawaban();

if (isset($_GET['reset']) && $_GET['reset'] == '1') {
    unset($_SESSION['jawaban']);
    session_destroy();
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['jawaban']) && is_array($_POST['jawaban'])) {
        if (!isset($_SESSION['jawaban'])) {
            $_SESSION['jawaban'] = array();
        }
        foreach ($_POST['jawaban'] as $idsoal => $idjawaban) {
            $idsoal = (int)$idsoal;
            $idjawaban = (int)$idjawaban;
            $is_benar = $jawabanObj->cekJawaban($idjawaban);

            $_SESSION['jawaban'][$idsoal] = array(
                'idjawaban' => $idjawaban,
                'benarkah'  => $is_benar
            );
        }
    }

    header("Location: kesimpulan.php");
    exit;
}

$daftar_halaman = $soalObj->getDaftarHalaman();
$soal_list = array();
$halaman_aktif = 1;
$is_first = true;
$is_last = true;

if (count($daftar_halaman) > 0) {
    $halaman_aktif = $daftar_halaman[0];
    $is_first = true;
    $is_last = (count($daftar_halaman) <= 1);
    $soal_list = $soalObj->getSoalByHalaman($halaman_aktif);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuis Online</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery-3.7.1.js"></script>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>Kuis Online</h1>
        </div>

        <?php if (count($daftar_halaman) == 0 || count($soal_list) == 0) { ?>
            <p class="pesan-kosong">Belum ada data soal pada database fullstack.</p>
        <?php } else { ?>
            <form id="form_kuis" action="index.php" method="POST">
                <div id="area_soal">
                    <input type="hidden" id="halaman_aktif" name="halaman_aktif" value="<?php echo $halaman_aktif; ?>">
                    <p class="info-halaman">Halaman 1 dari <?php echo count($daftar_halaman); ?></p>

                    <div class="soal-grid">
                        <?php foreach ($soal_list as $soal) { ?>
                            <?php
                            $idsoal = (int)$soal['idsoal'];
                            $nomor = (int)$soal['nomor'];
                            $pertanyaan = htmlentities((string)$soal['pertanyaan']);
                            $opsi_list = $jawabanObj->getJawabanBySoal($idsoal);

                            $selected_idjawaban = null;
                            if (isset($_SESSION['jawaban'][$idsoal]['idjawaban'])) {
                                $selected_idjawaban = (int)$_SESSION['jawaban'][$idsoal]['idjawaban'];
                            }
                            ?>
                            <div class="soal-card">
                                <div class="pertanyaan-text">
                                    <?php echo $nomor; ?>. <?php echo $pertanyaan; ?>
                                </div>
                                <div class="opsi-list">
                                    <?php foreach ($opsi_list as $opsi) { ?>
                                        <?php
                                        $idjawaban = (int)$opsi['idjawaban'];
                                        $isi_jawaban = htmlentities((string)$opsi['isi_jawaban']);
                                        $is_checked = ($selected_idjawaban == $idjawaban) ? 'checked' : '';
                                        $input_id = "opsi_" . $idsoal . "_" . $idjawaban;
                                        ?>
                                        <label class="opsi-item" for="<?php echo $input_id; ?>">
                                            <input type="radio"
                                                   class="radio_jawaban"
                                                   id="<?php echo $input_id; ?>"
                                                   name="jawaban[<?php echo $idsoal; ?>]"
                                                   value="<?php echo $idjawaban; ?>"
                                                   <?php echo $is_checked; ?>
                                                   required>
                                            <span><?php echo $isi_jawaban; ?></span>
                                        </label>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="nav-buttons">
                        <?php if (!$is_first) { ?>
                            <button type="button" id="btn_prev" class="btn btn-secondary">Previous</button>
                        <?php } ?>
                        <?php if (!$is_last) { ?>
                            <button type="button" id="btn_next" class="btn btn-primary">Next</button>
                        <?php } else { ?>
                            <input type="submit" name="aksi" value="Next" class="btn btn-primary">
                        <?php } ?>
                    </div>
                </div>
            </form>
        <?php } ?>
    </div>

    <script>
        function kirimAjaxHalaman(aksi) {
            var dataKirim = {};
            dataKirim['aksi'] = aksi;
            dataKirim['halaman_aktif'] = $('#halaman_aktif').val();

            var daftarRadio = document.getElementsByClassName('radio_jawaban');
            for (var i = 0; i < daftarRadio.length; i++) {
                if (daftarRadio[i].checked) {
                    dataKirim[daftarRadio[i].name] = daftarRadio[i].value;
                }
            }

            $.post('ajax_soal.php', dataKirim)
                .done(function(data) {
                    $('#area_soal').html(data);
                    window.scrollTo(0, 0);
                });
        }

        $('body').on('click', '#btn_next', function() {
            kirimAjaxHalaman('Next');
        });

        $('body').on('click', '#btn_prev', function() {
            kirimAjaxHalaman('Previous');
        });
    </script>
</body>
</html>
