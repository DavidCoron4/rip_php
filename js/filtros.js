
const botonesFiltro = document.querySelectorAll('.filter-btn');
const tarjetasProductos = document.querySelectorAll('.product-card');

botonesFiltro.forEach(boton => {
    boton.addEventListener('click', () => {
        
        botonesFiltro.forEach(btn => btn.classList.remove('active'));
        boton.classList.add('active');

        const categoriaSeleccionada = boton.getAttribute('data-category');

        tarjetasProductos.forEach(tarjeta => {
            const categoriaTarjeta = tarjeta.getAttribute('data-category');

            if (categoriaSeleccionada === 'all' || categoriaTarjeta === categoriaSeleccionada) {
                tarjeta.style.display = 'block'; 
            } else {
                tarjeta.style.display = 'none';  
            }
        });
    });
});