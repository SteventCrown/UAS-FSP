<?php
session_start();
require_once("soal.php");
require_once("jawaban.php");

$soalObj = new soal();
$jawabanObj = new jawaban();

$semua_soal = $soalObj->getAllSoal();
$skor_akhir = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Kesimpulan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>Halaman Kesimpulan</h1>
            <p class="info-halaman">Berikut adalah hasil jawaban dan skor akhir Anda:</p>
        </div>

        <div class="kesimpulan-list">
            <?php foreach ($semua_soal as $s) { ?>
                <?php
                $idsoal = (int)$s['idsoal'];
                $nomor = (int)$s['nomor'];
                $pertanyaan = htmlentities((string)$s['pertanyaan']);

                $user_info = isset($_SESSION['jawaban'][$idsoal]) ? $_SESSION['jawaban'][$idsoal] : null;
                $user_jawaban = null;
                $is_benar = false;

                if ($user_info && isset($user_info['idjawaban'])) {
                    $user_jawaban = $jawabanObj->getJawabanById((int)$user_info['idjawaban']);
                    if ($user_jawaban && (int)$user_jawaban['benarkah'] == 1) {
                        $is_benar = true;
                        $skor_akhir += 10;
                    }
                }
                ?>
                <div class="kesimpulan-item">
                    <div class="pertanyaan-text">
                        <?php echo $nomor; ?>. <?php echo $pertanyaan; ?>
                    </div>
                    <?php if ($user_jawaban) { ?>
                        <?php if ($is_benar) { ?>
                            <div class="teks-benar">
                                Jawaban user : <?php echo htmlentities((string)$user_jawaban['isi_jawaban']); ?> (benar)
                            </div>
                        <?php } else { ?>
                            <div class="teks-salah">
                                Jawaban user : <?php echo htmlentities((string)$user_jawaban['isi_jawaban']); ?> (salah)
                            </div>
                            <?php
                            $kunci = $jawabanObj->getJawabanBenarBySoal($idsoal);
                            if ($kunci) {
                            ?>
                                <div class="teks-kunci">
                                    Jawaban benar : <?php echo htmlentities((string)$kunci['isi_jawaban']); ?>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="teks-salah">
                            Jawaban user : - (salah)
                        </div>
                        <?php
                        $kunci = $jawabanObj->getJawabanBenarBySoal($idsoal);
                        if ($kunci) {
                        ?>
                            <div class="teks-kunci">
                                Jawaban benar : <?php echo htmlentities((string)$kunci['isi_jawaban']); ?>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <div class="skor-box">
            Skor Akhir : <?php echo $skor_akhir; ?>
        </div>

        <div class="nav-buttons">
            <form action="index.php" method="GET">
                <input type="hidden" name="reset" value="1">
                <input type="submit" value="PLAY AGAIN" class="btn btn-primary">
            </form>
        </div>
    </div>
</body>
</html>
