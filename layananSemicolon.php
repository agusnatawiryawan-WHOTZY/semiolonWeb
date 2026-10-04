<?php
require 'functions/fetchData.php';
session_start();
$isFilterAktif = 'semua';
$dataLayanan = ambilData('layanan_semicolon', NULL,NULL);
if (isset($_POST['btnFilter'])) {
    $isFilterAktif = $_POST['btnFilter'];
    $dataLayanan = ambilData('layanan_semicolon', $_POST['btnFilter'],NULL);
}
if (isset($_POST['tambahLayananBtn'])) {
    header('location:inputProduk.php');
}
if (isset($_POST['searchDataBtn'])) {
    $keywordSearch = $_POST['searchDataInput'];
    $dataLayanan = searchData('layanan_semicolon', $keywordSearch);
}
if (isset($_POST['btnHapusLayanan'])) {
    $deleteData = deleteData('layanan_semicolon', $_POST['btnHapusLayanan']);
    $dataLayanan = ambilData('layanan_semicolon', NULL,NULL);
    echo $deleteData;
}
if(isset($_POST['buttonEditLayanan'])){
    $_SESSION['idEdit']= $_POST['buttonEditLayanan'];
    echo "
    <script>
    window.location.href ='editLayanan.php'
    </script>
    ";
}
$dataProduk = ambilData('layanan_semicolon', 'produk',NULL);
$dataJasa = ambilData('layanan_semicolon', 'jasa',NULL);

$jumlahDataAll = count($dataAll = ambilData('layanan_semicolon', NULL,NULL));
$jumlahDataJasa = count($dataJasa);
$jumlahDataProduk = count($dataProduk);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/navSide.css">
    <link rel="stylesheet" href="css/navBottom.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/navTopMobile.css">
    <link rel="stylesheet" href="css/layanan.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Manrope:wght@200..800&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>

