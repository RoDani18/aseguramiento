<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: login.php');
    exit();
}

require_once __DIR__ . '/../src/Middleware/AdminMiddleware.php';
$esAdmin = AdminMiddleware::esAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaDelight - Administración</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="https://static.vecteezy.com/system/resources/previews/004/854/343/non_2x/melting-pizza-logo-pizzeria-restaurant-with-melting-cheese-logo-icon-template-illustration-vector.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Estilos adicionales para los párrafos */
        .intro p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            padding: 0.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .intro p i {
            color: #d9534f; /* Color para los iconos */
            margin-right: 8px;
        }

        /* Estilos para el carrusel */
        .carousel {
            position: relative;
            width: 100%;
            max-width: 800px;
            margin: 2rem auto;
            overflow: hidden;
            perspective: 1000px; /* Añadir perspectiva para efecto 3D */
        }

        .carousel-inner {
            display: flex;
            transition: transform 0.5s ease-in-out;
            transform-style: preserve-3d;
        }

        .carousel-item {
            min-width: 100%;
            box-sizing: border-box;
            transition: transform 0.5s ease-in-out;
            transform: rotateY(0deg); /* Aplicar rotación 3D */
            backface-visibility: hidden; /* Ocultar el reverso */
        }

        .carousel-item img {
            width: 100%;
            display: block;
        }

        .carousel-controls {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
        }

        .carousel-button {
            background: rgba(0, 0, 0, 0.5);
            border: none;
            color: white;
            padding: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <img src="https://static.vecteezy.com/system/resources/previews/004/854/343/non_2x/melting-pizza-logo-pizzeria-restaurant-with-melting-cheese-logo-icon-template-illustration-vector.jpg" alt="Logo">
            </div>
            <ul class="menu">
                <li><a href="sucursales.php"><i class="fas fa-store"></i> Sucursales</a></li>
                <li><a href="empleados.php"><i class="fas fa-users"></i> Empleados</a></li>
                <li><a href="menus.php"><i class="fas fa-utensils"></i> Menú</a></li>
                <li><a href="pedidos.php"><i class="fas fa-receipt"></i> Pedidos</a></li>
                <li><a href="facturas.php"><i class="fas fa-file-invoice"></i> Facturas</a></li>
                <li><a href="horastrabajadas.php"><i class="fas fa-clock"></i> Horas Trabajadas</a></li>
                <li><a href="inventario.php"><i class="fas fa-box"></i> Inventario</a></li>
                <li><a href="movimientoinventario.php"><i class="fas fa-sync"></i> Movimientos Inventario</a></li>
                <?php if ($esAdmin): ?>
                    <li><a href="usuarios.php"><i class="fas fa-users-cog"></i> Usuarios</a></li>
                <?php endif; ?>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <?php if (isset($_SESSION['error_message'])): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; margin: 20px; border-radius: 8px; border: 1px solid #f5c6cb;">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($_SESSION['error_message']); ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
        
        <section class="intro">
            <h2><i class="fas fa-pizza-slice"></i> Bienvenidos a PizzaDelight</h2>
            <img src="https://i.gifer.com/5NvJ.gif" alt="Pizza GIF">
            <p><i class="fas fa-star"></i><strong>Descubre la Magia del Sabor en PizzaDelight</strong></p>
            <p><i class="fas fa-chef"></i> En PizzaDelight, nuestra pasión por la pizza no tiene límites. Desde 1995, hemos sido el lugar favorito para los amantes de la pizza en la ciudad. Cada pizza que preparamos es un testimonio de nuestra dedicación a la calidad y el sabor. Utilizamos solo ingredientes frescos y de la mejor calidad, y cada receta es cuidadosamente elaborada para ofrecerte una experiencia culinaria inigualable.</p>
            <p><i class="fas fa-mission"></i><strong>Nuestra Misión</strong></p>
            <p><i class="fas fa-hand-holding-heart"></i> En PizzaDelight, nos esforzamos por ser la primera opción en pizzas para nuestros clientes. Nos comprometemos a proporcionar productos deliciosos, un excelente servicio y un ambiente acogedor en cada visita. Nuestra misión es superar tus expectativas con cada bocado y ofrecerte un servicio que te haga sentir como en casa.</p>
            <p><i class="fas fa-users"></i><strong>¿Quiénes Somos?</strong></p>
            <p><i class="fas fa-user-tie"></i> Somos un equipo apasionado por la pizza, dirigido por nuestro fundador ficticio, <strong>Juan Pérez</strong>. Juan siempre soñó con crear un lugar donde las personas pudieran disfrutar de pizzas frescas y deliciosas en un ambiente amigable. Desde nuestros humildes comienzos, hemos crecido y evolucionado, manteniendo siempre nuestro enfoque en la calidad y el servicio.</p>
            <p><i class="fas fa-envelope"></i><strong>Contacto</strong></p>
            <p><i class="fas fa-phone"></i> ¿Tienes alguna pregunta o sugerencia? ¡Nos encantaría saber de ti! Puedes contactarnos a través de nuestro formulario en línea o visitarnos en nuestra pizzería en el corazón de la ciudad.</p>
            <div class="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item">
                        <img src="https://blog.papajohns.com.gt/hubfs/Blogs%202023/Marzo/Pizzas%20al%20Chilazo/Pizza%20Mediana%20de%20Pepperoni.jpg" alt="Peperoni">
                    </div>
                    <div class="carousel-item">
                        <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxITEhUTExIWFRUXGBcYGBcYFx0aFRcdFxcXFxgWFxcYHSggGBolHRcXITEhJSorLi4uFx8zODMtNygtLisBCgoKDg0OGxAQGzImHyYtLy0tLS81LS0tLS0tLi0tLS0tLystLy8tLS0tLy0tLS0tLy0tLS0tLS0tLS0tLS0tLf/AABEIALgBEQMBIgACEQEDEQH/xAAcAAABBQEBAQAAAAAAAAAAAAAFAgMEBgcAAQj/xABMEAACAQIEAgcEBgUJBgYDAAABAhEAAwQSITEFQQYTIlFhcYEykaGxFEJSwdHwByNikuEVFjNTcoKistIkQ5Oz0/E0VIPCw+JEY3P/xAAaAQADAQEBAQAAAAAAAAAAAAACAwQBAAUG/8QAMhEAAgECBAMGBQQDAQAAAAAAAAECAxEEEiExE0FRFGGBkaHwBSIyseEVUnHBM0LRI//aAAwDAQACEQMRAD8AIBqWGqMLtLD15dz1bD7PofI/KmLdyuvN2T5VES5TIGE4PTqXKgK9Po9MMJyPTqvUFXp5blcC0TVelh6hh6ULlCZYmZ68L1F62vGv1ljrEvrK4PUDrqScRXWCSCDNUa/dio5xZqNexciayzGRQE45ezP5CKEZqm8RuamhrXBUFbWR9Bg1/wCaSJCKa8e5FG+h3HsLYZ/pOH62YynQ5d57LaGdNd9KE9KOK2r2Ia5Zt9WhgBZk6c/Ce4UKpXV7+A+nKo63DyO37uREuYo8qh37pO5PvpRw9wgtlMDcxoPPurzC8Ou3PYRm8Y7P7x0pkILkXNQgrtkziyLbvXEGgVoA10A8yajq9WjjPRl3xN1s6qpYkbk+7QfGlWOjVse07N5Qo++mSpNvQ86HxHDwpxu9bL7ADCgk0b4ZwG/eUsiyBuSY2qenB7I2U/vH7iKca3bURsO6SfhNLeFk3dtE9X4rB/QnfvX5K1ibJHOoV0GrJfvWQYFtZOmo+6or4dT9Uegj5Viw8o8w18ThziyvmaiX3qyXMCncRUO/wUNs0emtHGDT1Gx+IUXvoDOIgi1YPerfBzUC1hnf2VJ+Xvq6fyZbFq0CM2XOBP8AaB22506ljuGnuFPsQvHJRslfV/dlXw3AH3ZsvlqffyotawYXvJiJO9FThgASzAAak8gB3k7UW4J0bvYlQ9q12DtcunIjf2RBZh45YPI0ahdkNXFya1ehXOrrqvv8w8T34f8Aeb/p11M4cuhL2iHUp4xI76dTEUIv6KT4j4ml2MWoRlNsEnZ5YMn9kBsp9Qaiozzq7KqtLLsF7t7sn886jC5UAX9N64XqpiIcQklyn1u0LS7Ty3aZcFoKLdpwXaGLepYv1xlgmLtK62hov1xxFadYIG9TFzE1BuYmhuKxZoXJIKMGwle4j3GmBxETqaA3cTO1eWLonXnzqapW/aerhvh7l9ehZxjhGhmmnxIiKCtb5j3/AMaba7cHOfOhjiL7jp/C2voY5xTEQaHWrbMSfAk+ABH4ipReSSwjbx2n8an8NFsi8dIWyT7Mf72yO7xoHK8tEXUo8Gir78wFiAV50Q6P4Mu2bLIHM6KPx8hTOLVGKwwInWOVHMLi1ACrAA2FOp0uJHURi8fwopQ1b9A5Z7Nvqy5ZCcxSYtk6alBodh7UxFOLdnQUKTEjzpF3ibBwgEaAzz5/hRTy0l3HjQjUrztzZZeIv+tuSQBnYe4kVEbFgbCfgKH2gSSxZmLGSWM0+FoIVlUV4nVMO6Tyz3FXL7HnHlWfcZ6QXy7W00ho0Esfz5VfmcDnUCzYsoSVQSdSTufE0yEknd6i2tLIqfRrAYg3hduK0QdWOup7jqKuRWkX75CkgZiBooIE+EnarNgbHDRaDXcRcZyJKpbKwfs9pTqNpzRRt53fYXKXDXNlayUtbQ5muuhc75WPV5uxnK9YF/by6T5fGgvHMRqlsHvY76jYabHnS5OyH0YOrNRQWwnEEccwFLiGEH2txzgxvUs3RVdwyk86J2wSBSadfNJpofisGqUU0x/E5HUo4DKdwdjT2GxdxEFtb14IogL11zKANlAzbco2qMLZr1wq6swHmY+dPzMiyrYk/ST9pv3j+Ne0K+lWv/Mp70rq7MzeE+gzxUxZaP2fXtCmOFvdbOttFaVMgqhMDmpcSpE7rBqxdMbEYVjkAOdADAky23fVYTBkidNdaVCPB0bHSqKcL/kd4bDPB7iflRQ8PTxFDcD+rYsVJ0jTzH4USTiVvnmHmPwolIVLV6Cf5P7jXHBsKkJjrR+uPXT51It3VOzKfIg/KjUgAabLDkabJNGstJNsd1FmOAxumvOtoo9hfs0N4wBbtl130AnbUxXZg4RzOxGxmLVB2j5DmfKgmIxk7+6olyWOYmT30nqj50uTUj2MNRjT1e4/buyad6yKh2mg071bHWNJAnlrMfI+6luOp6CmlqErGMERUlCG2qHwrgd6/n6s21yCTnuoh9A5BNMYe2ylpE7UqdJbo7tMG2k9QpcSpPDEGXE//wAP/ms0KtY1yCIUyIkjUeIyxr5zRPhdqQ2adRlIBIBAYESoMHVQdaV/j1YLedWXd9we9oHkK8VI2peJvojssEQfA6cvhSBiEP1h8vnRxlNLTY6dKlP6kiXh8cF9qlpika8YcHRYAM8hy5c/jT/A8Nau3FtNazl2Chs5ULO7Qu8CT6VrnDOjeHtxZQKLaAd2ZyRqWI1YnXenRTrLKzy8RUp4Od4rW3Pa33M8uP1SyQAcpiRp7PMgfnkKVxW3YSwXXH2rtyJFpFbtH7Ifl5sBWjdIMFbWy2VUYc0KhtOY15eBrF+kfB0s3sq6KwDrrsrax6aitjSVBNL35WJFXeKabdv4/ItccPOlDEHuihqXLS+1cHoZ+C0o8YsLoqsx8gB8TPwrFmeyG8Logmrk0+lpjQUcWvt/R4ePEhj8dBToTH3Pri2PML8UBPxrW7bsF0n3L33B9MHAk6DvOnxqDxDgt269trQQplMPMlteQX2gI3nmaa4R0W62/bGIvlkzAvoSco7TDMTOoBG1aHai+zNasPl9lQBCqo7K5Y8BRQtLVainN0pXjL0KTh+GsqxIzAzmKmT4ASdKg8WfFWUUoA67E5DnBJ5qNI5SPhWoY3gFwxktBFUQWZlE8yx5z+FA34YhVlGIUkz2fqjyY6T8PGqFTjbZIR2qTfzO68zMHu425uzAeYT5a0heB3GMu4n1Y/GKtqcNb7Le6PnUhOFt3e8/hSVCs+SRU8VCO3oVT+bg/rD+5/Guq5fyWf2fefwrqLhVuvvyA7aurJ3SXL9E9rNDoT2cuxOsTP8A2qVY4WhsWjGvVp/lFQ+lGEuthGFm2zXC1sqoGrRcViI5iAfSo69LMPYVLF43LdxEQMr22kdkcwNfOhxEG5XRFq42j1FYjh4FCMUwRiptZtAZEfI0RPSvBtteHqrj5rUbEXEuy6MGWNx4b70izW42F+YOXE4c723HiFkf4TUjDpgcwJu5SDMOjZfUMpBHgaqOGtJlUnLrO8+Hd51CHE4mMnkLxVv8WlUxoykrodWVOlJxlJ+RqHEcRh7qhUvYRCPrWstp/UBgD7qGjD3B7OIzeub7zWdNx6DDBvS6rj5RTlrjKMTAiATqLY27pIk+A1NE6FRCYyo8prxv/wANBb6SOat6fwFDeMPfa2UNsaldR5+cAeJ2qrWOOrBIJEb6MsfutUm10pPsi62ukZnIM8oYGhdOa5DYSgmmpLzHcOvV3F620WXNDJmKluWjAHn3TSDZ62WH6u2W0WczhSeRgZoHPSalr0vuXB1Ruhg4KwVSe1pvkB50dtLda2HPVRA3GXwA31JNC4yXIr7VbWy6b3XoBMNwu2vaDllb2cwg6ASTBImT31KOF0IUjLpOusgNlA8IL+4V7iMalsJZdc7nLlyiAJyqVzzoxbKO6M3hUjAcRw7aNauKJBkLmMjNBjLqNTp5Uuale7EqvKXyrWwLFpzsB6/96m4bg1y4rN11hMv1XuZGbSewDvVg4tew91QxGJLARK4UKPXIBPrVXTEKtwMlpyVM/rbZCdxzAGTpPrFKjK77hvEqW6M7B8DxNx0RU1cwG+oOZJbuAknyq5cP6L3LYILZyRPskBeZiD8+6mMN0lvFpv3JsZCMtm2BlYlYbSWK5c3M7irHhelPDGtAk3NNsyX1B9TbinKndfNYRUxtTaL8r/3YzjpNwG9auySHV9QwECQBIIJ3iPfQ23w1vrMB5a/hV56R8XtX0yop7JBU6x3GcwzbHSgCpp51zaWxTDEVXH5txzouLOHvrcuZjAYeRIgaASBBP5NajwrpBhFjt2wQB7QuBtdNyDWW9V+fhEnf+FPYIe2R4D/DyjnrWqbWqJq8VU1kzRuOdKMPBC3LfMmLTM3vYAVmnSu/axj2yqsMgIJAAzSQRpLRz99TR4g/DX8/jScFYXrdQDodT6cue/5muvOb3BpqFLVAPD8Jtg6pPmSfhMUXw2Fgdi3H9lY+Qo+qAbADyEV7mo+yRl9Tb8QZ4yT2QITBXD9X3kfjUheHPzYDy1+4UQk0vKabHDUo7IRLETfMZwGG6ts2bMYI7okRI10NGMHxIW9Rbk9+dp9SDQ8WjSupNNUIiZTb3YWxPHWb/dWh4lcze9iaG3sQzbn5Ae4aUnqTXdTRKK3AzchvNXmalkKN2HvFNNcQfXHvrXKK3ZyTeyHM1dSOvt/a/PurqziQ6o7JLoWKzczZR4jkRyPgKx79LeHIx7NsCtseqos/MVsHDMNlcaHXv8Aay/8ATIkYsev/ACrFDZpXDo2dS3cZw899aN0OH+xr/f8A8xqjdWDZZpOYMojlBB/D41eehp/2RfN/maTiHeHiVZbMCWcOxtoQObcwOSd5HfQU8PxUgi1mlhAKW3BJdVUc5kso8Zq1YLh4u20kEhWaQGCz2U31n3Gnb3BYvD9SpXK4Km4EIOgzQDrE89tKPD1Yxjr71Ox8HOtIq3HcJiWC9bgjZbXtdVkLkEA65QMomOZmO+gvUIoGcXROoOUAEEwCAT4Nz5VoP8gAS1q1bWYWMylUnchjJLabaDf1Ht0Mk8yI0m8CwOY6DsQwjvA1NPWIg3qyCVCSVynWMIjTDPy2tzv5Hb8xXiWgl4ayFZdSCsiQdQdquuF6PmzeGROxOoZ0JGwPslTuO7woPxngd3rmygFezEugOigeyW08q7jwvv8AY1UHZNLU7BcOyrZKjtAuWOgbUgCe1B0Hl6k0dwHD8S4QG7ca2YIWLhTSeZhR6E7VWuFcIupfRmChQZPbQ8u4NO+lajwmfoluPayCNfHb3UipV1eXXQop02qeZqzTt6b+gMucCvFRCZSCd3gGWV9Aubmin0jaoPELrYcL2VlidiRGX57/AAoxieI4i2hZlIA03U7kAemtRFL31Dm3m3HaCGCDB57abjwqSVRy0cH6FVDLCWaT08UBrXSS+wiNOfb8+8idjtUnhN83zczKOzGxOs5u8+FSbvDyLlr9UonPEKgmADy00qQbL25hMoMSUVZ3PJd9/jXJRW0PRD5ygoaPfVd2tvHYHi1cUE2iVYbcx7j+dajMMY1wNcBW0BsSskxqxC+PKilnrWgKtw/3X+4VoHQ7obauWQ+KRmLahSzrA5TBBnnr3itpylN5YrzJamSLzyfkZ7bGnnTgOlFelHD7eGxd21bBCKVgTJAZFaJJk6k70OCTGoHj76CSadilSTSfUSEjeTSMRjxYy5x/SMwGvMKmk8pzVLsLrvOvf3fGq5+kWyRawzA/Xu/K1FPoRUnZk+Im0vfeHm4gpPsx66++n8LikVs2p0g7eHjtWTHHXftuPJ2/GpnD7+JuGEusI11M8wPvqnsiWq0Ju030tc10cVTkvxFejiXdbHv/AIVTsBcYQKvlvA28s5TtO5/GkVKNdWyy9+TDz0luiKvEySQAkjcbkd3OnPp7+A9PxrzguCtsr3MvtuSup9lewvPnlJ/vUTGDt/ZFL4GIf+5kqtJO2UGfTLn2vgPwr03n+2ff+FFhhk+wvuFK6lfsr7hXLCVXvP7g9ogtogF3PNj7zSSBVi6sdw91egV3YG95en5N7UuSK2i6bVxt+B91WMrUTEMBRLAJczO1voBuqbuPuNdU/rvCva3sUep3aX0CvAuNJexQtrIKg5lI55Wqi/pqT/aVPn/y7P4VdeA49bmNVQolFIzZszEZObEAnUVVf0y2wbpJGqhSPUWVPhsafDWD1vr/AEa1lrRVraGX/UPr8MsfM1fehH/hR/af51VHa2MBMJ1vXsP28htrvrquaOW/PlVj6F3Yw395vupVdfJ4jpO5MwGGZmtIhUMVY9oSIKWy0jmNu7zqd01+jWb64iXS7+sWcwymCci5SCBPbEnmPDQNh+NWVKObjoUXKCimdbYVtZ0++gOP+huz3ZuktrGVIkCAO0CeVHQyqKT96i8XTqyquSWgQtdIGv2cQJuyGsmQwDzmIJDW10WPDah3D8RiFuC6hd7SsCRcuy4yN2zuJOhgfPek8CvpZGZbrZ2IzC2Dae31bZlYu6ZBME9kzVk4XjxxDHWlxAN9cjEZ4YwWtCHyoJAgnX7WtWZUrqx5+VvVMqXF+kb9dcayVKk6P1QDGYJkkTuOfcKFXOINcuM9yCWAkwB7IAHwFWfH8GsIxUYW43MQ7RBmJCiAYgxymvLHAA5A+i5V1Yk3GOUASxgMNYG25MClKtTjpYfHDVLZroj9BMBh7+JIu+0GU21DhSdHmNddQprWsNZs2UCuCFBCL2hznck8hWYYKzauXclxrVldMpZiIAgKNDkmI0mfOjbdFrjAGzdF63IIKMpUa+14x4a6d9RVq8c+un28yqnQlksmEOlWKtFyAjNaUMrZiwy3Eum2QF0DkEGNQOyar3DOM4myzW0s9daLubbDsmDLnQyYCqxj46Co3G+DZLzKthnjSVdsxMAMYmZzT9Ua7UvhXCXVs6WbyPoZKSYGkgsjZd99NxRcSEdff3Dy3pKNtb3v+LDuJ6R3rp2Fs2mIGXWCwAOpEHujX5VMwnF8Qvt3QSdAGCHmNe4efjXi4KwLVxNA6pncBAmQ9ZbVSGVRJKlgYMEsNNAaa+iot6/h0usCrMoE7ENuCwJ5d5iTTLK9+QyniYxp5XFNq9na/Xr/ACF+B8WufSbQe5FssMxUW/ZkA+kkDvGpExW1cLxmc3ALRVLRyhifaI3AWNIjv5ivmbDXMUjPmcF7ZU9WSgLLDFnEjtAELoJma0nifS3F4a9dtBusCZMzvLFQ6BlAVSuUaxoeWsSKYnCF37/skrSnWUbLXuSX2tcR00YNjsRB+sBM6yqKCPQgj0rrHR/FFVcWmIYSCMus6g7+NAOI8ca/da6bttXYgn9WY0AED9aDy3M0d4R0wxFlFQdQ+UQGIZTvMCC0DWAPCoppZm0ypOooJZdutg5wDo67rfDocwDJEg6wjrsd5A08YNZv+kFh1NgaDW7A8zb20q7cK6X4qyLgAttnYtJuuCJ3g9S01Q+lN43BbW71QK5zIuXDIcrvNkRsKootXT97iJZm3de7MozR+T/Crb+jxM9x7ZAhkJJgSCjLEGJHtGQNDAnaoo4VhiJhi39oR81o70O4VfXrHwwskhczBmh1WYBzZWABJ2Da6SNBFbqJ6In4co3k1oHbHDbaXiLlwAKEbuzZ2YASTpqsRrvR/GPCkDmIHfJIA+dVW9gMbecO+GVwYGZbq5SFY9xGxJ5Vblw19oJskNvGdYkSO/xNdZsCckrX3PbTFWCZDljRuQgeX31KLAdwqNhUxZAFzDQ0aw6RPh2qeuYW8wINgnke0v41mVi86HgK9rxcPiMoHUMAoj2k0A0GuemMUMUpAGEdp27dsemtzWtymXJNKBFD7l7FL7eEdZ2m5a19z1ExvFrlpC9zDkKokkXEMctlJNbY5O4XuPQ29dQyAwJ8xNLxuGusgz4ZSHAOU3F1DDMJWNo5VA+g3W1GFtATAJuLv3DsfKuys5SQ5lrq9/k3E/1Kf8T/AOteVmVhZ49S18Et9q2ZOwIkmNVOwPnWd/pruEXgBscoP7oPzUe6rr0JS5btYa3c3S2i+AypGhG9Un9OX9Kv/p/FX/Ck0klBpdSht8VN9DMQpZWgbazRLhN24q5VuMq7wI5+YoTZxBWYOhmRy2orwttBQ19IllBRlLUK4CzlYEGYMiUQ66d6eA0o7bwovKwuZWkAf0NkNvyZbQYGOYMihmEYTR3BOK8mpiKiejsWypQlq0P8L6GYRkdjbZiI16x+ZA5N40j+b2GtkMlqDl3zNOu+pNWXg9yLVzzX/MtAb90xvR1cRUVOPzPXvJ6VGLm9ECXwCKylVA7Q286Y4tbDQojfXnvyI5ik8Qv9oL3kbnx8aiYu8iKJYZ87yRrpCBQSNOTUNFTazFVSEUkiL9CFu3Aw1u4zzLEgmAI7KnQa6xNS+CcXTDMxCMsI+RWQZRcbsow1K6EzP7O060/gscjTLLovgB6++mCFAzqe1rqQpUaDTWQdyfHur0Y1r7nm1KFlYE2+JXDcVbALMNie0xO8ydBrzoyvH+KrAuEsugytkyn7IO23LxjuFVy+WQ9g666iVKzBMEc5qIl67zOcTs8n41rpxklovFag5mnre/dsXvBYjr0vq6LaAthSwBJJ62w0GfTn9apSdH7OKxTt1xtXDcuPpbLMO22pOYBSBlEeBqFd4G+HtvmjLdsqwKmVdOstQ43C66x+zFSuD4gjOUDAh7iNlywe0TqTrzBpNWbpQvFe9RkI8SW/vQM8b6P4M4S5eNx3u2UuZDGVswUiSqq3YLeIGh2g030pwTG9dUXwEJDdWLJLZiqkzckCPAd/nUbiGIudReBuXAhR+xIC6gzsJM+JNXDHW0OIcaA85iAAoJJnkAD7qR2mTpXaT1S9GMjh4wqKzfN/YzH6HcETaY+UfjFJawJhljwO9akvAlY5pYTGgbKvuUGfWahYro7YuEwjEc2JIC6czMLy7qRxEVcRNlAw1lI5jyJHyNVvpBcZWbKSdQNde/mR4d9asn6OWns4pAJ2Kyw9xGb3CgXHv0TYt5ZL1g6EksWQaFtAcp5RvA+dVYWooz1ZNiasXH5Xr+DMku3GWTcI8B761r9HhwoXFEEiz9GtdaxzzJujOde1t3elZte6IcRRR/st3c+yA3dHsk+NX3oPw+4mExqOjK7Ya12WUhpa7GxHhXoZ4uWjXgRSbcLNO/f/ACWzAYi31YFtv1cvlM7jrGiQddqfvsj+0Z7oIj1BqL0VtzhbKlTORiQUmO2+/dRW3hJkKhPPRGHyA1p9OrGyIq1N53/LI2FsgIwAUHKYMNm35QcpPpQ63avI1zW4AWDCcwABRR36CVajwwF3lbcejH5g08vDcS2qO3pcUaeQ9/v76Y5x5i1BlavY2/ELdO4OpYjTXY0OTieOnIt9XYN2ZtoApaWyk6ZtCNN4jXWrdf4DiTrmJPj1bfEmh17oveMZXtq2aYKsDJ78nKdTBrHVprmjY05PkDxj7lwKt3G21ugaqMOIE/8Ar67eHlScXg5sYkYjEIUFh2RkQWu2pXIhzXLk5jpy2oJxjoxjrT9YqreJ0dhcFo5huQraBQI0MRUXiNy+cLczE5YWQIaO0vtEAR8aByg+Y+NKd07Gm9ILgtWFurbNxlt2w8FRkUWwcxzETrAgSSSABVN4Zx641sN9HZQWdVeSbc6SM4Ag+EVZeN8QS3eQXS7Itu062xbJQ3OrgXLjAiSsDKs6EloJywP6G9IbaouFKJkJZiwUke0STlIAgdkazJNMTilqT5W+RC+nN9hffc/011XX6Fwv+qt/8E/6a6l9oo9TeHLoyLwi32kJnYRr4eVZn+nZz16L3qh93WD7607h0/q/DL8o++sv/TZrjrY//QpjzdxP+GpqWlPx/otks1WxlhQ1OsYgpbBG+bntFPJZ8K9uYMsvdXSqRejHRpShrHckWOL3O5PcfxohZ4/eGwT90/jVfXg7faHuojw3hJDqc23hSJ06HcV0q9S1pQ9S1cM4hxC7bu9XbdhlGqWpVTnU6tBA0B3qvcTx99dLtxx4ZvuWtJ6LYk28LeUMizkBzbmdo18KovG+H5rhOjeY+Fc40opGxxE3JqMUgJwhlu3SDIAEk6TuPGri/DsBkJe7dZgpIKlS3llC9rUbGqymAy7R6V5cLDnTFVg1ZICSqtayHbK27T6gXFK6TmQawQSNwR3aiinFrimzh1iItkmPZBZiYBqtYlSdyT868t468kScygRB3A7vjWShmXygObTWbkTWwJ+qxHxHuNOLZKdt17BGjCAN94by5VK4IFxLhLRysZJB9kACSxHIAcxpV4wXCrQUKp6xoiSBrOpKryXXx86mlKUV8yCbj/r+Cgs1x7ZyEuhU5UJ9mWQ9mdBqm3dz2qHcxjpeuMrZczE5WEad8d/j4VbcZgwlyAAuh0G3tHavDhEfRlDDxE0HbMnyyWnqP7Kp/NF2ZXF45iXBQhXQzMe0F01O5IArSOLcUS3ir2eC4uHLmI20iMx203AqqXOjVsyUZrZ8IMeWbUehFeca4Nir91rzut0tHMqQAICrJMAedGq2GqRcb29PwJ4NaEk9/fmaFwTjaXFHWX1QajKRruR7WQD3SfEVY7PE8KgCrdRQI1zjMdpknXUc6+fX4BeQyEu2z3rJ+KTXtnFYy2QFxO3JwCfXMCa2ODhLWMhNWUnujf26R4fPkF4DQEsSTbBMkDPEFoG06fNjG4G1dudaX7UiGnTQQIUSJAjU93uxzA9LeIWzp1b+pGnhBj8iiVvp1fgLcws/abMBn74XJMnzoHhKi2a8zoyjF3V0aZ9HtAgXLyksYRfrMdZULufMeJ5UnBXkbF4gqoyrYwy5RB//ACLmh5A+FZqOmVjMH+ivZZRo6ImeTIOpYaRp/ePhVn6EcabNjcQ1txCYQqrKczKbrQ2USdZnajw+GlGXzdGZXqXjo7+nM0C9i1QDNCjUhipyjXUlgCF9aE4vi+RmKXYykg7QOcMJpvAdLrN0DtAO0yAlzQkyR2gAY8+XpUJ0tdaTba3D+0oBUDTQ5H22j1FP4MoRTSERnFtqQct9KbbAJm7UaycoPodSPWoV7ETLKQpPNE+/MT7jQ88CJMQDGqsCpid11/JHlXW+CXNYTKQYMQA2gMjXxGvmNYpsZ9YsxwivpkiYnEMSutu8GH2buoP972gfU+VOP0qjS/Za2ftABl+YAHmZ8KH3Uu2kzMezzDZSR4TOvkd6S19REvZgmP6RANftDNHr8KFtt7BJQsELmJwV5lY3LQJ7Kku1liTrlGomRrAJ2od084ctvh+IeEB7ABC6wbqADOdSdfjQ/jFjA3v1dxsOsyxi4hUxAk5X0OvzqrjiGFw1jFWFY3Bct5FQXFuIj7K6AnSCwMgT2fCsjF5vp8d/fkHdtfU9ORqWJAzmULaW9QGIEWkJBy/nWqxxN2VxkW1kaR7N1jPdKZsvLei/SLiOHW4Eu3BbICGecG0CCQFJK6R5igVziOBAzF1MMAJDaggGRIERJkmYg0c6UnK+VsTSqJR3RK6lPtXP3rn+iupH85eH/wDmW/cT/qV1ZwX+1+ZvEXX0YWvYgrZkGCAsEb7jnWZdNybmJDMSx6sCWJYxmbSSdpNXHE4km2R4a+lUvpLrcXxX5MTS6U81J2HuGWqgSuF8KfXDCNqVbWplm1UkmVERbA7qk2sOe74VMtoKlW7dIbYWYYs2nCkAEDQnXumPmaau4QyZomiVzWq5t2OTAbYWmL2E08KOvbqPdtUUZM5lcu4LuqNcwncKstzDVGu4LnMVTCoAwHwO7fsYlHw4XrTKgN7LSJKnbeNwR51e8P8ApBFtGB4Yy4gnKVUwSd9smb0g+dVfD2st608bXE92YA/Amtewom23kKZKu4va5NVgtzM2xl68Q16z1LAEZd9C7NOvPtR/d5bCbhoNSOOJF4D9n/3PTNu0RrXlYh5ptnq4f/GidbUVKRajWSKmJUrGsdtrT7YRW9pQ3mAfnXlpan2koo3EzYKPRrCt/uFH9ns/5Ypl+hWHbY3F8mn/ADA1ZrdoU8LdUxrVVtJk8oxfIqH8xl2W8wn7Sg/IinuGdF8ThhcFjEKOsABlTpBJ7Opg67+6DrVvtprUm2ukVTTxdZc/RCJ04W1Rn38w3MTasMd82pY+eYAVKboYViMKojfK4Ab0rQMMmtSWWroYqo1rYknTjcz1ej5G2FceVw/6qQeFuCf1N4LGys0z6HWfurRbIECuFsVvbJ9EL4a6szPEdHAw7VjFif2rsecTQTEdEGB7KYmP2s8/Bd63O6wIgUybY7qbPFNOyQEV1Zhl3oi5Olu/HcTdJ5fsedIXoniQGVEftR7Vu4QYIImUiRGh3rdTaHdS0sjuoe1zelgtFqZnx3AX8UVJwzSoWWh1d4TLBGYACZ+FRMP0NvR/4VZJ3KpI07y0/HvrXEtivcnjRcep0XvxF/LsZv8AyBjP6pPcP9VdWkRXVnHqd3vxMtEx3id0i07AAlUYxMSQCQKp7XLl5g7qFgQAJ0HiTuauFxWKEkiIOg5+G2tCcVbHLaoablCDXU9iWWUkwYlqpVm1Tlu2Kl2rXhQN3NbGkWpFtKUtrwp5bYoFEy4kV6FmnVt+FOLb8KPIZmIjWSaQ1qiXVUnqK7IZmB30amb9gHSitxIqPcscx66/Lwo4xObBtvBCdRVowXGsiMChYxpqAD593xoMLdPFdDTHC+4DswLxHHs2Il4AYAADYQTz8Z+AolYobxPBhhTHCOLBIS6dASoc8oOgb05+/vqavh21mRXQqX+Ustq3UhUrrEfnY+VTLdqvOcShyPLFEbFR0s1ItitSsKk7kxBT60xap9aYhLH7a0+lMW6dU0+ImRLsDWpLLUK02tPtdqqDWUlmnccFvs0oW6YS6YAp9ZrVZgSuj2KWK4DSnJjlRpC2zwoTrSrY1r1HrjTEluA29jgKWorwUsUyKQLOyiurq6maAmK3WIQCTrPzqBctzU3l4+Zry7ZGlefuj2LkS3aqVbSuW3Um2lYkdcaCGnbdunVt09b0B0Bo1EFyGglLVacRNKWFPKPworA3EBaX1Z07qcVPzP8ACnV/OtdYHMQntUk2am5ddqWLXhR2Mzg1sOIme1O0fGaR1ZiipsydqdTBkq0DbUiRMe+tMzlav4f4/k/nxqv8cwWVg8dl9D4Hl8PlV4fCzrH5/PzpjEYBWUqQSCINGap2dyi4XHXsKYU57Z1yt7OupH7J8qtXCOkFm7AJyN9ljofJtj8D4UAxmFazc6u4JU+yY0YevxFRrvCCRNvX9nn6H8alrYaMtT2aGIpVllq6Pryf8ml2anCwGX1rKuHcXxFg5VcwPqOJUeEHVfSKNY7pddu2eqVBbLe2wYmRtlXTszrOpqPs8k7DpYCrmWW1uo0vSHE2nIW7mWTo4DDc89/jRfB9OHGlywD4o0f4WB+dVFRTyLTsiPSqYWjNax/r7Gh4PphhWjMXtn9pCfimajGF4th39i9bY92cT7iZrKVSn0t1ygiCp8Mpv6W0bDaXnTjLWW8IlWGUld9jHyom3E8Qu159+Zn/ADTTlT0PPqfDpKVlL36l9g0/auHnWdX+kGMX2boPgUQz65Zr3AdLcazQeqIG8oZ+D0GVxYD+F1nG+nvwNMBpU1no6ZYkfUtH+63+ulHpvif6q17m/wBVNzWEfpOIeyXmX9WpeYxWcnpvi/6qz7m/11x6a4o/VtjyU/eaxVEgv0bEvkvM0pRTiisw/njiT9YDyUUi70hxD6Z29Caaq0UZ+iV+bRqddWT/AEu9+372/GvK3tHcF+iS/evfiDQlPvbkV1dSIoS2eJbp9Vrq6iSBuKAr1RrXV1FYxseA/wC/4UoCurq0C47bSnVt11dWgtj9hioOm+m3Lw7q8y17XVgJ6LdSLSkHT8jmPuryuokgWz1rMk6b00cPXV1FYxMZxnC0uoUdZB948QeRqqYzg93DkkDPbkww3EfaHLz28tq6uokbGbTEmyl0dtR57EeRqNd6PNvbObwOh9+x+FdXUM4Jl1HG1qP0PTpy9/wQL2FdDDKVPiPkedKRa8rqlkrOx9Pha7rUlNrcfRakWxXldQoa2S8PoaI3kMA9/wDCurqdDYlquzQxixr6CpOEUBCa6uruZz+lER1pISurqBjrjtq3U02R3V1dXITUk7nC0O6nraV1dXCZNkjSurq6jEXP/9k=" alt="Pizza 2">
                    </div>
                    <div class="carousel-item">
                        <img src="https://www.guatemala.com/fotos/2020/01/Pizzerias-en-Antigua-Guatemala-885x500.jpg" alt="Pizza 3">
                    </div>
                </div>
                <div class="carousel-controls">
                    <button class="carousel-button" id="prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="carousel-button" id="next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            
        </section>
    </main>

    <footer>
        <p>&copy; 2024 PizzaDelight. Todos los derechos reservados.</p>
    </footer>

    <script>
        const prevButton = document.getElementById('prev');
        const nextButton = document.getElementById('next');
        const carouselInner = document.querySelector('.carousel-inner');
        let index = 0;
        const totalItems = document.querySelectorAll('.carousel-item').length;

        function showSlide(slideIndex) {
            const offset = -slideIndex * 100;
            carouselInner.style.transform = `translateX(${offset}%)`;
        }

        prevButton.addEventListener('click', () => {
            index = (index > 0) ? index - 1 : totalItems - 1;
            showSlide(index);
        });

        nextButton.addEventListener('click', () => {
            index = (index < totalItems - 1) ? index + 1 : 0;
            showSlide(index);
        });

        // Optional: Auto-slide
        setInterval(() => {
            nextButton.click();
        }, 5000);
    </script>
</body>
</html>
