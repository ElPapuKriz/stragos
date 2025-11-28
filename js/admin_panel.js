// Funciones JS para el panel de administrador
let tabActual = 'productos';

function navegarTab(direccion) {
    const contenidoProductos = document.getElementById('tab-productos');
    const contenidoUsuarios = document.getElementById('tab-usuarios');
    const btnProductos = document.getElementById('btn-productos');
    const btnUsuarios = document.getElementById('btn-usuarios');
    const contenidoMas = document.getElementById('tab-masvendidos');
    const btnMas = document.getElementById('btn-masvendidos');

    if (direccion === 'productos') {
        contenidoProductos.classList.remove('hidden');
        contenidoUsuarios.classList.add('hidden');
        if (contenidoMas) contenidoMas.classList.add('hidden');
        if (btnProductos) btnProductos.classList.add('active');
        if (btnUsuarios) btnUsuarios.classList.remove('active');
        tabActual = 'productos';
    } else if (direccion === 'usuarios') {
        contenidoUsuarios.classList.remove('hidden');
        contenidoProductos.classList.add('hidden');
        if (contenidoMas) contenidoMas.classList.add('hidden');
        if (btnUsuarios) btnUsuarios.classList.add('active');
        if (btnProductos) btnProductos.classList.remove('active');
        tabActual = 'usuarios';
    } else if (direccion === 'mas_vendidos') {
        if (contenidoMas) contenidoMas.classList.remove('hidden');
        if (contenidoProductos) contenidoProductos.classList.add('hidden');
        if (contenidoUsuarios) contenidoUsuarios.classList.add('hidden');
        if (btnMas) btnMas.classList.add('active');
        if (btnProductos) btnProductos.classList.remove('active');
        if (btnUsuarios) btnUsuarios.classList.remove('active');
        tabActual = 'mas_vendidos';
    }
    // Guardar la vista en la sesión del servidor
    try {
        fetch('../bd/guardar_vista_admin.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'tab=' + encodeURIComponent(tabActual)
        }).catch(err => console.warn('No se pudo guardar vista admin:', err));
    } catch (e) {
        console.warn('Error al guardar vista admin:', e);
    }
}

// Editar producto - simple alert
function editarProducto(id) {
    alert('Función de editar producto: ' + id);
}

// Eliminar producto - AJAX
function eliminarProducto(id) {
    if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
        fetch('../bd/eliminar_producto.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + encodeURIComponent(id)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Producto eliminado correctamente');
                location.reload();
            } else {
                alert('Error: ' + (data.error || 'No se pudo eliminar el producto'));
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error de red o servidor');
        });
    }
}

// Funciones para agregar producto
function abrirModalAgregarProducto() {
    document.getElementById('form-agregar-producto').reset();
    document.getElementById('preview-img-agregar').style.display = 'none';
    document.getElementById('modal-agregar-producto').style.display = 'flex';
}

function cerrarModalAgregarProducto() {
    document.getElementById('modal-agregar-producto').style.display = 'none';
    document.getElementById('form-agregar-producto').reset();
    document.getElementById('preview-img-agregar').style.display = 'none';
}

// Funciones para editar producto
function abrirModalEditarProducto(id) {
    const fila = document.querySelector('button[onclick="abrirModalEditarProducto(' + id + ')"]').closest('tr');
    const celdas = fila.children;
    
    // Llenar campos
    document.getElementById('edit-prod-id').value = id;
    document.getElementById('edit-prod-nombre').value = celdas[1].textContent.trim();
    
    const precioBefore = celdas[2].textContent.trim().replace('S/', '').trim();
    const precioAfter = celdas[3].textContent.trim().replace('S/', '').trim();
    document.getElementById('edit-prod-precio-antes').value = precioBefore;
    document.getElementById('edit-prod-precio-desp').value = precioAfter;
    
    const stockText = celdas[4].textContent.trim();
    const stockValue = stockText.includes('Agotado') ? '0' : stockText.replace('uds', '').trim();
    document.getElementById('edit-prod-stock').value = stockValue;
    
    // Imagen
    const imgSrc = celdas[0].querySelector('img').src;
    const nombreImagen = imgSrc.split('/').pop().split('.')[0];
    document.getElementById('edit-prod-imagen-name').value = nombreImagen;
    
    // Preview de imagen actual
    document.getElementById('preview-img-editar').src = imgSrc;
    document.getElementById('preview-img-editar').style.display = 'block';
    
    document.getElementById('modal-editar-producto').style.display = 'flex';
}

function cerrarModalEditarProducto() {
    document.getElementById('modal-editar-producto').style.display = 'none';
    document.getElementById('form-editar-producto').reset();
    document.getElementById('preview-img-editar').style.display = 'none';
}

