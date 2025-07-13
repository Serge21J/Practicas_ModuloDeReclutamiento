<div class="overflow-y-auto text-gray-900">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                    </svg>
                    Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">
                        Estadisticas
                    </a>
                </div>
            </li>
        </ol>
    </nav>

    
    <div class="grid grid-cols-1 gap-6 items-start">

        {{-- Tabla a la izquierda --}}
        <h1 class="mt-2 text-2xl font-extrabold leading-none tracking-tight text-gray-900 md:text-4xl"> VER ESTADISTICAS
            <span class="text-blue-600">DE VENTAS</span>
        </h1>   

        @if(!$esJefe)
            <div class="my-6 mx-1">
                <label for="tipo" class="block text-sm font-semibold text-gray-700 mb-1">Selecciona la sede</label>
                <select wire:model.live="sede"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="" disabled selected>Seleccione una sede</option>
                    <option value="CHIMBOTE">CHIMBOTE</option>
                    <option value="TRUJILLO">TRUJILLO</option>
                    <option value="CAJAMARCA">CAJAMARCA</option>
                </select>
            </div>
        @endif

        <div class="grid grid-cols-12 w-full gap-4 mb-6">
            <div class="col-span-3" wire:ignore>
                <label for="rango_fecha" class="block text-sm font-medium text-gray-700 mb-1">Rango de
                    fechas</label>
                <input type="text" id="rango_fecha" placeholder="Ingrese intervalo"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
                <table class="min-w-full text-sm border-collapse border border-gray-300 text-gray-900">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 border">Asesora</th>
                            @foreach ($programas as $programa)
                                <th class="px-3 py-2 border">{{ $programa }}</th>
                            @endforeach
                            <th class="px-3 py-2 border">Total</th>
                            <th class="px-3 py-2 border">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($resumen as $fila)
                            <tr @if($fila['nombre'] === 'Total por programa') class="bg-gray-300 font-bold" @endif>
                                <td class="px-3 py-2 border">{{ $fila['nombre'] }}</td>
                                @foreach ($programas as $programa)
                                    <td class="text-center px-3 py-2 border">{{ $fila[$programa] }}</td>
                                @endforeach
                                <td class="text-center font-bold px-3 py-2 border">{{ $fila['total'] }}</td>
                                <td class="text-center px-3 py-2 border">{{ $fila['porcentaje'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Gráfico a la derecha con botón --}}
        <div class="relative w-full">
            <button id="copiarGrafico"
                class="absolute top-0 right-0 mb-2 mr-2 flex items-center gap-2 text-xs text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 rounded-md px-3 py-1.5 transition-all duration-200 z-10">
                <svg id="icon-copy" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h6m-3 -3v6m-6 6h10a2 2 0 002-2V7a2 2 0 00-2-2h-4.586a1 1 0 01-.707-.293l-1.414-1.414A1 1 0 0010.586 3H6a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span id="copiarTexto">Copiar gráfico</span>
            </button>

            <canvas id="resumenChart" class="w-full mt-10"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
    let chart; // guardar el chart en variable global para poder destruirlo si se actualiza

    function renderChart(labels, datasets) {
        const ctx = document.getElementById('resumenChart')?.getContext('2d');
        if (!ctx) return;

        if (chart) {
            chart.destroy(); // eliminar gráfico anterior
        }

        chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                stacked: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Resumen por asesor y programa'
                    },
                    legend: {
                        position: 'top',
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'bottom',
                        formatter: function(value) {
                            return value === 0 ? null : Math.round(value);
                        },
                        font: {
                            weight: 'bold'
                        },
                        color: '#000', // color de los números sobre las barras
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        precision: 0
                    }
                }
            },
            plugins: [ChartDataLabels] // ← ESTA LÍNEA ES NECESARIA
        });

    }

    function configurarBotonCopiar() {
        const btn = document.getElementById('copiarGrafico');
        const icon = document.getElementById('icon-copy');
        const texto = document.getElementById('copiarTexto');
        const canvas = document.getElementById('resumenChart');

        if (!btn || !canvas) return;

        btn.addEventListener('click', async () => {
            try {
                const blob = await new Promise(resolve => canvas.toBlob(resolve));
                const item = new ClipboardItem({ 'image/png': blob });
                await navigator.clipboard.write([item]);

                icon?.classList.add('text-green-400');
                texto.textContent = "¡Copiado!";

                setTimeout(() => {
                    texto.textContent = "Copiar gráfico";
                    icon?.classList.remove('text-green-400');
                }, 2000);
            } catch (error) {
                texto.textContent = "Error al copiar";
                texto.classList.add("text-red-400");
                console.error(error);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        window.addEventListener('chart-updated', (event) => {
            const { labels, datasets } = event.detail[0] || {};

            if (labels && datasets) {
                renderChart(labels, datasets);
                configurarBotonCopiar();
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#rango_fecha", {
            mode: "range", // Selección de rango
            locale: "es", // Español
            dateFormat: "d/m/Y", // Mostrar en formato español (día/mes/año)
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    const fechaInicio = selectedDates[0].toISOString().split('T')[0];
                    const fechaFin = selectedDates[1].toISOString().split('T')[0];

                    // Enviar a Livewire en formato ISO (YYYY-MM-DD)
                    @this.set('fechaInicio', fechaInicio);
                    @this.set('fechaFin', fechaFin);

                    // Mostrar en formato visible dd/mm/yyyy
                    const mostrarInicio = selectedDates[0].toLocaleDateString('es-PE');
                    const mostrarFin = selectedDates[1].toLocaleDateString('es-PE');

                }
            }
        });
    });
</script>
