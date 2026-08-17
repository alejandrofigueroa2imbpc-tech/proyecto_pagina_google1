// =========================================
// script.js - Interactividad de la tienda
// =========================================

document.addEventListener('DOMContentLoaded', () => {

    // ---- Menú móvil ----
    const btnMenu = document.getElementById('btn-menu-movil');
    const navMovil = document.getElementById('nav-movil');
    if (btnMenu && navMovil) {
        btnMenu.addEventListener('click', () => {
            navMovil.classList.toggle('abierto');
        });
    }

    // ---- Selector de cantidad en la ficha de producto ----
    const inputCantidad = document.getElementById('cantidad');
    const btnMas = document.getElementById('btn-mas');
    const btnMenos = document.getElementById('btn-menos');

    if (btnMas && btnMenos && inputCantidad) {
        btnMas.addEventListener('click', () => {
            const max = parseInt(inputCantidad.max || 99, 10);
            let valor = parseInt(inputCantidad.value, 10) || 1;
            if (valor < max) inputCantidad.value = valor + 1;
        });
        btnMenos.addEventListener('click', () => {
            let valor = parseInt(inputCantidad.value, 10) || 1;
            if (valor > 1) inputCantidad.value = valor - 1;
        });
    }

    // ---- Añadir al carrito (AJAX) ----
    const formAgregar = document.getElementById('form-agregar');
    if (formAgregar) {
        formAgregar.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = formAgregar.dataset.id;
            const cantidad = parseInt(inputCantidad.value, 10) || 1;

            const respuesta = await enviarAccionCarrito({ accion: 'agregar', id, cantidad });

            const mensaje = document.getElementById('mensaje-agregado');
            if (respuesta.ok) {
                mensaje.textContent = 'Producto añadido al carrito ✓';
                actualizarContador(respuesta.total_items);
            } else {
                mensaje.textContent = 'Ocurrió un error, intenta de nuevo.';
            }
        });
    }

    // ---- Eliminar / actualizar cantidad en la página del carrito ----
    document.querySelectorAll('.fila-carrito').forEach(fila => {
        const id = fila.dataset.id;
        const btnEliminar = fila.querySelector('.btn-eliminar');
        const inputCant = fila.querySelector('.input-cantidad');

        if (btnEliminar) {
            btnEliminar.addEventListener('click', async () => {
                const respuesta = await enviarAccionCarrito({ accion: 'eliminar', id });
                if (respuesta.ok) {
                    fila.remove();
                    actualizarContador(respuesta.total_items);
                    recalcularTotal();
                }
            });
        }

        if (inputCant) {
            inputCant.addEventListener('change', async () => {
                const cantidad = parseInt(inputCant.value, 10) || 1;
                const respuesta = await enviarAccionCarrito({ accion: 'actualizar', id, cantidad });
                if (respuesta.ok) {
                    actualizarContador(respuesta.total_items);
                    // Recalcular subtotal de esa fila
                    const precioTexto = fila.querySelector('.fila-info p').textContent;
                    const precio = parseFloat(precioTexto.replace(/[^0-9.]/g, ''));
                    fila.querySelector('.subtotal').textContent = '$' + (precio * cantidad).toFixed(2);
                    recalcularTotal();
                }
            });
        }
    });
});

// Envía una acción al backend (procesar_carrito.php) y devuelve la respuesta JSON
async function enviarAccionCarrito(datos) {
    try {
        const res = await fetch('procesar_carrito.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });
        return await res.json();
    } catch (err) {
        console.error('Error al comunicarse con el servidor:', err);
        return { ok: false };
    }
}

// Actualiza el número que aparece junto al ícono del carrito
function actualizarContador(total) {
    const contador = document.getElementById('contador-carrito');
    if (contador) contador.textContent = total;
}

// Vuelve a sumar todos los subtotales visibles en la página del carrito
function recalcularTotal() {
    const subtotales = document.querySelectorAll('.subtotal');
    let total = 0;
    subtotales.forEach(el => {
        total += parseFloat(el.textContent.replace(/[^0-9.]/g, '')) || 0;
    });
    const totalEl = document.getElementById('total-carrito');
    if (totalEl) totalEl.textContent = '$' + total.toFixed(2);
}
