<?php
require 'functions/fetchData.php';
  $inputQuery='';
if (isset($_POST['btnTambahLayanan'])) {
    if ($_FILES['fotoBarangFile']['error'] !== UPLOAD_ERR_NO_FILE) {
        $inputQuery = insertData('layanan_semicolon', $_POST, $_FILES['fotoBarangFile']);
    } else {
        $inputQuery = insertData('layanan_semicolon', $_POST, NULL);
    }
    echo $inputQuery;
}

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
    <link rel="stylesheet" href="css/inputProduk.css">
    <link rel="stylesheet" href="css/navTopMobile.css">
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Manrope:wght@200..800&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />

<body>

    <form action="inputProduk.php" method="POST" enctype="multipart/form-data">
        <?php include 'layout/navTopMobile.php'; ?>
        <section id="inputProduk">
            <?php include 'layout/navSide.php' ?>
            <div class="container__inputProdukRigth">
                <div class="container__headerInputRigth">
                    <div class="container__textHeaderRigth">
                        <h2>Tambah Layanan</h2>
                        <p>Tambahkan layanan baru yang tersedia di Unit Produksi Semicolon.</p>
                    </div>
                    <button type="button" id="backToProduk" class="backBtn">
                        <span class="material-symbols-rounded">
                            arrow_back_ios
                        </span>
                        Kembali
                    </button>
                </div>
                <div class="container__form">
                    <h4 class="subheadForm">JENIS LAYANAN</h4>
                    <div class="container__formBtn">
                        <button type="button" name="jasaInputNav" id="jasa" class="buttonNavJenisLayanan">
                            <span class="material-symbols-rounded">
                                assignment
                            </span>
                            Jasa
                        </button>

                        <button type="button" name="barangInputNav" id="barang" class="buttonNavJenisLayanan">
                            <span class="material-symbols-rounded">
                                box
                            </span>
                            Barang
                        </button>
                    </div>



                    <div class="swiper inputBarangSwiper">

                        <div class="swiper-wrapper inputBarangWrapper">
                            <!-- SWIPER JASA INPUT-->
                            <div class="swiper-slide">
                                <div class="container__styleForm">
                                    <label for="namaLayananJasa" class="labelLayanan">
                                        Nama Layanan
                                        <span class="material-symbols-rounded">
                                            asterisk
                                        </span>
                                    </label>
                                    <input type="text" class="inputLayanan" id="namaLayananJasa" name="namaLayanan" placeholder="Contoh: Print Dokumen">
                                    <div class="containerPilihanLayananJasa">
                                        <h4>Rekomendasi: </h4>
                                        <button type="button" class="pilihanLayananJasa" id="printHitamPutih" value="Print Hitam Putih">
                                            Print Hitam Putih
                                        </button>

                                        <button type="button" class="pilihanLayananJasa" id="printWarna" value="Print Warna">
                                            Print Warna
                                        </button>

                                        <button type="button" class="pilihanLayananJasa" id="fotoCopyA4" value="Foto Copy A4">
                                            Foto Copy A4
                                        </button>

                                        <button type="button" class="pilihanLayananJasa" id="jilid" value="Jilid">
                                            Jilid
                                        </button>

                                        <button type="button" class="pilihanLayananJasa" id="scanDokumen" value="Scan Dokumen">
                                            Scan Dokumen
                                        </button>
                                    </div>

                                    <div class="container__flexInput" id="inputBarangFlex">
                                        <div class="container__inputFlexContent">
                                            <label for="stokAwalBarang">
                                                Tipe:
                                                <span class="material-symbols-rounded">
                                                    asterisk
                                                </span>
                                            </label>
                                            <select name="tipeBarang&Jasa" id="tipeBarang&Jasa">
                                                <option value="jasa">Jasa</option>
                                                <option value="produk">Produk</option>
                                            </select>
                                        </div>

                                        <div class="container__inputFlexContent">
                                            <label for="satuanBarang">
                                                Satuan
                                                <span class="material-symbols-rounded">
                                                    asterisk
                                                </span>
                                            </label>
                                            <select name="satuanLayanan" id="satuanBarang">
                                                <option value="lembar">Lembar</option>
                                                <option value="rim">Rim</option>
                                                <option value="halaman">Halaman</option>
                                                <option value="lainnya">Lainnya</option>
                                            </select>
                                        </div>

                                    </div>

                                    <label for="hargaLayananJasa" class="labelLayanan">
                                        Harga Layanan
                                        <span class="material-symbols-rounded">
                                            asterisk
                                        </span>
                                    </label>
                                    <div class="container__flexInput">
                                        <button class="labelRp">
                                            Rp
                                        </button>
                                        <input type="text" class="inputLayanan inputHarga" id="hargaLayananJasa" name="hargaLayanan">
                                    </div>

                                    <label for="stokAwalBarang">
                                        Stok Awal
                                        <span class="material-symbols-rounded">
                                            asterisk
                                        </span>
                                    </label>
                                    <input type="number" min="1" class="inputLayanan" id="inputLayananStok" name="inputLayananStok">

                                </div>

                            </div>

                            <!-- SWIPER SLIDE BARANG -->
                            <div class="swiper-slide">
                                <div class="container__styleForm">
                                    <label for="namaBarang" class="labelLayanan">
                                        Nama Barang
                                        <span class="material-symbols-rounded">
                                            asterisk
                                        </span>
                                    </label>
                                    <input type="text" class="inputLayanan" id="namaBarang" name="namaLayanan" placeholder="Contoh: Pulpen Snowmen">

                                    <label for="hargaLayananBarang" class="labelLayanan">
                                        Harga Jual
                                        <span class="material-symbols-rounded">
                                            asterisk
                                        </span>
                                    </label>
                                    <div class="container__flexInput">
                                        <button class="labelRp">
                                            Rp
                                        </button>
                                        <input type="text" class="inputLayanan inputHarga" id="hargaLayananBarang" name="hargaLayanan">
                                    </div>

                                    <div class="container__flexInput" id="inputBarangFlex">
                                        <div class="container__inputFlexContent">
                                            <label for="stokAwalBarang">
                                                Stok Awal
                                                <span class="material-symbols-rounded">
                                                    asterisk
                                                </span>
                                            </label>
                                            <input type="number" min="1" class="inputLayanan" id="inputLayananStok" name="inputLayananStok">
                                        </div>

                                        <div class="container__inputFlexContent">
                                            <label for="satuanBarang">
                                                Satuan
                                                <span class="material-symbols-rounded">
                                                    asterisk
                                                </span>
                                            </label>
                                            <select name="satuanLayanan" id="satuanBarang">
                                                <option value="pcs">Pcs</option>
                                                <option value="unit">Unit</option>
                                                <option value="box">Box</option>
                                                <option value="pack">Pack</option>
                                                <option value="lainnya">Lainnya</option>
                                            </select>
                                        </div>

                                    </div>

                                    <label for="tipeBarang&Jasa">
                                        Tipe:
                                        <span class="material-symbols-rounded">
                                            asterisk
                                        </span>
                                    </label>
                                    <select name="tipeBarang&Jasa" id="tipeBarang&Jasa">
                                        <option value="jasa">Jasa</option>
                                        <option value="produk">Produk</option>
                                    </select>

                                    <label for="fotoBarang">
                                        Foto Barang
                                    </label>
                                    <input type="file" class="inputLayanan" id="fotoBarangFile" name="fotoBarangFile">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="container__btnSubmit">
                        <button type="reset" id="btnBatalTambah" class="buttonToSubmitLayanan">
                            Batal
                        </button>
                        <button type="submit" id="btnTambahLayanan" name="btnTambahLayanan" class="buttonToSubmitLayanan">
                            <span class="material-symbols-rounded">
                                save
                            </span>
                            Tambah Layanan
                        </button>
                    </div>

                </div>
            </div>
            <?php include 'layout/navBottom.php' ?>
    </form>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper', {
            loop: false,
            allowTouchMove: false,
            scrollbar: {
                el: '.swiper-scrollbar',
                draggable: false
            },
        });
        const backToProduk = document.getElementById('backToProduk')
        backToProduk.addEventListener('click', () => {
            window.location.href = 'layananSemicolon.php'
        })


        function disabledInput() {
            const slides = document.querySelectorAll('.swiper-slide')
            slides.forEach((slide, index) => {
                if (slides[index] !== slides[swiper.activeIndex]) {
                    const inputs = slides[index].querySelectorAll('input')
                    inputs.forEach((inpt) => {
                        inpt.disabled = true
                    })
                } else {
                    const inputsAktif = slide.querySelectorAll('input')
                    inputsAktif.forEach((inp) => {
                        inp.disabled = false
                    })
                }
            })
        }
        disabledInput()
        const btnKategori = document.querySelectorAll('.buttonNavJenisLayanan')
        btnKategori[swiper.activeIndex].style.backgroundColor = 'white'
        btnKategori.forEach((btn, i) => {
            btn.addEventListener('click', () => {
                swiper.slideTo(i, 200)
            })
            swiper.on('slideChange', () => {
                btn.style.backgroundColor = 'rgba(63, 63, 63, 0.037)'
                btnKategori[swiper.activeIndex].style.backgroundColor = 'white'
                disabledInput()
            })
        })
        const inputNamaLayanan = document.getElementById('namaLayananJasa')
        const btnPilihJenisJasa = document.querySelectorAll('.pilihanLayananJasa')
        const inputHarga = document.querySelectorAll('.inputHarga')
        inputHarga.forEach((inputH) => {
            inputH.addEventListener('input', () => {
                inputH.value = inputH.value.replace(/[^\d]/g, '')
            })
        })
        btnPilihJenisJasa.forEach((btnJasa, i) => {
            btnJasa.addEventListener('click', () => {
                inputNamaLayanan.value = btnJasa.value
                inputNamaLayanan.textContent = btnJasa.value
            })
        })
    </script>
</body>

</html>