// =====================================================
// PANEL DE ADMINISTRADOR
// Habla con api.php para iniciar sesión, listar, crear,
// editar, activar/desactivar y eliminar usuarios.
// =====================================================
document.addEventListener('DOMContentLoaded', () => {

    const csrf = document.body.dataset.csrf;
    const ROL_ADMIN = 1;

    // manda una acción a api.php y regresa la respuesta en JSON
    async function api(accion, datos = {}) {
        const fd = datos instanceof FormData ? datos : new FormData();
        if (!(datos instanceof FormData)) {
            Object.entries(datos).forEach(([k, v]) => fd.append(k, v));
        }
        fd.set('accion', accion);
        fd.set('csrf', csrf);

        try {
            const r = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
            const json = await r.json();
            // si la sesión expiró o ya no es admin, vuelve al login
            if (json.sesion === false) {
                alert(json.mensaje);
                location.reload();
            }
            return json;
        } catch (e) {
            return { ok: false, mensaje: 'No se pudo conectar con el servidor. Revisa que Laragon esté encendido.' };
        }
    }

    // =====================================================
    // PANEL
    // =====================================================
    const tbody = document.getElementById('tbody');
    const buscar = document.getElementById('buscar');
    const filtroRol = document.getElementById('filtro-rol');

    const modal = document.getElementById('modal-usuario');
    const form = document.getElementById('form-usuario');
    const modalTitulo = document.getElementById('modal-titulo');
    const formEstado = form.querySelector('.adm-estado');
    const estadoTxt = document.getElementById('estado-txt');

    const modalEliminar = document.getElementById('modal-eliminar');
    const btnConfirmarEliminar = document.getElementById('btn-confirmar-eliminar');

    let usuarios = [];
    let roles = [];
    let yo = 0;
    let idEliminar = null;

    // paginación
    const paginacion = document.getElementById('paginacion');
    const pagInfo = document.getElementById('pag-info');
    const pagTamano = document.getElementById('pag-tamano');
    const pagBotones = document.getElementById('pag-botones');
    let pagina = 1;

    // evita que se inyecte HTML con los datos de la base de datos
    function esc(texto) {
        return String(texto).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    function toast(texto, esError = false) {
        const t = document.createElement('div');
        t.className = 'toast' + (esError ? ' error' : '');
        t.innerHTML = `<i class="bx ${esError ? 'bx-error-circle' : 'bx-check-circle'}"></i><span>${esc(texto)}</span>`;
        document.getElementById('toasts').appendChild(t);
        setTimeout(() => {
            t.classList.add('saliendo');
            setTimeout(() => t.remove(), 300);
        }, 3200);
    }

    // ---------- cargar y dibujar ----------

    async function cargar() {
        const r = await api('listar');
        if (!r.ok) {
            tbody.innerHTML = `<tr><td colspan="6" class="adm-vacio">${esc(r.mensaje)}</td></tr>`;
            return;
        }
        usuarios = r.usuarios.map((u) => ({ ...u, id: +u.id, id_rol: +u.id_rol, estado: +u.estado }));
        yo = +r.yo;

        // llenar los select de roles solo la primera vez
        if (!roles.length) {
            roles = r.roles;
            const opciones = roles.map((ro) => `<option value="${ro.id}">${esc(ro.descripcion)}</option>`).join('');
            filtroRol.insertAdjacentHTML('beforeend', opciones);
            form.id_rol.innerHTML = opciones;
        }
        dibujar();
    }

    function dibujar() {
        // resumen
        document.getElementById('st-total').textContent = usuarios.length;
        document.getElementById('st-admins').textContent = usuarios.filter((u) => u.id_rol === ROL_ADMIN).length;
        document.getElementById('st-activos').textContent = usuarios.filter((u) => u.estado).length;
        document.getElementById('st-inactivos').textContent = usuarios.filter((u) => !u.estado).length;

        // filtros
        const q = buscar.value.trim().toLowerCase();
        const rol = filtroRol.value;
        const lista = usuarios.filter((u) =>
            (!q || u.nombre.toLowerCase().includes(q) || u.usuario.toLowerCase().includes(q)) &&
            (!rol || u.id_rol === +rol)
        );

        if (!lista.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="adm-vacio">${usuarios.length ? 'Ningún usuario coincide con la búsqueda.' : 'Aún no hay usuarios.'}</td></tr>`;
            paginacion.hidden = true;
            return;
        }

        // página actual (si se borró el último de una página, retrocede)
        const tamano = +pagTamano.value;
        const totalPaginas = Math.ceil(lista.length / tamano);
        pagina = Math.min(Math.max(pagina, 1), totalPaginas);
        const inicio = (pagina - 1) * tamano;
        const visibles = lista.slice(inicio, inicio + tamano);

        dibujarPaginacion(lista.length, inicio, visibles.length, totalPaginas);

        tbody.innerHTML = visibles.map((u) => {
            const soyYo = u.id === yo;
            const esAdmin = u.id_rol === ROL_ADMIN;
            return `
            <tr class="${u.estado ? '' : 'inactivo'}">
                <td data-label="ID" class="adm-id">${u.id}</td>
                <td data-label="Nombre completo">${esc(u.nombre)}${soyYo ? '<span class="adm-tu">Tú</span>' : ''}</td>
                <td data-label="Usuario">${esc(u.usuario)}</td>
                <td data-label="Rol">
                    <span class="badge ${esAdmin ? 'badge-admin' : 'badge-user'}">
                        <i class="bx ${esAdmin ? 'bx-shield-quarter' : 'bx-user'}"></i>${esc(u.rol)}
                    </span>
                </td>
                <td data-label="Estado">
                    <div class="adm-estado-celda">
                        <label class="switch" title="${soyYo ? 'No puedes desactivar tu propia cuenta' : 'Activar / desactivar'}">
                            <input type="checkbox" class="sw-estado" data-id="${u.id}" ${u.estado ? 'checked' : ''} ${soyYo ? 'disabled' : ''}>
                            <span class="switch-slider"></span>
                        </label>
                        <span class="adm-switch-txt">${u.estado ? 'Activo' : 'Inactivo'}</span>
                    </div>
                </td>
                <td data-label="Acciones">
                    <div class="adm-acciones">
                        <button type="button" class="adm-icono-btn editar" data-id="${u.id}" title="Editar"><i class="bx bx-edit-alt"></i></button>
                        <button type="button" class="adm-icono-btn eliminar" data-id="${u.id}" title="${soyYo ? 'No puedes eliminar tu propia cuenta' : 'Eliminar'}" ${soyYo ? 'disabled' : ''}><i class="bx bx-trash"></i></button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    // números de página con "..." cuando hay muchas: 1 … 4 5 6 … 12
    function numerosDePagina(total) {
        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
        const nums = [1];
        const desde = Math.max(2, pagina - 1);
        const hasta = Math.min(total - 1, pagina + 1);
        if (desde > 2) nums.push('…');
        for (let i = desde; i <= hasta; i++) nums.push(i);
        if (hasta < total - 1) nums.push('…');
        nums.push(total);
        return nums;
    }

    function dibujarPaginacion(total, inicio, cuantos, totalPaginas) {
        paginacion.hidden = false;
        pagInfo.textContent = `Mostrando ${inicio + 1}–${inicio + cuantos} de ${total}`;

        const boton = (destino, contenido, titulo, desactivado = false, actual = false) =>
            `<button type="button" class="adm-pag-btn${actual ? ' actual' : ''}" data-pagina="${destino}"
                title="${titulo}" ${desactivado ? 'disabled' : ''} ${actual ? 'aria-current="page"' : ''}>${contenido}</button>`;

        pagBotones.innerHTML =
            boton(pagina - 1, '<i class="bx bx-chevron-left"></i>', 'Anterior', pagina === 1) +
            numerosDePagina(totalPaginas).map((n) =>
                n === '…' ? '<span class="adm-pag-puntos">…</span>' : boton(n, n, `Página ${n}`, false, n === pagina)
            ).join('') +
            boton(pagina + 1, '<i class="bx bx-chevron-right"></i>', 'Siguiente', pagina === totalPaginas);
    }

    pagBotones.addEventListener('click', (e) => {
        const btn = e.target.closest('.adm-pag-btn');
        if (!btn || btn.disabled) return;
        pagina = +btn.dataset.pagina;
        dibujar();
    });

    // al buscar, filtrar o cambiar el tamaño se vuelve a la primera página
    const reiniciarYDibujar = () => { pagina = 1; dibujar(); };
    buscar.addEventListener('input', reiniciarYDibujar);
    filtroRol.addEventListener('change', reiniciarYDibujar);
    pagTamano.addEventListener('change', reiniciarYDibujar);

    // ---------- switch de estado en la tabla ----------
    tbody.addEventListener('change', async (e) => {
        const sw = e.target.closest('.sw-estado');
        if (!sw) return;
        const id = +sw.dataset.id;
        const nuevo = sw.checked ? 1 : 0;
        sw.disabled = true;

        const r = await api('estado', { id, estado: nuevo });
        toast(r.mensaje, !r.ok);
        if (r.ok) {
            usuarios.find((u) => u.id === id).estado = nuevo;
            dibujar();
        } else {
            sw.checked = !sw.checked; // regresa el switch como estaba
            sw.disabled = false;
        }
    });

    // ---------- botones editar / eliminar ----------
    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('.adm-icono-btn');
        if (!btn) return;
        const u = usuarios.find((x) => x.id === +btn.dataset.id);
        if (!u) return;

        if (btn.classList.contains('editar')) abrirFormulario(u);
        if (btn.classList.contains('eliminar')) {
            idEliminar = u.id;
            document.getElementById('eliminar-nombre').textContent = `${u.nombre} (${u.usuario})`;
            modalEliminar.showModal();
        }
    });

    // ---------- modal crear / editar ----------

    function pintarEstado() {
        estadoTxt.textContent = form.estado.checked ? 'Activo' : 'Inactivo';
    }
    form.estado.addEventListener('change', pintarEstado);

    function abrirFormulario(u = null) {
        form.reset();
        formEstado.textContent = '';
        formEstado.classList.remove('error');
        form.contrasena.type = 'password';
        document.querySelector('#btn-ojo i').className = 'bx bx-show';

        modalTitulo.textContent = u ? 'Editar usuario' : 'Nuevo usuario';
        form.elements.id.value = u ? u.id : '';
        form.nombre.value = u ? u.nombre : '';
        form.usuario.value = u ? u.usuario : '';
        // la contraseña ya no viaja al navegador (está cifrada en la base),
        // así que el campo siempre empieza vacío. Al editar, vacío = no cambiarla
        form.contrasena.value = '';
        form.contrasena.placeholder = u ? '••••••  (sin cambios)' : '';
        document.getElementById('pass-ayuda').hidden = !u;
        form.id_rol.value = u ? u.id_rol : (roles.find((r) => +r.id !== ROL_ADMIN)?.id ?? roles[0]?.id);
        form.estado.checked = u ? Boolean(u.estado) : true;

        // el admin no puede quitarse su propio rol ni desactivarse
        const soyYo = u && u.id === yo;
        form.id_rol.disabled = soyYo;
        form.estado.disabled = soyYo;

        pintarEstado();
        modal.showModal();
        form.nombre.focus();
    }

    document.getElementById('btn-nuevo').addEventListener('click', () => abrirFormulario());

    document.getElementById('btn-ojo').addEventListener('click', (e) => {
        const ver = form.contrasena.type === 'password';
        form.contrasena.type = ver ? 'text' : 'password';
        e.currentTarget.querySelector('i').className = ver ? 'bx bx-hide' : 'bx bx-show';
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // revisar antes de mandar (api.php también lo revisa)
        let error = '';
        if (!form.nombre.value.trim()) error = 'Escribe el nombre completo.';
        else if (!form.usuario.checkValidity()) error = 'El usuario debe tener de 3 a 100 caracteres: letras, números, punto, guion o guion bajo.';
        // al crear la contraseña es obligatoria; al editar solo se revisa si escribieron una nueva
        else if (!form.elements.id.value && !form.contrasena.value) error = 'Escribe una contraseña para el usuario nuevo.';
        else if (form.contrasena.value && form.contrasena.value.length < 6) error = 'La contraseña debe tener al menos 6 caracteres.';
        if (error) {
            formEstado.textContent = error;
            formEstado.classList.add('error');
            return;
        }

        const editando = Boolean(form.elements.id.value);
        const btn = form.querySelector('button[type="submit"]');
        btn.disabled = true;
        formEstado.classList.remove('error');
        formEstado.textContent = 'Guardando...';

        // los campos deshabilitados no se mandan en FormData, así que se agregan a mano
        const datos = new FormData(form);
        datos.set('id_rol', form.id_rol.value);
        datos.set('estado', form.estado.checked ? '1' : '0');

        const r = await api(editando ? 'editar' : 'crear', datos);
        btn.disabled = false;

        if (r.ok) {
            modal.close();
            toast(r.mensaje);
            cargar();
        } else {
            formEstado.textContent = r.mensaje;
            formEstado.classList.add('error');
        }
    });

    // ---------- confirmar eliminar ----------
    btnConfirmarEliminar.addEventListener('click', async () => {
        btnConfirmarEliminar.disabled = true;
        const r = await api('eliminar', { id: idEliminar });
        btnConfirmarEliminar.disabled = false;
        modalEliminar.close();
        toast(r.mensaje, !r.ok);
        if (r.ok) cargar();
    });

    // ---------- cerrar modales ----------
    document.querySelectorAll('[data-cerrar]').forEach((b) =>
        b.addEventListener('click', () => b.closest('dialog').close())
    );
    // cerrar al dar clic en el fondo oscuro
    [modal, modalEliminar].forEach((d) =>
        d.addEventListener('click', (e) => {
            if (e.target !== d) return;
            const r = d.getBoundingClientRect();
            const fuera = e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            if (fuera) d.close();
        })
    );

    // ---------- cerrar sesión ----------
    document.getElementById('btn-salir').addEventListener('click', async () => {
        await api('logout');
        location.href = '../index.php';
    });

    cargar();
});
