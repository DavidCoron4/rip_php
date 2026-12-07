const enlaces = document.querySelectorAll('.btn-form[data-target]');
const formularios = document.querySelectorAll('.formulario');

enlaces.forEach(enlace => {
    enlace.addEventListener('click', function (evento) {
        const idFormulario = this.getAttribute('data-target');
        const destino = document.getElementById(idFormulario);

        if (!destino) return;

        evento.preventDefault();
        formularios.forEach(form => form.classList.remove('activo'));
        destino.classList.add('activo');
    });
});