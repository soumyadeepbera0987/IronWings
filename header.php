<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Iron-Wings Home</title>
    <link rel="stylesheet" href="/jnr/css/style_home.css">
    <link rel="stylesheet" href="/jnr/css/style_jets.css">
    <link rel="stylesheet" href="/jnr/css/header.css">
    <link rel="stylesheet" href="/jnr/css/footer.css">
    <link rel="stylesheet" href="/jnr/css/base.css">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Oxygen">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/jnr/css/background.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
</head>
<body>
     <header>

        <!-- Main navbar -->
        <glass-element class="top-nav-glass"
            css-size
            radius="24"
            depth="5"
            blur="3"
            strength="40"
            chromatic-aberration="2"
            background-color="rgba(0, 0, 0, 0.23)">

             <nav>
                <a class="logo" href="/jnr/index.php">IronWings</a>

                <button class="hamburger" id="hamburger-btn"
                    aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <div class="nav-links" id="nav-links">
                    <a href="/jnr/index.php">Home</a>
                    <a href="/jnr/jets/Jets.php">Jets</a>
                    <a href="#">Props</a>
                    <a href="#">Helis</a>
                    <glass-element class="login-btn"
                        css-size
                        radius="24"
                        depth="1"
                        blur="0"
                        strength="40"
                        chromatic-aberration="1"
                        background-color="rgba(0, 255, 26, 0.54)">

                        <a href="/jnr/login.php">Login</a>

                    </glass-element>
                </div>
            </nav>

        </glass-element>

        <!-- Sidebar -->
        <glass-element class="sidebar"
            id="sidebar"
            css-size
            radius="24"
            depth="6"
            blur="1"
            strength="45"
            chromatic-aberration="1"
            background-color="rgba(0, 0, 0, 0.12)">

            <div class="sidebar-links">
                <a href="/jnr/index.php">HOME</a>
                <a href="/jnr/jets/Jets.php">JETS</a>
                <a href="#">PROPELLERS</a>
                <a href="#">HELICOPTERS</a>
                <a href="/jnr/login.php">LOGIN</a>
            </div>

        </glass-element>

        <div class="overlay" id="overlay"></div>

    </header>





    <video class="bg-video" autoplay muted loop playsinline>
        <source src="/jnr/bg-clouds.webm" type="video/webm">
    </video>
