<?php
session_start();
require_once("soal.php");
require_once("jawaban.php");

$soalObj = new soal();
$jawabanObj = new jawaban();

$aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';
$halaman_aktif = 1;
if (isset($_POST['halaman_aktif']) && is_numeric($_POST['halaman_aktif'])) {
    $halaman_aktif = (int)$_POST['halaman_aktif'];
}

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

$daftar_halaman = $soalObj->getDaftarHalaman();

if (count($daftar_halaman) == 0) {
    echo "<p class='pesan-kosong'>Belum ada data soal pada database fullstack.</p>";
    exit;
}

$current_index = 0;
for ($i = 0; $i < count($daftar_halaman); $i++) {
    if ($daftar_halaman[$i] == $halaman_aktif) {
        $current_index = $i;
        break;
    }
}

$target_index = $current_index;
if ($aksi == 'Next') {
    $target_index = $current_index + 1;
    if ($target_index > count($daftar_halaman) - 1) {
        $target_index = count($daftar_halaman) - 1;
    }
} elseif ($aksi == 'Previous') {
    $target_index = $current_index - 1;
    if ($target_index < 0) {
        $target_index = 0;
    }
}

$halaman_tampil = $daftar_halaman[$target_index];
$is_first = ($target_index == 0);
$is_last = ($target_index == count($daftar_halaman) - 1);

$soal_list = $soalObj->getSoalByHalaman($halaman_tampil);
?>
<input type="hidden" id="halaman_aktif" name="halaman_aktif" value="<?php echo $halaman_tampil; ?>">
<p class="info-halaman">Halaman <?php echo ($target_index + 1); ?> dari <?php echo count($daftar_halaman); ?></p>

<section class="soal-grid">
    <?php foreach ($soal_list as $soal) { ?>
        <?php
        $idsoal = (int)$soal['idsoal'];
        $nomor = (int)$soal['nomor'];
        $pertanyaan = htmlentities($soal['pertanyaan']);
        $opsi_list = $jawabanObj->getJawabanBySoal($idsoal);

        $selected_idjawaban = null;
        if (isset($_SESSION['jawaban'][$idsoal]['idjawaban'])) {
            $selected_idjawaban = (int)$_SESSION['jawaban'][$idsoal]['idjawaban'];
        }
        ?>
        <article class="soal-card">
            <div class="pertanyaan-text">
                <?php echo $nomor; ?>. <?php echo $pertanyaan; ?>
            </div>
            <div class="opsi-list">
                <?php foreach ($opsi_list as $opsi) { ?>
                    <?php
                    $idjawaban = (int)$opsi['idjawaban'];
                    $isi_jawaban = htmlentities($opsi['isi_jawaban']);
                    $is_checked = ($selected_idjawaban == $idjawaban) ? 'checked' : '';
                    $input_id = "opsi_" . $idsoal . "_" . $idjawaban;
                    ?>
                    <label class="opsi-item" for="<?php echo $input_id; ?>">
                        <input type="radio"
                               id="<?php echo $input_id; ?>"
                               name="jawaban[<?php echo $idsoal; ?>]"
                               data-idsoal="<?php echo $idsoal; ?>"
                               value="<?php echo $idjawaban; ?>"
                               <?php echo $is_checked; ?>
                               required>
                        <span><?php echo $isi_jawaban; ?></span>
                    </label>
                <?php } ?>
            </div>
        </article>
    <?php } ?>
</section>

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
