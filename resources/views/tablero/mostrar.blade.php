<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablero Informativo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .vista-animada {
            transition: opacity 0.55s ease, transform 0.55s ease;
        }
        .vista-saliendo {
            opacity: 0;
            transform: translateY(10px) scale(0.99);
        }
        .vista-activa {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    </style>
</head>
<body class="bg-slate-950 text-white min-h-screen p-3 sm:p-6 relative overflow-x-hidden">
    <!-- Resplandor ambiental sutil de fondo -->
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-indigo-900/20 via-slate-950 to-slate-950 -z-10"></div>

    <div class="max-w-[1600px] mx-auto">
        <!-- Barra superior fluida y adaptable -->
        <header class="relative overflow-hidden flex flex-col xl:flex-row items-center justify-center bg-slate-900/80 backdrop-blur-md px-4 sm:px-6 py-4 rounded-2xl mb-6 border border-slate-800 shadow-xl gap-3 sm:gap-4">
            
            <!-- Título con tamaño fluido (clamp) -->
            <div class="w-full xl:px-56 text-center">
                <h1 class="text-[clamp(1.25rem,3vw,2.5rem)] leading-tight font-extrabold tracking-wider bg-gradient-to-r from-indigo-300 via-indigo-400 to-purple-400 bg-clip-text text-transparent break-words">
                    TABLERO DE INFORMACIÓN DE MPA
                </h1>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-1.5 flex flex-wrap items-center justify-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                    <span>Sync cada 5s</span>
                    <span>•</span>
                    <span>Última: <span id="ultimaHora" class="text-slate-300 font-mono">--:--:--</span></span>
                    <span>•</span>
                    <span class="text-indigo-300 font-medium">Siguiente vista en <span id="contadorSegundos" class="font-mono font-bold text-white">10</span>s</span>
                </p>
            </div>

            <!-- Selector de fecha -->
            <div class="xl:absolute xl:right-6 flex items-center gap-2.5 shrink-0">
                <label for="filtroFecha" class="text-xs font-medium uppercase tracking-wider text-slate-400">
                    Fecha:
                </label>
                <input type="date" id="filtroFecha" value="{{ $fechaSeleccionada }}"
                       class="bg-slate-800/90 hover:bg-slate-800 border border-slate-700 hover:border-indigo-500/60 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 text-slate-100 rounded-xl px-3 py-1.5 sm:px-3.5 sm:py-2 text-xs sm:text-sm font-medium shadow-inner transition-all duration-200 outline-none cursor-pointer [color-scheme:dark]">
            </div>

            <!-- Barra de progreso fluida en el borde inferior del encabezado -->
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-800/90">
                <div id="barraProgreso" style="width: 0%;" class="h-full bg-gradient-to-r from-indigo-500 via-purple-500 to-emerald-400 transition-[width] duration-100 linear"></div>
            </div>
        </header>

        <!-- DIAPOSITIVA 1: Contenedor principal en 2 columnas (General + Programación) -->
        <div id="vistaPrincipal" class="vista-animada vista-activa grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 items-start">
            
            <!-- Bloque 1: Información General -->
            <section class="bg-slate-900/75 backdrop-blur-md border border-amber-500/30 rounded-2xl p-4 sm:p-6 shadow-xl min-w-0">
                <div class="flex items-center gap-2.5 border-b border-slate-800 pb-3 sm:pb-4 mb-4 sm:mb-5">
                    <span class="w-3 h-3 rounded-full bg-amber-400 shadow-[0_0_10px_rgba(251,191,36,0.6)] shrink-0"></span>
                    <h2 class="text-base sm:text-lg xl:text-xl font-bold tracking-wide text-amber-400 truncate">INFORMACIÓN GENERAL</h2>
                </div>
                <div id="contenedorGeneral" class="space-y-3 sm:space-y-4">
                    <p class="text-slate-400 text-sm">Cargando...</p>
                </div>
            </section>

            <!-- Bloque 2: Información del Día Seleccionado -->
            <section class="lg:col-span-2 bg-slate-900/75 backdrop-blur-md border border-indigo-500/30 rounded-2xl p-4 sm:p-6 shadow-xl flex flex-col min-w-0">
                <div class="flex flex-wrap justify-between items-center gap-2 border-b border-slate-800 pb-3 sm:pb-4 mb-4 sm:mb-5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-3 h-3 rounded-full bg-indigo-400 shadow-[0_0_10px_rgba(129,140,248,0.6)] shrink-0"></span>
                        <h2 class="text-base sm:text-lg xl:text-xl font-bold tracking-wide text-indigo-400 truncate">PROGRAMACIÓN DEL DÍA</h2>
                    </div>
                    <span id="etiquetaFecha" class="bg-indigo-950/90 border border-indigo-500/40 text-indigo-300 px-3 py-1 rounded-full text-xs sm:text-sm font-mono font-semibold shadow-sm shrink-0">
                        {{ $fechaSeleccionada }}
                    </span>
                </div>
                <div id="contenedorFecha" class="grid grid-cols-1 gap-3 sm:gap-4 items-stretch">
                    <p class="text-slate-400 text-sm">Cargando...</p>
                </div>
            </section>

        </div>

        <!-- DIAPOSITIVA 2: Pruebas de Software a pantalla completa -->
        <section id="seccionPruebasSoftware" class="vista-animada vista-saliendo hidden bg-slate-900/75 backdrop-blur-md border border-emerald-500/30 rounded-2xl p-4 sm:p-6 shadow-xl min-w-0">
            <div class="flex flex-wrap justify-between items-center gap-2 border-b border-slate-800 pb-3 sm:pb-4 mb-4 sm:mb-5">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-3 h-3 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.6)] shrink-0"></span>
                    <h2 class="text-base sm:text-lg xl:text-xl font-bold tracking-wide text-emerald-400 truncate">PRUEBAS DE SOFTWARE</h2>
                </div>
                <span id="etiquetaFechaPruebas" class="bg-emerald-950/90 border border-emerald-500/40 text-emerald-300 px-3 py-1 rounded-full text-xs sm:text-sm font-mono font-semibold shadow-sm shrink-0">
                    {{ $fechaSeleccionada }}
                </span>
            </div>
            <div id="contenedorPruebasSoftware" class="grid grid-cols-1 gap-3 sm:gap-4 items-stretch">
                <p class="text-slate-400 text-sm">Cargando...</p>
            </div>
        </section>
    </div>

    <script>
        const inputFecha = document.getElementById('filtroFecha');

        // Fecha actual calculada por Laravel (zona horaria del servidor).
        let fechaDelSistema = @json($fechaSistema);

        // Al abrir el tablero, iniciar siempre en la fecha actual.
        inputFecha.value = fechaDelSistema;
        const vistaPrincipal = document.getElementById('vistaPrincipal');
        const contenedorGeneral = document.getElementById('contenedorGeneral');
        const contenedorFecha = document.getElementById('contenedorFecha');
        const seccionPruebasSoftware = document.getElementById('seccionPruebasSoftware');
        const contenedorPruebasSoftware = document.getElementById('contenedorPruebasSoftware');
        const etiquetaFecha = document.getElementById('etiquetaFecha');
        const etiquetaFechaPruebas = document.getElementById('etiquetaFechaPruebas');
        const ultimaHora = document.getElementById('ultimaHora');
        const barraProgreso = document.getElementById('barraProgreso');
        const contadorSegundos = document.getElementById('contadorSegundos');

        const DURACION_MS = 10000; // 10 segundos por pantalla
        let vistaActual = 0;       // 0 = General + Programación, 1 = Pruebas de Software
        let tiempoTranscurrido = 0;
        let enTransicion = false;
        let actualizacionEnCurso = false;

        function escapeHTML(str) {
            if (!str) return '';
            return str.replace(/[&<>'"]/g, tag => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
            }[tag]));
        }

        function obtenerClasesTexto(totalItems, longitudTexto) {
            if (totalItems === 1 && longitudTexto < 180) {
                return 'text-sm sm:text-base xl:text-xl';
            }
            if (totalItems <= 2 && longitudTexto < 300) {
                return 'text-xs sm:text-sm xl:text-lg';
            }
            return 'text-xs sm:text-sm xl:text-base';
        }

        function ejecutarAnimacionCambio(nuevaVista) {
            if (enTransicion || nuevaVista === vistaActual) return;
            enTransicion = true;

            const saliente = vistaActual === 0 ? vistaPrincipal : seccionPruebasSoftware;
            const entrante = nuevaVista === 0 ? vistaPrincipal : seccionPruebasSoftware;

            // 1. Animación de salida de la pantalla actual
            saliente.classList.remove('vista-activa');
            saliente.classList.add('vista-saliendo');

            setTimeout(() => {
                // 2. Intercambiar visibilidad
                saliente.classList.add('hidden');
                entrante.classList.remove('hidden');

                // Forzar reflow para que la transición de entrada se ejecute suave
                void entrante.offsetWidth;

                entrante.classList.remove('vista-saliendo');
                entrante.classList.add('vista-activa');

                vistaActual = nuevaVista;
                enTransicion = false;
            }, 450);
        }

        // Reloj independiente cada 100ms para mover la barra fluida y cambiar cada 10s exactos
        setInterval(() => {
            if (enTransicion) return;

            tiempoTranscurrido += 100;
            const porcentaje = Math.min(100, (tiempoTranscurrido / DURACION_MS) * 100);
            const segundosRestantes = Math.max(1, Math.ceil((DURACION_MS - tiempoTranscurrido) / 1000));

            barraProgreso.style.width = porcentaje + '%';
            contadorSegundos.textContent = segundosRestantes;

            if (tiempoTranscurrido >= DURACION_MS) {
                tiempoTranscurrido = 0;
                barraProgreso.style.width = '0%';
                ejecutarAnimacionCambio(vistaActual === 0 ? 1 : 0);
            }
        }, 100);

        async function actualizarTablero() {
            // Evita que se ejecuten varias consultas simultáneamente.
            if (actualizacionEnCurso) return;
            actualizacionEnCurso = true;

            try {
                let fecha = inputFecha.value || fechaDelSistema;

                // Primera consulta: además de los datos, el servidor informa la fecha real.
                let response = await fetch(`{{ route('tablero.datos') }}?fecha=${encodeURIComponent(fecha)}`, {
                    cache: 'no-store',
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Error HTTP ${response.status}`);
                }

                let data = await response.json();

                // Si cambió el día o el tablero abrió con una fecha anterior,
                // actualizar el selector y consultar nuevamente con la fecha actual.
                if (data.fechaActual && data.fechaActual !== fechaDelSistema) {
                    fechaDelSistema = data.fechaActual;
                    inputFecha.value = fechaDelSistema;
                    fecha = fechaDelSistema;

                    response = await fetch(`{{ route('tablero.datos') }}?fecha=${encodeURIComponent(fecha)}`, {
                        cache: 'no-store',
                        headers: { 'Accept': 'application/json' }
                    });

                    if (!response.ok) {
                        throw new Error(`Error HTTP ${response.status}`);
                    }

                    data = await response.json();
                }

                // Mostrar la fecha que realmente se está consultando.
                etiquetaFecha.textContent = fecha;
                etiquetaFechaPruebas.textContent = fecha;
                ultimaHora.textContent = data.hora ?? '--:--:--';

                // 1. Renderizar Información General
                if (data.generales.length === 0) {
                    contenedorGeneral.innerHTML = `<p class="text-slate-500 italic text-sm text-center py-8">Sin avisos generales.</p>`;
                } else {
                    contenedorGeneral.innerHTML = data.generales.map(item => {
                        const claseTexto = obtenerClasesTexto(data.generales.length, item.contenido.length);
                        return `
                            <div class="bg-slate-950/70 hover:bg-slate-950 border border-slate-800/80 p-3.5 sm:p-4 rounded-xl border-l-4 border-l-amber-400 transition-all duration-200 shadow-md overflow-hidden">
                                ${item.titulo ? `<h3 class="font-bold text-amber-300 mb-1.5 text-sm sm:text-base xl:text-lg break-words">${escapeHTML(item.titulo)}</h3>` : ''}
                                <p class="text-slate-200 whitespace-pre-line ${claseTexto} leading-relaxed break-words">${escapeHTML(item.contenido)}</p>
                            </div>
                        `;
                    }).join('');
                }

                // 2. Renderizar Información Por Fecha
                const totalFecha = data.porFecha.length;
                if (totalFecha === 0) {
                    contenedorFecha.className = 'grid grid-cols-1 gap-3 sm:gap-4 items-stretch';
                    contenedorFecha.innerHTML = `
                        <div class="flex flex-col items-center justify-center py-12 text-slate-500">
                            <svg class="w-12 h-12 mb-3 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                            <p class="italic text-sm text-center">No hay información programada para esta fecha.</p>
                        </div>`;
                } else {
                    contenedorFecha.className = totalFecha === 1
                        ? 'grid grid-cols-1 gap-3 sm:gap-4 items-stretch'
                        : 'grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4 items-stretch';

                    contenedorFecha.innerHTML = data.porFecha.map(item => {
                        const claseTexto = obtenerClasesTexto(totalFecha, item.contenido.length);
                        return `
                            <div class="bg-slate-950/70 hover:bg-slate-950 border border-slate-800/80 p-4 sm:p-5 rounded-xl border-l-4 border-l-indigo-400 transition-all duration-200 shadow-md overflow-hidden flex flex-col justify-center">
                                ${item.titulo ? `<h3 class="font-bold text-indigo-300 mb-1.5 text-base sm:text-lg xl:text-xl break-words">${escapeHTML(item.titulo)}</h3>` : ''}
                                <p class="text-slate-200 whitespace-pre-line ${claseTexto} leading-relaxed break-words">${escapeHTML(item.contenido)}</p>
                            </div>
                        `;
                    }).join('');
                }

                // 3. Renderizar Pruebas de Software
                const totalPruebas = data.pruebasSoftware ? data.pruebasSoftware.length : 0;
                if (totalPruebas === 0) {
                    contenedorPruebasSoftware.className = 'grid grid-cols-1 gap-3 sm:gap-4 items-stretch';
                    contenedorPruebasSoftware.innerHTML = `
                        <div class="flex flex-col items-center justify-center py-16 text-slate-500">
                            <svg class="w-12 h-12 mb-3 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                            </svg>
                            <p class="italic text-sm text-center">No hay pruebas de software programadas para esta fecha.</p>
                        </div>`;
                } else {
                    if (totalPruebas === 1) {
                        contenedorPruebasSoftware.className = 'grid grid-cols-1 gap-3 sm:gap-4 items-stretch';
                    } else if (totalPruebas === 2) {
                        contenedorPruebasSoftware.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4 items-stretch';
                    } else {
                        contenedorPruebasSoftware.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 items-stretch';
                    }

                    contenedorPruebasSoftware.innerHTML = data.pruebasSoftware.map(item => {
                        const claseTexto = obtenerClasesTexto(totalPruebas, item.contenido.length);
                        return `
                            <div class="bg-slate-950/70 hover:bg-slate-950 border border-slate-800/80 p-4 sm:p-5 rounded-xl border-l-4 border-l-emerald-400 transition-all duration-200 shadow-md overflow-hidden flex flex-col justify-between gap-2.5">
                                ${item.titulo ? `
                                    <div class="flex items-center gap-2 text-emerald-300 font-bold text-sm sm:text-base xl:text-lg">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                        <span class="break-words">Profesor: ${escapeHTML(item.titulo)}</span>
                                    </div>
                                ` : ''}
                                <p class="text-slate-200 whitespace-pre-line ${claseTexto} leading-relaxed break-words">${escapeHTML(item.contenido)}</p>
                            </div>
                        `;
                    }).join('');
                }
            } catch (error) {
                console.error('Error al actualizar el tablero:', error);
            } finally {
                actualizacionEnCurso = false;
            }
        }

        inputFecha.addEventListener('change', actualizarTablero);

        actualizarTablero();
        setInterval(actualizarTablero, 5000);
    </script>
</body>
</html>