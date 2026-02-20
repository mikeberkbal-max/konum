<?php
if(isset($_GET['lat']) && isset($_GET['lon'])) {
    $lat = $_GET['lat'];
    $lon = $_GET['lon'];
    $harita_linki = "https://www.google.com/maps?q={$lat},{$lon}";
    
    $mesaj = "TAM KONUM (GPS): $harita_linki\n--------------------------\n";
    file_put_contents("loglar.txt", $mesaj, FILE_APPEND);
}
?>