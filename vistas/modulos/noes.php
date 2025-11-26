<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Sitio Web</title>
    <!-- Estilos CSS básicos -->
    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        header {
            background-color: #2E7D32;
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        nav {
            background-color: #388E3C;
            padding: 10px 0;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 20px;
        }

        footer {
            background-color: #2E7D32;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        h1,
        h2,
        h3 {
            margin-bottom: 15px;
        }

        p {
            margin-bottom: 10px;
        }

        button {
            background-color: #2E7D32;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background-color: #1B5E20;
        }
    </style>
</head>

<body>

    <header>
        <h1>Bienvenido a Mi Sitio Web</h1>
    </header>

    <nav>
        <a href="#">Inicio</a>
        <a href="#">Servicios</a>
        <a href="#">Nosotros</a>
        <a href="#">Contacto</a>
    </nav>

    <main class="container">
        <h2>Sobre Nosotros</h2>
        <p>Este es un ejemplo de plantilla HTML y CSS básica. Puedes usarla como base para tu sitio web.</p>

        <h2>Servicios</h2>
        <p>Agrega aquí los servicios que ofreces o cualquier otra información relevante.</p>

        <button>Contáctanos</button>
    </main>

    <footer>
        <p>© 2025 Mi Sitio Web. Todos los derechos reservados.</p>
    </footer>

</body>

</html>