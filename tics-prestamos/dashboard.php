<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TICS - Panel de Control</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

<div class="area">
    <ul class="circles circles-subtle">
        <li></li><li></li><li></li><li></li><li></li>
    </ul>
</div>

<!-- Top Navbar limpia en lugar de barra lateral -->
<nav class="top-nav glass-panel">
    <div class="nav-container">
        <div class="nav-brand">
            <div class="logo-circle-small">
                <i class="fa-solid fa-server"></i>
            </div>
            <span>TICS Admin</span>
        </div>
        <div class="nav-actions">
            <a href="index.php" class="btn-secondary btn-sm"><i class="fa-solid fa-plus"></i> Nuevo</a>
            <button id="btnRefresh" class="btn-icon" title="Actualizar datos"><i class="fa-solid fa-rotate-right"></i></button>
        </div>
    </div>
</nav>

<div class="dash-wrapper">
    
    <div class="dash-header-simple">
        <h2>Panel de Préstamos</h2>
        <p>Gestiona los equipos entregados y devueltos fácilmente.</p>
    </div>

    <!-- Pestañas (Tabs) para separar claramente activos de finalizados -->
    <div class="dash-tabs">
        <button class="tab-btn active" data-target="tab-activos">
            <i class="fa-solid fa-bolt"></i> Préstamos Activos <span id="count-activos" class="badge-count">0</span>
        </button>
        <button class="tab-btn" data-target="tab-finalizados">
            <i class="fa-solid fa-box-archive"></i> Historial <span id="count-finalizados" class="badge-count">0</span>
        </button>
    </div>

    <!-- Contenedor general o Estado de Carga -->
    <div id="loader" class="glass-panel text-center py-4">
        <i class="fa-solid fa-circle-notch fa-spin fa-2x color-primary"></i>
        <p class="mt-2 text-muted">Sincronizando con Google Drive...</p>
    </div>

    <!-- Pestaña Activos -->
    <div id="tab-activos" class="dash-tab-pane active">
        <div class="cards-grid" id="grid-activos">
            <!-- Tarjetas Activas inyectadas por JS -->
        </div>
        <div class="empty-state glass-panel" id="empty-activos" style="display: none;">
            <i class="fa-regular fa-face-smile-wink"></i>
            <h3>¡Todo al día!</h3>
            <p>No hay préstamos pendientes en este momento.</p>
        </div>
    </div>

    <!-- Pestaña Finalizados (Historial) -->
    <div id="tab-finalizados" class="dash-tab-pane">
        <div class="cards-grid" id="grid-finalizados">
            <!-- Tarjetas Finalizadas inyectadas por JS -->
        </div>
        <div class="empty-state glass-panel" id="empty-finalizados" style="display: none;">
            <i class="fa-solid fa-box-open"></i>
            <h3>Historial Vacío</h3>
            <p>Aún no hay préstamos registrados como completados.</p>
        </div>
    </div>

    <div class="footer-credits">
        <p>Departamento de Tics &copy; 2026</p>
    </div>

</div>

<!-- Modal para Finalizar Préstamo (Mismo que la versión anterior, con diseño pulido) -->
<div id="modalFinalizar" class="modal-overlay">
    <div class="modal-card fade-in">
        <button class="modal-close" id="btnCloseModal"><i class="fa-solid fa-xmark"></i></button>
        
        <div class="modal-header">
            <i class="fa-solid fa-clipboard-check icon-success"></i>
            <h3>Cerrar Préstamo</h3>
        </div>
        
        <p class="modal-subtitle">Estás marcando como devuelto el equipo de <b id="lblNombre" class="text-primary"></b>.</p>
        
        <form id="formFinalizar">
            <input type="hidden" id="modalIdRegistro">
            <input type="hidden" id="modalRowIndex">
            
            <div class="form-group custom-input" style="margin-top: 1.5rem;">
                <textarea id="observaciones" placeholder="¿Cómo regresó el equipo? (Ej. Cable roto, todo OK...)" rows="3" style="width: 100%; border-radius: var(--radius-md); padding: 1rem; border: 1px solid var(--input-border); font-family: inherit; font-size: 0.95rem; resize: vertical; background: var(--fondo-input);"></textarea>
            </div>
            
            <div class="modal-actions">
                <button type="button" class="btn-secondary" id="btnCancelModal">Volver</button>
                <button type="submit" class="btn-glow btn-success">
                    <span>Confirmar Devolución</span>
                    <i class="fa-solid fa-check"></i>
                </button>
            </div>
        </form>
        <div class="footer-credits">
            <p>Departamento de Tics &copy; 2026</p>
        </div>
    </div>
