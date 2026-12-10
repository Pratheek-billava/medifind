<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: ../login.php");
    exit;
}

$stmt = $conn->prepare("SELECT pharmacy_id, latitude, longitude FROM pharmacies WHERE user_id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $stmt->fetch();
$p_id = $pharmacy['pharmacy_id'];

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $lat = trim($_POST['latitude'] ?? '');
    $lng = trim($_POST['longitude'] ?? '');

    if ($lat !== '' && $lng !== '') {
        try {
            $stmt = $conn->prepare("UPDATE pharmacies SET latitude = ?, longitude = ? WHERE pharmacy_id = ?");
            $stmt->execute([$lat, $lng, $p_id]);
            $message = "Location updated successfully!";
            $pharmacy['latitude'] = $lat;
            $pharmacy['longitude'] = $lng;
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please provide both latitude and longitude.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Location | MediFind Pharmacy</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ui-3d.js" defer></script>
    <style>
        main {
            max-width: 720px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }
        .form-card {
            padding: 34px;
            border-top: 5px solid #0d9488;
        }
        h1 { color: #0f766e; margin-top: 0; margin-bottom: 16px; font-size: 26px; }
        .geo-btn { width: 100%; margin-top: 10px; }
        .map-preview {
            margin-top: 22px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }
        .current-location {
            background: #f0fdfa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #99f6e4;
        }
        .current-location strong { color: #0f766e; }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="nav-flex">
            <a href="dashboard.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind Pharmacy</span>
            </a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="form-card">
            <h1>Set Pharmacy Location</h1>

            <?php if ($message): ?>
                <div class="msg-box"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if ($pharmacy['latitude'] && $pharmacy['longitude']): ?>
                <div class="current-location">
                    <strong>Current Location:</strong> <?= htmlspecialchars($pharmacy['latitude']) ?>, <?= htmlspecialchars($pharmacy['longitude']) ?>
                    <br>
                    <a href="https://www.google.com/maps?q=<?= $pharmacy['latitude'] ?>,<?= $pharmacy['longitude'] ?>" target="_blank" style="color: #0d9488; font-weight: 600;">View on Google Maps →</a>
                </div>
            <?php endif; ?>

            <button type="button" class="geo-btn" onclick="getLocation()">📍 Use My Current Location</button>

            <form method="POST" id="locationForm">
                <label>Latitude</label>
                <input type="text" name="latitude" id="latitude" value="<?= htmlspecialchars($pharmacy['latitude'] ?? '') ?>" placeholder="e.g. 28.6139" required>

                <label>Longitude</label>
                <input type="text" name="longitude" id="longitude" value="<?= htmlspecialchars($pharmacy['longitude'] ?? '') ?>" placeholder="e.g. 77.2090" required>

                <button type="submit">Save Location</button>
            </form>

            <div id="mapPreview" class="map-preview" style="display: none;">
                <iframe id="mapFrame" width="100%" height="300" style="border:0;" loading="lazy"></iframe>
            </div>

            <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        </div>
    </main>

    <script>
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                    updateMapPreview();
                }, function(error) {
                    alert('Unable to get location. Please enter coordinates manually.');
                });
            } else {
                alert('Geolocation is not supported by your browser.');
            }
        }

        function updateMapPreview() {
            const lat = document.getElementById('latitude').value;
            const lng = document.getElementById('longitude').value;
            if (lat && lng) {
                const iframe = document.getElementById('mapFrame');
                iframe.src = 'https://www.openstreetmap.org/export/embed.html?bbox=' + (parseFloat(lng)-0.01) + ',' + (parseFloat(lat)-0.01) + ',' + (parseFloat(lng)+0.01) + ',' + (parseFloat(lat)+0.01) + '&layer=mapnik&marker=' + lat + ',' + lng;
                document.getElementById('mapPreview').style.display = 'block';
            }
        }

        document.getElementById('latitude').addEventListener('change', updateMapPreview);
        document.getElementById('longitude').addEventListener('change', updateMapPreview);
        updateMapPreview();
    </script>
</body>
</html>