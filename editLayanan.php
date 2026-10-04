<?php
session_start();
require 'functions/fetchData.php';
$dataToUp = ambilData('layanan_semicolon', NULL, $_SESSION['idEdit']);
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Manrope:wght@200..800&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>

<body>
    <form action="editLayanan.php" method="POST" enctype="multipart/form-data">
        <section id="editLayananPage">
            <?php include 'layout/navTopMobile.php' ?>
            <?php include 'layout/navSide.php' ?>
            <div class="container__rightEditLayanan">
                <div class="container__headRightEditLayanan">
                    <button type="button" name="btnBackToLayanan" id="btnBackToLayanan">
                        <span class="material-symbols-rounded">
                            arrow_back
                        </span>
                        Kembali ke Layanan
                    </button>
                    <h3 class="titleEditLayanan">
                        Edit Produk & Layanan
                    </h3>
                    <p>
                        Perbarui informasi produk atau layanan yang tersimpan di Semicolon.
                    </p>
                </div>
                <div class="container__mainEditLayanan">
                    <div class="container__headMain">
                        <h4>Informasi Produk / Layanan</h4>
                        <p>Perbarui data yang ingin Anda ubah.</p>
                    </div>
                    <div class="containerColumnLabelInput">
                        <label for="fotoProdukUpdtHead">
                            Foto Produk / Layanan
                        </label>
                        <div class="container__flexInputFotoProduk">
                            <div class="containerFoto__updateFlex">
                                <img src="assets/pp__illustrasi-register-removebg-preview.png" alt="fotoProduk/Layanan">
                                <div class="containerDeskripsi__fotoUpdtFlex">
                                    <div class="container__statusFoto">
                                        <h5>sample_print_warna.jpg</h5>
                                        <div class="statusFoto">
                                            <span class="material-symbols-rounded">
                                                check_circle
                                            </span>
                                            <p>Foto Terpasang</p>
                                        </div>
                                    </div>
                                    <p>
                                        JPG, JPEG, atau PNG — maksimal 2 MB
                                    </p>
                                </div>
                            </div>
                            <div class="container__btnUpdateFoto">

                                <label for="fotoProdukUpdt">
                                    <input type="file" name="fotoProdukUpdt" id="fotoProdukUpdt">
                                    <span class="material-symbols-rounded">
                                        upload
                                    </span>
                                    <p>Ganti Foto</p>
                                </label>
                                <button type="submit" name="hapusFotoBtn" id="hapusFotoBtn">
                                    <span class="material-symbols-rounded">
                                        delete
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="containerColumnLabelInput">
                        <label for="namaLayananUpdt">
                            Nama Produk/Layanan
                            <span class="material-symbols-rounded">
                                asterisk
                            </span>
                        </label>
                        <input type="text" id="namaLayananUpdt" name="namaLayananUpdt" required>
                    </div>

                    <div class="container__inputGrid">
                        <div class="containerColumnLabelInput">
                            <label for="tipeLayananUpdt">
                                Tipe
                                <span class="material-symbols-rounded">
                                    asterisk
                                </span>
                            </label>
                            <select name="tipeLayananUpdt" id="tipeLayananUpdt">
                                <option value="jasa">Jasa</option>
                                <option value="produk">Produk</option>
                            </select>
                        </div>
                        <div class="containerColumnLabelInput">
                            <label for="hargaJualLayananUpdt">
                                Harga Jual Satuan
                                <span class="material-symbols-rounded">
                                    asterisk
                                </span>
                            </label>
                            <input type="number" name="hargaJualLayananUpdt" id="hargaJualLayananUpdt">
                        </div>
                    </div>

                    <div class="container__inputGrid">
                        <div class="containerColumnLabelInput">
                            <label for="satuanLayananUpdt">
                                Satuan
                                <span class="material-symbols-rounded">
                                    asterisk
                                </span>
                            </label>
                            <select name="satuanLayananUpdt" id="satuanLayananUpdt">
                                <option value="lembar">Lembar</option>
                                <option value="rim">Rim</option>
                                <option value="halaman">Halaman</option>
                                <option value="pcs">Pcs</option>
                                <option value="unit">Unit</option>
                                <option value="box">Box</option>
                                <option value="pack">Pack</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="containerColumnLabelInput">
                            <label for="stokLayananUpdt">
                                Stok
                                <span class="material-symbols-rounded">
                                    asterisk
                                </span>
                            </label>
                            <div class="flexInput">
                                <button type="button" id="countStokLayanan" class="countMinBtnStok"><span class="material-symbols-rounded">add</span></button>
                                <input type="number" name="stokLayananUpdt" id="stokLayananUpdt">
                                 <button type="button" id="minStokLayanan" class="countMinBtnStok">
                                    <span class="material-symbols-rounded">
                                        remove
                                    </span>
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="container__flexBtnSubmit">
                        <button type="submit" id="btnSubmitUpdt" name="btnSubmitUpdt">
                            <span class="material-symbols-rounded">
                                save
                            </span>
                            Simpan Perubahan
                        </button>
                         <button type="button" id="btnbatalUpdt" name="btnBatalUpdt">
                            Batal
                        </button>
                    </div>
                </div>

            </div>
            <?php include 'layout/navBottom.php' ?>
        </section>
    </form>
</body>

</html>