// Preview de imagen al seleccionar archivo (agregar)
document.addEventListener('change', function(e) {
    if (e.target.id === 'agregar-prod-imagen-archivo' && e.target.files.length > 0) {
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('preview-img-agregar').src = event.target.result;
            document.getElementById('preview-img-agregar').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
    
    // Preview al editar
    if (e.target.id === 'edit-prod-imagen-archivo' && e.target.files.length > 0) {
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('preview-img-editar').src = event.target.result;
            document.getElementById('preview-img-editar').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Agregar listener al formulario cuando esté listo
document.addEventListener('DOMContentLoaded', function() {
    const formAgregarProducto = document.getElementById('form-agregar-producto');
    if (formAgregarProducto) {
        formAgregarProducto.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            console.log('Enviando formulario agregar producto:');
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + (key === 'imagen_archivo' ? '[FILE]' : value));
            }
            
            fetch('../bd/agregar_producto.php', {
                method: 'POST',
                body: formData
            })
            .then(r => {
                console.log('Status:', r.status);
                return r.json();
            })
            .then(data => {
                console.log('Respuesta:', data);
                if(data.success){
                    alert('Producto agregado correctamente');
                    location.reload();
                }else{
                    alert('Error: ' + (data.error || 'No se pudo agregar el producto'));
                }
            })
            .catch(err => {
                console.error('Error en fetch:', err);
                alert('Error de red o servidor: ' + err.message);
            });
        });
    }
    
    // Listener para editar producto
    const formEditarProducto = document.getElementById('form-editar-producto');
    if (formEditarProducto) {
        formEditarProducto.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            console.log('Enviando formulario editar producto:');
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + (key === 'imagen_archivo' ? '[FILE]' : value));
            }
            
            fetch('../bd/editar_producto.php', {
                method: 'POST',
                body: formData
            })
            .then(r => {
                console.log('Status:', r.status);
                return r.json();
            })
            .then(data => {
                console.log('Respuesta:', data);
                if(data.success){
                    alert('Producto actualizado correctamente');
                    location.reload();
                }else{
                    alert('Error: ' + (data.error || 'No se pudo actualizar el producto'));
                }
            })
            .catch(err => {
                console.error('Error en fetch:', err);
                alert('Error de red o servidor: ' + err.message);
            });
        });
    }
});

// Editar usuario
function editarUsuario(id) {
    const fila = document.querySelector('button[onclick="editarUsuario(' + id + ')"]').closest('tr');
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-usuario').value = fila.children[0].textContent.trim();
    document.getElementById('edit-nombres').value = fila.children[1].textContent.split(' ')[0].trim();
    document.getElementById('edit-apellidos').value = fila.children[1].textContent.split(' ').slice(1).join(' ').trim();
    document.getElementById('edit-correo').value = fila.children[2].textContent.trim();
    document.getElementById('edit-celular').value = fila.children[3].textContent.trim();
    document.getElementById('edit-prioridad').value = fila.children[4].textContent.trim().toLowerCase();
    document.getElementById('modal-editar-usuario').style.display = 'flex';
}

function cerrarModalUsuario() {
    document.getElementById('modal-editar-usuario').style.display = 'none';
}

document.getElementById('form-editar-usuario').onsubmit = function(e) {
    e.preventDefault();
    const datos = new URLSearchParams(new FormData(this)).toString();
    fetch('../bd/editar_usuario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: datos
    })
    .then(r => r.json())
    .then(data => {
        if(data.success){
            alert('Usuario actualizado correctamente');
            location.reload();
        }else{
            alert('Error: ' + (data.error || 'No se pudo actualizar el usuario'));
        }
    })
    .catch(() => alert('Error de red o servidor'));
};

function eliminarUsuario(id) {
    if (confirm('¿Estás seguro de que deseas eliminar este usuario?')) {
        fetch('../bd/eliminar_usuario.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + encodeURIComponent(id)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Usuario eliminado correctamente');
                location.reload();
            } else {
                alert('Error: ' + (data.error || 'No se pudo eliminar el usuario'));
            }
        })
        .catch(() => {
            alert('Error de red o servidor');
        });
    }
}

