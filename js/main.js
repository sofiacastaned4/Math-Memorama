// main.js

document.addEventListener("DOMContentLoaded", () => {
    const tablero = document.getElementById("tablero");
    const reiniciarBtn = document.getElementById("reiniciar");
    const intentosSpan = document.getElementById("intentos");
    const tiempoSpan = document.getElementById("tiempo");
    const jugadornombre = document.getElementById("jugadornombre");

    let cartas = [];
    let cartasVolteadas = [];
    let intentos = 0;
    let paresEncontrados = 0;
    let tiempo = 0;
    let timer;
    let bloqueado = false;

    const pares = [
        ["img/carta1.jpeg", "img/carta2.jpeg"],
        ["img/carta3.jpeg", "img/carta4.jpeg"],
        ["img/carta5.jpeg", "img/carta6.jpeg"],
        ["img/carta7.jpeg", "img/carta8.jpeg"],
        ["img/carta9.jpeg", "img/carta10.jpeg"],
        ["img/carta11.jpeg", "img/carta12.jpeg"],
        ["img/carta13.jpeg", "img/carta14.jpeg"],
        ["img/carta15.jpeg", "img/carta16.jpeg"],
    ];

    const imagenes = pares.flat();
    const totalPares = pares.length;

    function iniciarJuego() {
        tablero.innerHTML = "";
        cartasVolteadas = [];
        intentos = 0;
        paresEncontrados = 0;
        tiempo = 0;
        bloqueado = false;

        intentosSpan.textContent = intentos;
        tiempoSpan.textContent = tiempo;

        clearInterval(timer);
        timer = setInterval(() => {
            tiempo++;
            tiempoSpan.textContent = tiempo;
        }, 1000);

        cartas = [...imagenes];
        barajar(cartas);

        cartas.forEach((imgSrc, index) => {
            const carta = document.createElement("div");
            carta.classList.add("carta");
            carta.dataset.img = imgSrc;
            carta.dataset.id = index.toString();

            carta.innerHTML = `
                <div class="cara cara-frontal"></div>
                <div class="cara cara-trasera">
                    <img src="${imgSrc}" alt="carta">
                </div>
            `;

            carta.addEventListener("click", () => voltearCarta(carta));
            tablero.appendChild(carta);
        });
    }

    function barajar(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
    }

    function voltearCarta(carta) {
        if (bloqueado) return;
        if (carta.classList.contains("volteada") || carta.classList.contains("acertada")) return;
        if (cartasVolteadas.length === 1 && cartasVolteadas[0].dataset.id === carta.dataset.id) return;

        carta.classList.add("volteada");
        cartasVolteadas.push(carta);

        if (cartasVolteadas.length === 2) {
            intentos++;
            intentosSpan.textContent = intentos;
            bloqueado = true;
            setTimeout(() => compararCartas(), 400);
        }
    }

    function compararCartas() {
        const [carta1, carta2] = cartasVolteadas;

        const esPar = pares.some(par =>
            par.includes(carta1.dataset.img) && par.includes(carta2.dataset.img)
        );

        if (esPar) {
            carta1.classList.add("acertada");
            carta2.classList.add("acertada");
            paresEncontrados++;
            cartasVolteadas = [];
            bloqueado = false;

            if (paresEncontrados === totalPares) {
                clearInterval(timer);
                setTimeout(() => {
                    const jugador = jugadornombre.value || "Jugador";
                    alert(`¡Ganaste ${jugador}!\nIntentos: ${intentos}\nTiempo: ${tiempo} segundos`);
                    enviarResultado(jugador, intentos, tiempo);
                }, 500);
            }
        } else {
            setTimeout(() => {
                carta1.classList.remove("volteada");
                carta2.classList.remove("volteada");
                cartasVolteadas = [];
                bloqueado = false;
            }, 1000);
        }
    }

    // Enviar resultado correctamente al PHP
    function enviarResultado(jugador, intentos, tiempo) {
        const form = document.createElement("form");
        form.method = "POST";
        form.action = "guardar_resultado.php";

        const inputJugador = document.createElement("input");
        inputJugador.type = "hidden";
        inputJugador.name = "jugador";
        inputJugador.value = jugador;

        const inputIntentos = document.createElement("input");
        inputIntentos.type = "hidden";
        inputIntentos.name = "intentos";
        inputIntentos.value = intentos;

        const inputTiempo = document.createElement("input");
        inputTiempo.type = "hidden";
        inputTiempo.name = "tiempo";
        inputTiempo.value = tiempo;

        form.appendChild(inputJugador);
        form.appendChild(inputIntentos);
        form.appendChild(inputTiempo);
        document.body.appendChild(form);
        form.submit();
    }

    reiniciarBtn.addEventListener("click", iniciarJuego);

    iniciarJuego();
});