<body>
    <form action="layananSemicolon.php" method="POST">
        <section id="katalogLayanan">
           
            <?php include 'layout/navSide.php' ?>
            <?php include 'layout/navTopMobile.php' ?>

            <div class="container__rigthLayanan">
                 
                <div class="container__headLayanan">
                    <div class="container__judulLayanan">
                        
                        <div class="container__contentJudul">
                            <h2>Produk & Layanan</h2>
                            <p>Kelola produk dan layanan yang tersedia di Unit Produksi Semicolon.</p>
                        </div>
                        <button type="submit" name="tambahLayananBtn" id="tambahLayananBtn">
                            <span class="material-symbols-rounded">
                                add_2
                            </span>
                            <h4>Tambah Layanan</h4>
                        </button>
                    </div>
                    <div class="container__navLayanan">
                        <div class="container__flexSearchBtn">
                            <button type="submit" id="searchDataBtn" name="searchDataBtn">
                                <span class="material-symbols-rounded">
                                    search
                                </span>
                            </button>
                            <input type="search" name="searchDataInput" id="searchDataInput" placeholder="Cari dengan tipe...">
                        </div>
                        <ul>
                            <li>
                                <button type="submit" name="semuaLayananFilter" id="semuaLayananFilter" class="buttonFilter <?= $isFilterAktif == 'semua' ? "btnFiltAktf" : '' ?>">
                                    Semua
                                    <div class="container__jumlahData <?= $isFilterAktif == 'semua' ? 'aktfDataCount' : '' ?>">
                                        <h4><?= $jumlahDataAll ?></h4>
                                    </div>
                                </button>
                            </li>
                            <li>
                                <button type="submit" name="btnFilter" id="LayananJasaFilter" class="buttonFilter <?= $isFilterAktif == 'jasa' ? "btnFiltAktf" : '' ?>" value="jasa">
                                    Jasa
                                    <div class="container__jumlahData <?= $isFilterAktif == 'jasa' ? 'aktfDataCount' : '' ?>">
                                        <h4><?= $jumlahDataJasa ?></h4>
                                    </div>
                                </button>
                            </li>
                            <li>
                                <button type="submit" name="btnFilter" id="LayananBarangFilter" class="buttonFilter <?= $isFilterAktif == 'produk' ? "btnFiltAktf" : '' ?>" value="produk">
                                    Produk
                                    <div class="container__jumlahData <?= $isFilterAktif == 'produk' ? 'aktfDataCount' : '' ?>">
                                        <h4><?= $jumlahDataProduk ?></h4>
                                    </div>
                                </button>
                            </li>
                            <li>
                                <select name="filterSortirData" id="filterSortirData" class="selectFilter">
                                    <option value="namaA-Z">
                                        Nama A-Z
                                    </option>
                                    <option value="namaZ-A">
                                        Nama Z-A
                                    </option>
                                    <option value="hargaTerendah">Harga Terendah</option>
                                    <option value="hargaTertinggi">
                                        Harga Tertinggi
                                    </option>
                                    <option value="terbaru">
                                        Terbaru
                                    </option>
                                    <option value="terlama">
                                        Terlama
                                    </option>
                                </select>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="container__mainLayanan">
                    <div class="container__overFlowTable">
                        <table id="layananTable">
                            <tr>
                                <th>
                                    Foto(Barang)
                                </th>
                                <th colspan="2">
                                    Nama
                                </th>
                                <th>
                                    Tipe
                                </th>
                                <th>
                                    Satuan
                                </th>
                                <th>
                                    Harga Satuan
                                </th>
                                <th>
                                    Stok(Barang)
                                </th>
                                <th>
                                    Aksi
                                </th>
                            </tr>
                            <?php if (empty($dataLayanan)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="container__nullData">
                                            <span class="material-symbols-rounded logoNull">
                                                text_ad
                                            </span>
                                            <h4 class="judulContainerNull">
                                                Belum ada produk atau layanan
                                            </h4>
                                            <p>
                                                Tambahkan produk atau layanan pertama untuk mulai <br> mengelola katalog Semicolon.
                                            </p>
                                            <button type="submit" name="tambahLayananBtn" id="tambahLayananBtn">
                                                <span class="material-symbols-rounded">
                                                    add_2
                                                </span>
                                                <h4>Tambah Layanan</h4>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dataLayanan as $dataL): ?>
                                    <tr>
                                        <td>
                                            <?php if (isset($dataL['foto_layanan'])): ?>
                                                <img src="uploads/<?= $dataL['foto_layanan'] ?>" alt="Foto Barang">
                                            <?php else: ?>
                                                <img src="assets/pp__illustrasi-register-removebg-preview.png" alt="Foto Barang">
                                            <?php endif; ?>
                                        </td>
                                        <td colspan="2" class="tdBold">
                                            <?= $dataL['nama_layanan'] ?>
                                        </td>
                                        <td>
                                            <?= $dataL['tipe'] ?>
                                        </td>
                                        <td>
                                            <?= $dataL['satuan_layanan'] ?>
                                        </td>
                                        <td class="tdBold">
                                            Rp<?= $dataL['harga_layanan'] ?>
                                        </td>
                                        <td>
                                            <?= $dataL['stok_layanan'] ?>
                                        </td>
                                        <td class="aksiForData">
                                            <button type="submit" id="buttonDetailLayanan" name="buttonDetailLayanan" class="buttonAksi" value="<?= $dataL['id_layanan'] ?>">
                                                <span class="material-symbols-rounded">
                                                    visibility
                                                </span>
                                            </button>
                                            <button type="submit" id="buttonEditLayanan" name="buttonEditLayanan" class="buttonAksi tdBold" value="<?= $dataL['id_layanan'] ?>">
                                                <span class="material-symbols-rounded">
                                                    edit
                                                </span>
                                            </button>
                                            <button type="submit" id="btnHapusLayanan" name="btnHapusLayanan" class="buttonAksi" value="<?= $dataL['id_layanan'] ?>">
                                                <span class="material-symbols-rounded">
                                                    delete
                                                </span>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </table>
                    </div>

                    <div class="container__pagination">
                        <div class="container__paginationLeft">
                            <h4 class="jumlahHalaman">Halaman <b>1</b> dari <b>4</b></h4>
                        </div>
                        <ul class="container__paginationRigth">
                            <li>1</li>
                            <li>2</li>
                            <li>3</li>
                            <li>...</li>
                            <li>5</li>
                        </ul>
                    </div>
                </div>
            </div>
           
        </section>
    </form>
    <script>
        const btnInsertData = document.querySelectorAll('#tambahLayananBtn')
        btnInsertData.forEach((btnIn) => {
            btnIn.addEventListener('click', () => {
                window.location.href = 'inputProduk.php'
            })
        })
        // const buttonFilter = document.querySelectorAll('.buttonFilter')
        // buttonFilter.forEach((btn,i)=>{
        //     btn.addEventListener('click',()=>{
        //         btn.classList.remove('btnFiltAktf')
        //         buttonFilter[i].classList.add('btnFiltAktf')
        //     })
        // })
    </script>
</body>

</html>