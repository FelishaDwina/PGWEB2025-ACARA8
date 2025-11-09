<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web GIS Kabupaten Sleman</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f9f9f9;
        }

        header {
            background-color: #ffb6c1;
            padding: 20px 0;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 30px;
            margin: 0;
            color: #333;
        }

        header h2 {
            font-size: 18px;
            margin: 5px 0 0 0;
            color: #444;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 20px;
            padding: 10px;
        }

        table {
            border-collapse: collapse;
            border: 1px solid #000;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        #map {
            width: 600px;
            height: 400px;
            border: 1px solid #888;
        }

        /* Marker pink custom (tanpa PNG) */
        .pink-marker {
            width: 20px;
            height: 20px;
            background-color: #f9007cff; /* hot pink */
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            border: 2px solid white;
            box-shadow: 0 0 2px rgba(0,0,0,0.5);
        }

        .pink-marker::after {
            content: "";
            width: 10px;
            height: 10px;
            background: white;
            position: absolute;
            top: 4px;
            left: 4px;
            border-radius: 50%;
        }
    </style>
</head>
<body>

    <header>
        <h1>Web GIS</h1>
        <h2>Kabupaten Sleman</h2>
    </header>

    <?php
    // Koneksi ke database
    $conn = new mysqli("localhost", "root", "", "pgweb_acara8");
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM data_kecamatan";
    $result = $conn->query($sql);

    echo "<div class='container'>";
    echo "<div class='table-container'>";
    echo "<a href='input/index.html'>Input</a><br><br>";

    $markerData = [];

    if ($result->num_rows > 0) {
        echo "<table>
            <tr>
                <th>Kecamatan</th>
                <th>Longitude</th>
                <th>Latitude</th>
                <th>Luas</th>
                <th>Jumlah Penduduk</th>
                <th colspan='2'>Aksi</th>
            </tr>";

        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>".$row["kecamatan"]."</td>
                <td>".$row["longitude"]."</td>
                <td>".$row["latitude"]."</td>
                <td>".$row["luas"]."</td>
                <td align='right'>".$row["jumlah_penduduk"]."</td>
                <td><a href='delete.php?id=".$row['id']."'>hapus</a></td>
                <td><a href='edit/index.php?id=".$row['id']."'>edit</a></td>
            </tr>";

            $markerData[] = $row;
        }

        echo "</table>";
    } else {
        echo "Tidak ada data.";
    }

    echo "</div>";
    echo "<div id='map'></div>";
    echo "</div>";

    $conn->close();
    ?>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([-7.801194, 110.364917], 11);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var data = <?php echo json_encode($markerData); ?>;

        // Buat icon custom warna pink
        var pinkIcon = L.divIcon({
            className: 'pink-marker',
            iconSize: [20, 20],
            popupAnchor: [0, -10]
        });

        // Tambahkan marker ke peta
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