// Mostrar pedidos de un usuario en modal
function verPedidos(usuario) {
    const modal = document.getElementById('modal-pedidos');
    const body = document.getElementById('modal-pedidos-body');
    if (!modal || !body) return alert('Modal de pedidos no encontrado');

    body.innerHTML = '<p>Cargando pedidos...</p>';
    modal.style.display = 'flex';

    fetch('../bd/get_pedidos_usuario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'usuario=' + encodeURIComponent(usuario)
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) {
            body.innerHTML = '<p>Error: ' + (data.error || 'No se pudo obtener pedidos') + '</p>';
            return;
        }

        const pedidos = data.pedidos || [];
        if (pedidos.length === 0) {
            body.innerHTML = '<p>Este usuario no ha realizado pedidos.</p>';
            return;
        }

        let html = '<table style="width:100%;border-collapse:collapse;">';
        html += '<thead><tr style="background:#8B0000;color:#fff;"><th style="padding:8px;border:1px solid #ddd;color:#fff">N°</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Método</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Yape/Plin</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Comprobante</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Productos</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Fecha</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Hora</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Estado</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Total</th><th style="padding:8px;border:1px solid #ddd;color:#fff">Acción</th></tr></thead>';
        html += '<tbody>';
        pedidos.forEach(p => {
            const num = p.n_pedido ? 'C' + String(p.n_pedido).padStart(3,'0') : '';
            const productos = (p.pedidos && p.pedidos.length>0) ? '<ul style="margin:0;padding-left:18px;">' + p.pedidos.split(',').map(x=>'<li>'+escapeHtml(x)+'</li>').join('') + '</ul>' : '';
            const estado = escapeHtml(p.estado || '');
            const total = typeof p.total !== 'undefined' ? 'S/. ' + Number(p.total).toFixed(2) : '';
            const yape = p.yape_numero ? escapeHtml(p.yape_numero) : '';
            const comprobante = p.comprobante ? escapeHtml(p.comprobante) : '';
            // evitar romper la cadena si el nombre del archivo tiene comillas
            const safeComprobante = comprobante.replace(/'/g, "\\'");
            html += '<tr>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+num+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+escapeHtml(p.metodo_de_pago||'')+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+yape+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+(comprobante ? ('<button class="btn btn-editar" onclick="viewComprobante(\''+safeComprobante+'\')">Ver comprobante</button>') : '-')+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+productos+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+escapeHtml(p.fecha||'')+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+escapeHtml(p.hora||'')+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top" id="estado-'+p.n_pedido+'">'+estado+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+total+'</td>'+
                '<td style="padding:8px;border:1px solid #ddd;vertical-align:top">'+
                    '<button class="btn btn-editar" onclick="toggleEstadoPedido('+p.n_pedido+', this)">'+(p.estado==='pendiente' ? 'Marcar resuelto' : 'Marcar pendiente')+'</button>'+
                '</td>'+
            '</tr>';
        });
        html += '</tbody></table>';

        body.innerHTML = html;
    })
    .catch(err => {
        body.innerHTML = '<p>Error al obtener pedidos: '+err.message+'</p>';
    });
}

function cerrarModalPedidos(){
    const modal = document.getElementById('modal-pedidos');
    if(modal) modal.style.display = 'none';
}

// Mostrar comprobante en modal (imagen)
function viewComprobante(filename){
    if(!filename) return alert('No hay comprobante disponible');
    const modal = document.getElementById('modal-comprobante');
    const img = document.getElementById('modal-comprobante-img');
    if(!modal || !img) return alert('Modal de comprobante no encontrado');
    // Construir ruta relativa desde la página admin
    img.src = '../img/comprobante/' + encodeURIComponent(filename);
    modal.style.display = 'flex';
}

function closeModalComprobante(){
    const modal = document.getElementById('modal-comprobante');
    const img = document.getElementById('modal-comprobante-img');
    if(modal) modal.style.display = 'none';
    if(img) img.src = '';
}

function toggleEstadoPedido(n_pedido, btn){
    if (!confirm('¿Cambiar estado del pedido '+n_pedido+'?')) return;
    fetch('../bd/toggle_estado_pedido.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'n_pedido=' + encodeURIComponent(n_pedido)
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) return alert('Error: '+(data.error||'No se pudo cambiar estado'));
        const nuevo = data.nuevo_estado;
        const estadoCell = document.getElementById('estado-'+n_pedido);
        if (estadoCell) estadoCell.textContent = nuevo;
        if (btn) btn.textContent = (nuevo === 'pendiente') ? 'Marcar resuelto' : 'Marcar pendiente';
    })
    .catch(err => alert('Error de red: '+err.message));
}

function escapeHtml(s){
    if (!s && s !== 0) return '';
    return String(s).replace(/[&<>"'`]/g, function(ch){
        return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','`':'&#96;'})[ch] || ch;
    });
}

// Toggle 'mas vendido' para un producto (admin)
function toggleMasVendido(productId, btn){
    if (!confirm('¿Cambiar estado de "Más vendido" para el producto '+productId+'?')) return;
    fetch('../bd/toggle_mas_vendido.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + encodeURIComponent(productId)
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) return alert('Error: '+(data.error||'No se pudo actualizar'));
        if (!btn) return;
        if (data.action === 'marked') {
            btn.classList.remove('btn-agregar');
            btn.classList.add('btn-editar');
            btn.textContent = '✓ Más vendido';
        } else if (data.action === 'unmarked') {
            btn.classList.remove('btn-editar');
            btn.classList.add('btn-agregar');
            btn.textContent = 'Marcar como más vendido';
        }
    })
    .catch(err => alert('Error de red: '+err.message));
}


