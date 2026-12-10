
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MediFind | Find Medicines Near You</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/ui-3d.js" defer></script>
</head>

<body>

    <!-- Navigation -->
    <header>
        <nav>
            <a href="index.php" class="brand">
                <span class="brand-mark">+</span>
                <span>MediFind</span>
            </a>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#about">About</a></li>
            </ul>

            <div>
                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="profile.php" class="btn-outline">My Profile</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-outline">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-orb orb-1" aria-hidden="true"></div>
        <div class="hero-orb orb-2" aria-hidden="true"></div>
        <div class="hero-pill-3d" aria-hidden="true"></div>

        <div class="hero-inner">
            <span class="hero-badge">Local Pharmacy Stock &amp; Reservations</span>
            <h1>Find Medicines Near You</h1>

            <p>
                Search for medicines and discover nearby pharmacies with real-time availability.
            </p>

            <form class="search-bar-3d" action="customer/search.php" method="GET">
                <input
                    type="search"
                    name="medicine"
                    placeholder="Enter medicine name (e.g. Paracetamol)..."
                    required
                >

                <button type="submit">Search</button>
            </form>
        </div>
    </section>

    <!-- Features -->
    <section id="features">
        <h2 class="section-heading">Our Features</h2>
        <p class="section-subheading">Simple, fast tools to locate and reserve the medicines you need.</p>

        <div class="features-grid">
            <div class="feature-card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128269;</div>
                <h3>Medicine Search</h3>
                <p>Search medicines by name and compare prices across local stores.</p>
            </div>

            <div class="feature-card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128205;</div>
                <h3>Nearby Pharmacies</h3>
                <p>Discover verified pharmacies around you with instant map directions.</p>
            </div>

            <div class="feature-card tilt-3d">
                <div class="icon-3d" aria-hidden="true">&#128138;</div>
                <h3>Live Availability</h3>
                <p>Check pharmacy-reported stock and submit pickup reservations easily.</p>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about">
        <div class="about-card card-3d">
            <h2>About MediFind</h2>
            <p>
                MediFind connects customers with local pharmacies to make medicine availability
                easier to discover and reserve without unnecessary trips.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?= date('Y') ?> MediFind. All rights reserved.</p>
        <p style="margin-top:10px;">
            <a href="privacy.php">Privacy Policy</a> |
            <a href="terms.php">Terms of Service</a> |
            <a href="cookie_policy.php">Cookie Policy</a>
        </p>
    </footer>

    <!-- Cookie Consent Banner -->
    <div id="cookie-banner" style="display: none;">
        <p>We use essential cookies to keep you logged in. By using MediFind, you agree to our <a href="cookie_policy.php">Cookie Policy</a>.</p>
        <button onclick="acceptCookies()">Got it!</button>
    </div>

    <script>
        function acceptCookies() {
            localStorage.setItem('cookiesAccepted', 'true');
            document.getElementById('cookie-banner').style.display = 'none';
        }

        window.onload = function() {
            if (!localStorage.getItem('cookiesAccepted')) {
                document.getElementById('cookie-banner').style.display = 'flex';
            }
        }
    </script>
</body>
</html>

