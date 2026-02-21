<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TICS - Préstamo de Equipo</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="area" >
    <ul class="circles">
        <li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li>
    </ul>
</div >

<div class="main-wrapper">
    <div class="container">
        
        <div style="text-align: right; margin-bottom: 1rem;">
            <a href="dashboard.php" class="btn-action" style="text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                <i class="fa-solid fa-lock"></i> Panel Administrador
            </a>
        </div>

        <div class="form-header">
            <div class="logo-circle">
                <i class="fa-solid fa-server"></i>
            </div>
            <h1>Préstamo de equipos <b>TICS</b></h1>
            <p>Hola soy maik</p>
        </div>

        <div class="form-card glass-panel">
            <form id="prestamoForm">
                
                <!-- Type Selector -->
                <div class="tipo-selector-container">
                    <div class="tipo-selector">
                        <label class="tipo-tab">
                            <input type="radio" name="tipo" value="Inmediato" checked>
                            <span class="tab-content">
                                <i class="fa-solid fa-bolt"></i> Préstamo Inmediato
                            </span>
                        </label>
                        <label class="tipo-tab">
                            <input type="radio" name="tipo" value="Agendado">
                            <span class="tab-content">
                                <i class="fa-regular fa-calendar-check"></i> Agendar Préstamo
                            </span>
                        </label>
                        <div class="tab-indicator"></div>
                    </div>
                </div>

                <div class="form-content fade-in">
                    
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fa-regular fa-id-card"></i>
                            <h3>Datos del Estudiante / Profesor</h3>
                        </div>
                        
                        <div class="grid-2">
                            <div class="form-group custom-input">
                                <input type="text" id="nombre" name="nombre" required placeholder=" ">
                                <label for="nombre">Nombre Completo</label>
                            </div>
                            <div class="form-group custom-input">
                                <input type="text" id="matricula" name="matricula" required placeholder=" ">
                                <label for="matricula">Matrícula o Nómina</label>
                            </div>
                        </div>
                        
                        <div class="grid-2">
                            <div class="form-group custom-input">
                                <input type="text" id="carrera" name="carrera" required placeholder=" ">
                                <label for="carrera">Carrera / Academia</label>
                            </div>
                            <div class="form-group custom-input">
                                <input type="text" id="semestre" name="semestre" placeholder=" ">
                                <label for="semestre">Semestre (Opcional)</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-title">
                            <i class="fa-regular fa-clock"></i>
                            <h3>Detalles de Tiempos</h3>
                        </div>

                        <!-- Bloque para Inmediato -->
                        <div id="bloque_inmediato" class="grid-2 animated-block">
                            <div class="form-group">
                                <span class="input-label-fixed">Fecha Solicitud (Hoy)</span>
                                <div class="date-input-wrapper readonly">
                                    <i class="fa-regular fa-calendar-days"></i>
                                    <input type="date" id="fecha_hoy" name="fecha_hoy" readonly>
                                </div>
                            </div>
                            <div class="form-group">
                                <span class="input-label-fixed">Fecha de Devolución</span>
                                <div class="date-input-wrapper required-wrapper">
                                    <i class="fa-solid fa-calendar-arrow-up"></i>
                                    <input type="date" id="fecha_devo_inmediato" required>
                                </div>
                            </div>
                        </div>

                        <!-- Bloque para Agendado -->
                        <div id="bloque_agendado" class="grid-2 animated-block" style="display: none;">
                            <div class="form-group">
                                <span class="input-label-fixed">Fecha Requerida</span>
                                <div class="date-input-wrapper required-wrapper">
                                    <i class="fa-solid fa-calendar-plus"></i>
                                    <input type="date" id="fecha_agendada_req">
                                </div>
                            </div>
                            <div class="form-group">
                                <span class="input-label-fixed">Fecha de Devolución</span>
                                <div class="date-input-wrapper required-wrapper">
                                    <i class="fa-solid fa-calendar-arrow-up"></i>
                                    <input type="date" id="fecha_devo_agendada">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-title">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            <h3>Selección de Equipo</h3>
                            <span class="subtitle-hint">Click en la tarjeta para seleccionar</span>
                        </div>
                        
                        <div class="equipment-grid">
                            <label class="eq-card">
                                <input type="checkbox" name="equipos" value="Switch de red">
                                <div class="eq-card-inner">
                                    <div class="eq-icon"><i class="fa-solid fa-network-wired"></i></div>
                                    <span class="eq-text">Switch de red</span>
                                    <div class="check-circle"><i class="fa-solid fa-check"></i></div>
                                </div>
                            </label>
                            <label class="eq-card">
                                <input type="checkbox" name="equipos" value="Cable VGA">
                                <div class="eq-card-inner">
                                    <div class="eq-icon"><i class="fa-solid fa-cable-car"></i></div>
                                    <span class="eq-text">Cable VGA</span>
                                    <div class="check-circle"><i class="fa-solid fa-check"></i></div>
                                </div>
                            </label>
                            <label class="eq-card">
                                <input type="checkbox" name="equipos" value="Adaptador VGA-HDMI">
                                <div class="eq-card-inner">
                                    <div class="eq-icon"><i class="fa-solid fa-plug"></i></div>
                                    <span class="eq-text">Adaptador VGA-HDMI</span>
                                    <div class="check-circle"><i class="fa-solid fa-check"></i></div>
                                </div>
                            </label>
                            <label class="eq-card">
                                <input type="checkbox" name="equipos" value="Bocinas">
                                <div class="eq-card-inner">
                                    <div class="eq-icon"><i class="fa-solid fa-volume-high"></i></div>
                                    <span class="eq-text">Bocinas</span>
                                    <div class="check-circle"><i class="fa-solid fa-check"></i></div>
                                </div>
                            </label>
                            <label class="eq-card">
                                <input type="checkbox" name="equipos" value="Control proyector Hitachi">
                                <div class="eq-card-inner">
                                    <div class="eq-icon"><i class="fa-solid fa-gamepad"></i></div>
                                    <span class="eq-text">Control Proyector</span>
                                    <div class="check-circle"><i class="fa-solid fa-check"></i></div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-glow">
                            <span>Confirmar Solicitud</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>

                </div>
            </form>
        </div>
        
        <div class="footer-credits">
            <p>Departamento de Tics &copy; 2026</p>
        </div>
    </div>
