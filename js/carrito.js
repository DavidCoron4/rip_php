let carrito = [];

const contenedorItems = document.getElementById('carrito_items');
const contadorCarrito = document.getElementById('contador_carrito');
const totalPrecio = document.getElementById('total_precio');
const panelCarrito = document.getElementById('carrito_panel');
const btnAbrirCarrito = document.getElementById('abrir_carrito_btn');
const btnCerrarCarrito = document.getElementById('cerrar_carrito');
const btnComprar = document.getElementById('btn_comprar');

if (btnAbrirCarrito && panelCarrito) {
    btnAbrirCarrito.addEventListener('click', () => {
        panelCarrito.classList.add('activo');
    });
}

if (btnCerrarCarrito && panelCarrito) {
    btnCerrarCarrito.addEventListener('click', () => {
        panelCarrito.classList.remove('activo');
    });
}

document.addEventListener('click', (e) => {
    const boton = e.target.closest('.add-to-cart-btn');

    if (boton) {
        const id = boton.getAttribute('data-id');
        const nombre = boton.getAttribute('data-name');
        const precio = parseFloat(boton.getAttribute('data-price'));

        agregarAlCarrito(id, nombre, precio);
    }
});

function agregarAlCarrito(id, nombre, precio) {
    const existente = carrito.find(item => item.id === id);

    if (existente) {
        existente.cantidad++;
    } else {
        carrito.push({
            id: id,
            nombre: nombre,
            precio: precio,
            cantidad: 1
        });
    }

    actualizarCarrito();
    panelCarrito.classList.add('activo');
}

function actualizarCarrito() {
    contenedorItems.innerHTML = '';

    if (carrito.length === 0) {
        contenedorItems.innerHTML = '<p class="carrito_vacio">El carrito esta vacio por ahora</p>';
    } else {
        carrito.forEach(item => {
            const div = document.createElement('div');
            div.classList.add('carrito-item');
            div.innerHTML = `
                <div>
                    <h4>${item.nombre}</h4>
                    <small>$${item.precio.toFixed(2)} MXN x ${item.cantidad}</small>
                </div>
                <div>
                    <strong>$${(item.precio * item.cantidad).toFixed(2)}</strong>
                    <button class="btn-eliminar" onclick="eliminarCarrito('${item.id}')">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            `;
            contenedorItems.appendChild(div);
        });
    }

    const total = carrito.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
    const cantidadTotal = carrito.reduce((acc, item) => acc + item.cantidad, 0);

    totalPrecio.textContent = `$${total.toFixed(2)} MXN`;
    contadorCarrito.textContent = cantidadTotal;
}

function eliminarCarrito(id) {
    carrito = carrito.filter(item => item.id !== id);
    actualizarCarrito();
}

if (btnComprar) {
    btnComprar.addEventListener('click', () => {
        if (carrito.length === 0) {
            alert('Tu carrito esta vacio');
            return;
        }
        alert('¡Gracias por tu compra en REST in PEACE! 💀🖤');
        carrito = [];
        actualizarCarrito();
        panelCarrito.classList.remove('activo');
    });
}