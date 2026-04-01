<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $urun_adi = htmlspecialchars(trim($_POST["urun_adi"]));
    $fiyat = floatval($_POST["fiyat"]);
    $adet = intval($_POST["adet"]);
    $kdv = floatval($_POST["kdv"]);
    $indirim_kodu = trim($_POST["indirim"]);

    if (empty($urun_adi) || empty($fiyat) || empty($adet) || empty($kdv)) {
        echo "Tüm zorunlu alanları doldur";
        exit;
    }

    if ($kdv < 20) {
        echo "KDV en az %20 olmalı";
        exit;
    }

    $ara_toplam = $fiyat * $adet;
    $kdv_tutari = $ara_toplam * ($kdv / 100);

    $indirim_orani = 0;

    if ($indirim_kodu == "IND20") {
        $indirim_orani = 20;
    } elseif ($indirim_kodu == "IND50") {
        $indirim_orani = 50;
    }
    $indirim_tutari = $ara_toplam * ($indirim_orani / 100);
    $genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;

    echo "<h2>$urun_adi için toplam tutar: $genel_toplam TL</h2>";

    echo "Birim Fiyat: $fiyat TL <br>";
    echo "Adet: $adet <br><br>";

    echo "Ara Toplam: $ara_toplam TL <br>";
    echo "KDV Tutarı: $kdv_tutari TL <br>";

    if ($indirim_orani > 0) {
        echo "“$indirim_kodu” indirim kodu uygulandı ve İndirim Tutarı: $indirim_tutari TL <br>";
    } else {
        echo "İndirim uygulanmadı <br>";
    }

    echo "<br><b>Genel Toplam: $genel_toplam TL</b>";

} else {
    echo "Geçersiz istek";
}
?>