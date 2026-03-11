<!DOCTYPE html>
<html lang="es">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/estilo.css">

<style>
body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    overflow:hidden;
}

.hero{
    position: relative;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}


#videoFondo{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
}

/* BOTÓN */
.btn-jugar{
    position: relative;
    z-index: 2;
    background: linear-gradient(45deg, #ffcc00, #ff9800);
    padding: 18px 55px;
    font-size: 24px;
    font-weight: bold;
    border-radius: 60px;
    text-decoration: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    transition: 0.3s ease;
    animation: flotar 2s infinite ease-in-out;
}

.btn-jugar:hover{
    transform: scale(1.15);
}

@keyframes flotar{
    0%{ transform: translateY(0px); }
    50%{ transform: translateY(-10px); }
    100%{ transform: translateY(0px); }
}
</style>
</head>

<body>

<section class="hero">

    <video id="videoFondo" autoplay loop muted playsinline>
        <source src="img/fondo.mp4" type="video/mp4">
        Tu navegador no soporta el video.
    </video>

    <a href="juego.php" class="btn-jugar">Jugar</a>

</section>

<script>
const video = document.getElementById("videoFondo");


video.play().catch(()=>{});
</script>

</body>
</html>