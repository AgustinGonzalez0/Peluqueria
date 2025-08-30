function iniciarCuentaRegresiva(fechaTurno) {
  let x = setInterval(function() {
    let ahora = new Date().getTime();
    let distancia = fechaTurno - ahora;

    if (distancia <= 0) {
      clearInterval(x);
      document.getElementById("countdown").innerHTML = "¡Es tu turno!";
    } else {
      let dias = Math.floor(distancia / (1000 * 60 * 60 * 24));
      let horas = Math.floor((distancia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      let minutos = Math.floor((distancia % (1000 * 60 * 60)) / (1000 * 60));
      let segundos = Math.floor((distancia % (1000 * 60)) / 1000);

      document.getElementById("countdown").innerHTML =
        `⏳ Faltan ${dias}d ${horas}h ${minutos}m ${segundos}s`;
    }
  }, 1000);
}
