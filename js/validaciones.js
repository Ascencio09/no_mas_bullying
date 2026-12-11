/* validaciones.js - Primera capa de validación (navegador).
   La validación real y obligatoria se repite en PHP (segunda capa). */
document.addEventListener('DOMContentLoaded', function () {

  // Contador de caracteres para textareas con data-contador
  document.querySelectorAll('textarea[data-contador]').forEach(function (campo) {
    var salida = document.getElementById(campo.dataset.contador);
    if (!salida) return;
    var max = campo.getAttribute('maxlength');
    function actualizar() {
      salida.textContent = campo.value.length + ' / ' + max + ' caracteres';
    }
    campo.addEventListener('input', actualizar);
    actualizar();
  });

  // Evita doble envío y avisa al usuario
  document.querySelectorAll('form[data-validar]').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
      var texto = form.querySelector('textarea');
      if (texto && texto.value.trim().length < 10) {
        evento.preventDefault();
        texto.setCustomValidity('Escribe al menos 10 caracteres.');
        texto.reportValidity();
        return;
      }
      var boton = form.querySelector('button[type="submit"]');
      if (boton) { boton.disabled = true; boton.textContent = 'Enviando...'; }
    });
    form.addEventListener('input', function (e) {
      if (e.target.setCustomValidity) e.target.setCustomValidity('');
    });
  });
});