</div>

<script>
    const scriptURL = "https://script.google.com/macros/s/AKfycbxzq5fM7I98KpN6OsTsNluF4oMfBkUDkkilng9ezhhs2R78Q2OElrlgessPlAaXhxMAMg/exec";

    const loader = document.getElementById('loader');
    const btnRefresh = document.getElementById('btnRefresh');
    
    // Contenedores Tabs
    const gridActivos = document.getElementById('grid-activos');
    const gridFinalizados = document.getElementById('grid-finalizados');
    const emptyActivos = document.getElementById('empty-activos');
    const emptyFinalizados = document.getElementById('empty-finalizados');
    
    // Contadores
    const countActivos = document.getElementById('count-activos');
    const countFinalizados = document.getElementById('count-finalizados');

    // Modales
    const modal = document.getElementById('modalFinalizar');
    const formFinalizar = document.getElementById('formFinalizar');

    // Navegación de Pestañas
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            // Remover 'active' de todos los botones y contenidos
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.dash-tab-pane').forEach(c => c.classList.remove('active'));
            
            // Activar selección
            btn.classList.add('active');
            document.getElementById(btn.getAttribute('data-target')).classList.add('active');
        });
    });

    // Cargar Datos
    async function loadData() {
        loader.style.display = 'block';
        gridActivos.innerHTML = '';
        gridFinalizados.innerHTML = '';
        emptyActivos.style.display = 'none';
        emptyFinalizados.style.display = 'none';
        btnRefresh.querySelector('i').classList.add('fa-spin');

        try {
            const response = await fetch(scriptURL);
            if(!response.ok) throw new Error("Error de red");
            
            const result = await response.json();
            
            if(result.length > 0) {
                renderCards(result);
            } else {
                emptyActivos.style.display = 'block';
                emptyFinalizados.style.display = 'block';
                countActivos.innerText = '0';
                countFinalizados.innerText = '0';
            }
        } catch (error) {
            console.warn("Fetch Error. Usando Mock Data para UI Dashboard v2.");
            mostrarMockData();
        } finally {
            loader.style.display = 'none';
            btnRefresh.querySelector('i').classList.remove('fa-spin');
        }
    }

    // Renderizar Tarjetas
    function renderCards(dataArray) {
        let countA = 0;
        let countF = 0;

        dataArray.forEach(item => {
            const estado = item.estado ? item.estado.toLowerCase() : 'pendiente';
            const isFinalizado = estado === 'finalizado';
            
            // Formatear Equipos a pequeños badges visuales
            const equiposList = (item.equipos || '').split(',').map(eq => eq.trim()).filter(Boolean);
            const eqHTML = equiposList.map(eq => `<span class="eq-badge"><i class="fa-solid fa-tag"></i> ${eq}</span>`).join('');

            const card = document.createElement('div');
            card.className = `dash-card glass-panel fade-in ${isFinalizado ? 'card-disabled' : ''}`;
            
            card.innerHTML = `
                <div class="card-top">
                    <div class="user-info">
                        <h4><i class="fa-regular fa-user"></i> ${item.nombre || 'Desconocido'}</h4>
                        <span class="carrera-text">${item.carrera || ''}</span>
                    </div>
                </div>
                
                <div class="fechas-info py-2">
                    <div class="fecha-box">
                        <small>Sale:</small>
                        <span><i class="fa-regular fa-calendar-minus"></i> ${item.fecha_req || item.fecha_prestamo || '-'}</span>
                    </div>
                    <div class="fecha-divisor"><i class="fa-solid fa-angle-right"></i></div>
                    <div class="fecha-box">
                        <small>Regresa:</small>
                        <span class="text-primary"><i class="fa-regular fa-calendar-check"></i> ${item.fecha_devolucion || '-'}</span>
                    </div>
                </div>

                <div class="equipos-container py-2">
                    ${eqHTML || '<span class="text-muted">Sin equipos</span>'}
                </div>

                <div class="card-bottom">
                    ${!isFinalizado ? `
                        <button class="btn-card-action" onclick="openModal('${item.row}', '${item.nombre || 'Usuario'}')">
                            <span>Finalizar Devolución</span> <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    ` : `
                        <div class="status-finalizado text-success">
                            <i class="fa-solid fa-circle-check"></i> Completado
                        </div>
                    `}
                </div>
            `;

            if (isFinalizado) {
                gridFinalizados.appendChild(card);
                countF++;
            } else {
                gridActivos.appendChild(card);
                countA++;
            }
        });

        // Actualizar UI
        countActivos.innerText = countA;
        countFinalizados.innerText = countF;

        if (countA === 0) emptyActivos.style.display = 'block';
        if (countF === 0) emptyFinalizados.style.display = 'block';
    }

    /*function mostrarMockData() {
        const mock = [
            {row: 2, nombre: "Miguel Islas", carrera: "Ing. Sistemas", fecha_req: "2026-02-20", fecha_devolucion: "2026-02-21", equipos: "Switch de red, Cable VGA", estado: "Pendiente"},
            {row: 3, nombre: "Valeria Gómez", carrera: "Administración", fecha_req: "2026-02-20", fecha_devolucion: "2026-02-20", equipos: "Control Proyector Hitachi", estado: "Pendiente"},
            {row: 4, nombre: "Juan Pérez", carrera: "Diseño Gráfico", fecha_req: "2026-02-18", fecha_devolucion: "2026-02-19", equipos: "Adaptador VGA-HDMI, Bocinas", estado: "Finalizado"}
        ];
        renderCards(mock);
    }*/ 

    // Eventos UI Simples
    btnRefresh.addEventListener('click', loadData);
    document.addEventListener('DOMContentLoaded', loadData);

    // Modal
    function openModal(rowIndex, nombre) {
        document.getElementById('lblNombre').innerText = nombre;
        document.getElementById('modalRowIndex').value = rowIndex;
        document.getElementById('observaciones').value = '';
        modal.classList.add('active');
    }

    const closeModal = () => modal.classList.remove('active');
    document.getElementById('btnCloseModal').onclick = closeModal;
    document.getElementById('btnCancelModal').onclick = closeModal;
    modal.onclick = (e) => { if(e.target === modal) closeModal(); };

    // Envío del Modal
    formFinalizar.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btnSubmit = formFinalizar.querySelector('button[type="submit"]');
        const iconOriginal = btnSubmit.innerHTML;
        btnSubmit.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin"></i> Procesando...`;
        btnSubmit.disabled = true;

        const data = {
            action: 'updateStatus',
            row: document.getElementById('modalRowIndex').value,
            estado: 'Finalizado',
            observaciones: document.getElementById('observaciones').value
        };

        try {
            await fetch(scriptURL, { 
                method: "POST", 
                body: JSON.stringify(data),
                headers: { 'Content-Type': 'application/json' }
            });
            closeModal();
            loadData(); 
        } catch (e) {
            console.log("Mock Post OK");
            closeModal();
            loadData();
        } finally {
            btnSubmit.innerHTML = iconOriginal;
            btnSubmit.disabled = false;
        }
    });

</script>
</body>
</html>
