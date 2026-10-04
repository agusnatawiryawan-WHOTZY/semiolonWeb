<?php
$conn = mysqli_connect('localhost', 'root', '', 'semicolon_project');
function ambilData($tabel, $keyword,$idUpdate)
{
    global $conn;
    $arrData = [];
    $query = '';
    if (isset($keyword)) {
        $query = "SELECT * FROM {$tabel} WHERE tipe = '{$keyword}'";
    }elseif(isset($idUpdate)){
        $query = "SELECT * FROM `$tabel` WHERE id_layanan = {$idUpdate}";
    }
     else {
        $query = "SELECT * FROM {$tabel}";
    }
    $result = mysqli_query($conn, $query);

    while ($dataAmbil = mysqli_fetch_assoc($result)) {
        if (!empty($dataAmbil) && isset($dataAmbil)) {
            $arrData[] = $dataAmbil;
        }
    }
    return $arrData;
}

function insertData($tabel, $data, $files)
{
    global $conn;
    $message = '';
    $maxMb = 2 * 1024 * 1024;
    $namaLayanan = $data['namaLayanan'];
    $tipeLayanan = $data['tipeBarang&Jasa'];
    $satuanLayanan = $data['satuanLayanan'];
    $hargaLayanan = $data['hargaLayanan'];
    $stokLayanan = $data['inputLayananStok'];
    if (isset($files)) {
        $files = $_FILES['fotoBarangFile'];
        if ($files['type'] !== 'image/jpg' && $files['type'] !== 'image/jpeg' && $files['type'] !== 'image/png') {
            $message = '
            <script>
            alert("Foto Harus Berupa JPG/JPEG Dan PNG")
            </script>
            ';
        } elseif ($files['size'] > $maxMb) {
            $message = "
            <script>
            alert('Foto Maksimal 2Mb')
            </script>
            ";
        } else {
            $fotoRealName = basename($files['name']);
            $fotoDirect = 'uploads/' . $fotoRealName;
            $fotoUploads = move_uploaded_file($files['tmp_name'], $fotoDirect);
            $query = "INSERT INTO {$tabel} VALUES(NULL,'$namaLayanan','$hargaLayanan',NULL,'$tipeLayanan','$fotoRealName','$satuanLayanan','$stokLayanan')";
            $result = mysqli_query($conn, $query);
            $message = "
    <script>
    alert('Data Barang berhasil dimasukkan')
    </script>";
        }
    } else {
        $query = "INSERT INTO {$tabel} VALUES(NULL,'{$namaLayanan}','{$hargaLayanan}',NULL,'{$tipeLayanan}',NULL,'{$satuanLayanan}','{$stokLayanan}')";
        $result = mysqli_query($conn, $query);
        $message = "
    <script>
    alert('Data layanan berhasil dimasukkan')
    </script>";
    }
    return $message;
}

function searchData($tabel, $keyword)
{
    global $conn;
    $arrSearchData = [];
    $query = "SELECT * FROM `$tabel` WHERE tipe LIKE '%$keyword%' OR nama_layanan LIKE '%$keyword%' ";
    $result = mysqli_query($conn, $query);

    while ($dataSearch = mysqli_fetch_assoc($result)) {
        if ($dataSearch) {
            $arrSearchData[] = $dataSearch;
        }
    }
    return $arrSearchData;
}

function deleteData($tabel, $id)
{
    global $conn;
    $message = '';
    $queryDelete = "DELETE FROM `$tabel` WHERE id_layanan = '{$id}'";
    $resultDel= mysqli_query($conn,$queryDelete);

    if (mysqli_affected_rows($conn) >=0) {
        $message = '
   <script>
   alert("Data berhasil dihapus")
   </script>
    ';
    }
    else{
        $message = '
   <script>
   alert("Data tidak berhasil dihapus")
   </script>
    ';
    }
    return $message;
}