</div>

<script>
    const scriptURL = "https://script.google.com/macros/s/AKfycbxzq5fM7I98KpN6OsTsNluF4oMfBkUDkkilng9ezhhs2R78Q2OElrlgessPlAaXhxMAMg/exec";

    // Set today dates globally
    const todayStr = new Date().toISOString().split('T')[0];
    document.getElementById('fecha_hoy').value = todayStr;

    // Type Selector Logic
    const radios = document.querySelectorAll('input[name="tipo"]');
    const bInmediato = document.getElementById('bloque_inmediato');
    const bAgendado = document.getElementById('bloque_agendado');
    const fDevoInmediato = document.getElementById('fecha_devo_inmediato');
    const fAgendadaReq = document.getElementById('fecha_agendada_req');
    const fDevoAgendada = document.getElementById('fecha_devo_agendada');

    radios.forEach(radio => {
        radio.addEventListener('change', (e) => {
            if(e.target.value === 'Inmediato') {
                bInmediato.style.display = 'grid';
                bAgendado.style.display = 'none';
                fDevoInmediato.required = true;
                fAgendadaReq.required = false;
                fDevoAgendada.required = false;
            } else {
                bInmediato.style.display = 'none';
                bAgendado.style.display = 'grid';
                fDevoInmediato.required = false;
                fAgendadaReq.required = true;
                fDevoAgendada.required = true;

                if(!fAgendadaReq.value){
                    let tmr = new Date();
                    tmr.setDate(tmr.getDate() + 1);
                    fAgendadaReq.value = tmr.toISOString().split('T')[0];
                }
            }
        });
    });

    // Form Submit Logic
    document.getElementById("prestamoForm").addEventListener("submit", async function(e) {
        e.preventDefault();
        
        const btn = e.target.querySelector('button[type="submit"]');
        const spanBtn = btn.querySelector('span');
        const iconBtn = btn.querySelector('i');
        
        const originalText = spanBtn.innerText;
        spanBtn.innerText = 'Procesando...';
        iconBtn.className = "fa-solid fa-spinner fa-spin";
        btn.disabled = true;

        const form = e.target;
        
        const equiposSeleccionados = [...form.querySelectorAll("input[name='equipos']:checked")]
            .map(el => el.value).join(", ");

        if (!equiposSeleccionados) {
            alert("⚠️ Selecciona al menos un equipo de la lista.");
            resetButton();
            return;
        }

        let fSolicitud = todayStr;
        let fPrestamo = "";
        let fDevolucion = "";
        const tipoPrestamo = form.querySelector('input[name="tipo"]:checked').value;

        if(tipoPrestamo === 'Inmediato') {
            fPrestamo = todayStr;
            fDevolucion = fDevoInmediato.value;
        } else {
            fPrestamo = fAgendadaReq.value;
            fDevolucion = fDevoAgendada.value;
        }

        const data = {
            tipo: tipoPrestamo,
            nombre: form.nombre.value,
            matricula: form.matricula.value,
            carrera: form.carrera.value,
            semestre: form.semestre.value,
            fecha_solicitud: fSolicitud, 
            fecha_prestamo: fPrestamo, 
            fecha_devolucion: fDevolucion,
            equipos: equiposSeleccionados
        };

        try {

            const response = await fetch(scriptURL, {
                method: "POST",
                body: new URLSearchParams(data)
            });

            const resultText = await response.text();
            console.log(resultText);

            if (resultText.includes("OK") || resultText.includes("success")) {
                alert("✨ Solicitud registrada con éxito!");
            } else {
                throw new Error("Error del servidor");
            }

        } catch (error) {
            console.error(error);
            alert("Ups! Ocurrió un error al enviar.");
        } finally {
            resetButton();
        }

        function resetButton(){
            spanBtn.innerText = originalText;
            iconBtn.className = "fa-solid fa-arrow-right";
            btn.disabled = false;
        }
    });
</script>

</body>
</html>
