<?php 
$conn = mysqli_connect('localhost','root',NULL,'semicolon_project');
function ambilData($tabel,$keyword){
    global $conn;
    $arrData=[];
    $query ='';
    if($keyword){
        $query= "SELECT * FROM {$tabel} WHERE tipe = {$keyword}";
    }
    else{
        $query ="SELECT * FROM {$tabel}";
    }
    $result = mysqli_query($conn,$query);

    while($dataAmbil = mysqli_fetch_assoc($result)){
        if($dataAmbil){
            $arrData[]=$dataAmbil;
        }
    }
    return $arrData;
}
?>