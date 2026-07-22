  <?php
require 'auth.php';
//=========================================
// INICIO DE SESIÓN
//=========================================

session_start();


//=========================================
// VERIFICAR USUARIO LOGUEADO
//=========================================

if (!isset($_SESSION['id'])) {

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Farmacia Bisang - Inicio</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>

        body{
            background: linear-gradient(135deg,#eef6ff,#dbeafe);
            min-height:100vh;
        }

        .titulo{
            color:#0f4c81;
            font-weight:800;
            font-size:3rem;
            text-shadow:2px 2px 10px rgba(0,0,0,0.1);
        }

        .subtitulo{
            color:#4b5563;
        }

        .tarjeta{
            border:none;
            border-radius:25px;
            background:white;
            box-shadow:0 10px 25px rgba(0,0,0,0.12);
            transition:0.4s;
            overflow:hidden;
        }

        .tarjeta::before{
            content:"";
            display:block;
            height:8px;
            background:linear-gradient(90deg,#0f4c81,#3b82f6);
        }

        .tarjeta:hover{
            transform:translateY(-10px);
            box-shadow:0 15px 35px rgba(0,0,0,0.2);
        }

        .tarjeta h5{
            color:#0f4c81;
            font-weight:bold;
            margin-top:15px;
        }

        .icono{
            font-size:65px;
            margin-top:10px;
        }

        .descripcion{
            color:#6b7280;
            margin-top:10px;
        }

        .boton{
            width:100%;
            padding:15px;
            font-size:18px;
            font-weight:bold;
            border-radius:50px;
            transition:0.3s;
        }

        .btn-productos{
            background:#0f4c81;
            color:white;
        }

        .btn-productos:hover{
            background:#0c3d66;
            color:white;
            transform:scale(1.03);
        }

        .btn-ventas{
            background:#009688;
            color:white;
        }

        .btn-ventas:hover{
            background:#00796b;
            color:white;
            transform:scale(1.03);
        }

        footer{
            text-align:center;
            margin-top:60px;
            color:#4b5563;
            padding:20px;
        }

        hr{
            border:1px solid #bfd8ff;
        }

    </style>

</head>

<body>

<!--=====================================
            NAVBAR
=====================================-->

<?php include "navbar.php"; ?>


<!--=====================================
        CONTENIDO PRINCIPAL
=====================================-->

<div class="container mt-5">

    <h1 class="text-center titulo">
        🏥 Farmacia Bisang
    </h1>

    <h4 class="text-center subtitulo mb-5">
        Bienvenido 
    </h4>

    <!--=====================================
                TARJETAS
    =====================================-->

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card tarjeta p-4 text-center">

                <h5>Catálogo</h5>

                <div class="icono">💉</div>

                <p class="descripcion">
                    Consulta y administra todos los productos farmacéuticos.
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card tarjeta p-4 text-center">

                <h5>Facturación</h5>

                <div class="icono">💳</div>

                <p class="descripcion">
                    Registra ventas y genera comprobantes fácilmente.
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card tarjeta p-4 text-center">

                <h5>Inventario</h5>

                <div class="icono">📦</div>

                <p class="descripcion">
                    Controla el stock y evita faltantes de productos.
                </p>

            </div>

        </div>

    </div>


    <!--=====================================
                BOTONES
    =====================================-->

    <div class="row mt-3">

        <div class="col-md-6 mb-3">

            <a href="medicamentos.php"
               class="btn btn-productos boton">

                💉 Administrar Productos

            </a>

        </div>

        <div class="col-md-6 mb-3">

            <a href="ventas.php"
               class="btn btn-ventas boton">

                💳 Nueva Venta

            </a>

        </div>

    </div>

</div>


<!--=====================================
            FOOTER
=====================================-->

<footer>

    <hr>

    <p>
        Farmacia Bisang © 2026
        <br>
        Sistema de Gestión Farmacéutica
    </p>

</footer>

</body>

</html>