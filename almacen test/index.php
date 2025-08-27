<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Almacén Online</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,500;0,700;0,900;1,800&family=Share+Tech&display=swap" rel="stylesheet">
</head>
<body>

    <header class="share-tech-regular">
        <h1 class="navbar-title">Almacén Online</h1>
        <nav class="navbar">
            <!-- <div class="navbar-icon"> -->
                <!-- Usando Font Awesome CDN para un ícono de barra de navegación
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
                <i class="fas fa-store" aria-hidden="true" style="font-size:32px;"></i> -->
            <!-- </div> -->
            <div class="navbar-hamburger">
                <!-- Usando Font Awesome CDN para un ícono de barra de navegación -->
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
                <a href="tareas.html">
                    <i class="fas fa-store" aria-hidden="true" style="font-size:32px; color: #181818;" onclick="toggleMenu()"></i>
                </a>
                </i>
            </div>
        </nav>
    </header>
    

    <div class="filters">

        <div class="filter-section"> <!--selección por precios-->
            <label for="filter">Ordenar por:</label>
            <select id="filter" onchange="sortItems()">
                <option value="defaut">Precio: Alto a Bajo</option>
                <option value="price-asc">Precio: Bajo a Alto</option>
            </select>
        </div>

        <div class="filter-section"> <!--selección por categorías-->
            <label for="category">Filtrar por categoría:</label>
            <select id="category" onchange="filterItems()">
                <option value="all">Todas</option>
                <option value="Electrónica">Electrónica</option>
                <option value="Hogar">Hogar</option>
                <option value="Deportes">Deportes</option>
            </select>
        </div>
    </div>
        

    <section id="product-list">
        <div class="product-card" data-category="Electrónica" data-price="1200">
            <img src="images/smartphone.jpg" alt="Smartphone">
            <span>Smartphone</span>
            <span>$1200</span>
        </div>
        <div class="product-card" data-category="Hogar" data-price="300">
            <img src="images/batidora.jpg" alt="Batidora">
            <span>Batidora</span>
            <span>$300</span>
        </div>
        <div class="product-card" data-category="Deportes" data-price="150">
            <img src="images/pelota.jpg" alt="Pelota de fútbol">
            <span>Pelota de fútbol</span>
            <span>$150</span>
        </div>
        <div class="product-card" data-category="Electrónica" data-price="800">
            <img src="images/tablet.jpg" alt="Tablet">
            <span>Tablet</span>
            <span>$800</span>
        </div>
        <div class="product-card" data-category="Hogar" data-price="50">
            <img src="images/vela.jpg" alt="Vela aromática">
            <span>Vela aromática</span>
            <span>$50</span>
        </div>
        <div class="product-card" data-category="Deportes" data-price="500">
            <img src="images/bicicleta.jpg" alt="Bicicleta">
            <span>Bicicleta</span>
            <span>$500</span>
        </div>
    </section>
    <script src="script.js"></script>
</body>
</html>
