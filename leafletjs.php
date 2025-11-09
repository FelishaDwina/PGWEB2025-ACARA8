<!DOCTYPE html>
<html>
<head>
    <title>Leaflet Marker Pink dari Database</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        html, body {
            margin: 0;
            height: 100%;
        }
        #map {
            height: 100vh;
            width: 100%;
        }
    </style>
</head>
<body>

<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<?php
// Koneksi database
$conn = new mysqli("localhost", "root", "", "pgweb_acara8");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT kecamatan, latitude, longitude, luas, jumlah_penduduk FROM data_kecamatan";
$result = $conn->query($sql);

$markerData = [];
while ($row = $result->fetch_assoc()) {
    $markerData[] = $row;
}
?>

<script>
// Inisialisasi peta
var map = L.map('map').setView([-7.801194, 110.364917], 12);

// Basemap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap'
}).addTo(map);

// Definisikan icon pink
var pinkIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-rose.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

// Ambil data dari PHP
var data = <?php echo json_encode($markerData); ?>;

// Tambahkan marker pink ke peta
data.forEach(function(item){
    L.marker([item.latitude, item.longitude], { icon: pinkIcon })
        .addTo(map)
        .bindPopup(
            "<b>Kecamatan:</b> " + item.kecamatan + "<br>" +
            "Lat: " + item.latitude + "<br>" +
            "Lng: " + item.longitude + "<br>" +
            "Luas: " + item.luas + "<br>" +
            "Jumlah Penduduk: " + item.jumlah_penduduk
        );
});
</script>

</body>
</html>
