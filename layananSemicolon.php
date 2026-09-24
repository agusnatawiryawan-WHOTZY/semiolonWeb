<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <title>Document</title>
    <link rel="stylesheet" href="css/navSide.css">
    <link rel="stylesheet" href="css/navBottom.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/navTopMobile.css">
    <link rel="stylesheet" href="css/layanan.css">
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Manrope:wght@200..800&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>

<body>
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
                        <input type="search" name="searchDataInput" id="searchDataInput" placeholder="Cari produk dan layanan...">
                    </div>
                    <ul>
                        <li>
                            <button type="submit" name="semuaLayananFilter" id="semuaLayananFilter" class="buttonFilter">
                                Semua
                                <div class="container__jumlahData">
                                    <h4>10</h4>
                                </div>
                            </button>

                        </li>
                        <li>
                            <button type="submit" name="LayananJasaFilter" id="LayananJasaFilter" class="buttonFilter">
                                Jasa
                                <div class="container__jumlahData">
                                    <h4>10</h4>
                                </div>
                            </button>
                        </li>
                        <li>
                            <button type="submit" name="LayananBarangFilter" id="LayananBarangFilter" class="buttonFilter">
                                Produk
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
                    <tr>
                        <td>
                            <img src="assets/pp__illustrasi-register-removebg-preview.png" alt="Foto Barang">
                        </td>
                        <td colspan="2">
                            Print Hitam Putih
                        </td>
                        <td>
                            Jasa
                        </td>
                        <td>
                            Lembar
                        </td>
                        <td>
                            Rp500
                        </td>
                        <td>
                            1
                        </td>
                        <td class="aksiForData">
                            <span class="material-symbols-rounded">
                                visibility
                            </span>
                            <span class="material-symbols-rounded">
                                edit
                            </span>
                            <span class="material-symbols-rounded">
                                delete
                            </span>
                        </td>
                    </tr>
                </table>
                <div class="container__pagination">
                    <div class="container__paginationLeft">
                        <h4 class="jumlahHalaman">Halaman 1 dari 4</h4>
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
        <?php include 'layout/navBottom.php' ?>
    </section>
</body>

</html>