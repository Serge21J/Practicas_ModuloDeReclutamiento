<div x-data="{ open: false, fechaSeleccionada: '' }" 
     @abrir-modal.window="fechaSeleccionada = $event.detail.fecha; open = true"
     @keydown.escape.window="open = false"
     @cerrar-modal.window="open = false"
     class="relative">


    <!-- Modal Fondo -->
    <div
        x-show="open"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <!-- Modal Caja -->
        <div
            x-show="open"
            @click.away="open = false"
            class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
        >
            <h2 class="text-xl font-bold mb-4">Crear Evento</h2>

            <p class="mb-4">Fecha seleccionada: <span class="font-semibold" x-text="fechaSeleccionada"></span></p>

            <div class="mb-4">
                <label for="tipoEvento" class="block text-sm font-medium mb-1">Tipo de evento</label>
                <select
                    id="tipoEvento"
                    wire:model="eventoId"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Seleccione un tipo</option>
                    @foreach($tiposEventos as $evento)
                        <option value="{{ $evento->id }}">{{ $evento->descripcion . '-' . $evento->institucion->nombre }}</option>
                    @endforeach
                </select>
                @error('eventoId')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-2">
                <button
                    @click="open = false"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition"
                >
                    Cancelar
                </button>
                <button
                    @click="$wire.crearEvento(fechaSeleccionada).then((result) => {
                        if (!result.hasErrors) { open = false }
                    })"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                >
                    Crear
                </button>

            </div>
        </div>
    </div>

    <!-- Aquí va el calendario -->
    <div>
        @if($periodoId)
            <div wire:ignore>
                <div id="calendar"></div>
            </div>
        @else
            <div class="p-4 text-center text-gray-700 border rounded bg-gray-100">
                Por favor, <strong>elige un período</strong> para mostrar el calendario.
            </div>
        @endif
    </div>


    <div 
        x-data="{ show: false, mensaje: '', timeout: null }"
        x-on:evento-creado.window="
            mensaje = $event.detail;
            show = true;
            clearTimeout(timeout);
            timeout = setTimeout(() => show = false, 3000);
        "
        x-show="show"
        x-transition
        class="fixed bottom-5 right-5 flex items-center p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-300 shadow-lg z-50"
        role="alert"
    >
        <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path d="M16.707 5.293a1 1 0 0 0-1.414 0L9 11.586 6.707 9.293a1 1 0 1 0-1.414 1.414l3 3a1 1 0 0 0 1.414 0l7-7a1 1 0 0 0 0-1.414Z"/>
        </svg>
        <span class="sr-only">Success</span>
        <div>
            <span class="font-medium">¡Hecho!</span>
            <span x-text="mensaje"></span>
        </div>
    </div>

</div>





@push('scripts')
<script>
    let calendar;
    function inicializarCalendario(eventos) {
        const calendarEl = document.getElementById('calendar');
        if (!calendarEl) return;

        if (calendar) {
            calendar.destroy();
        }

        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es', // idioma español
            height: 800,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,listWeek'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                day: 'Día',
                list: 'Lista'
            },
            events: eventos,
            eventColor: '#6B7280', // gris medio
            eventTextColor: '#ffffff',
            eventBorderColor: '#6b7280', // borde más oscuro
            dateClick: function(info) {
                window.dispatchEvent(new CustomEvent('abrir-modal', {
                    detail: { fecha: info.dateStr }
                }));
            },eventContent: function(arg) {
                return {
                    html: `
                        <div class="flex items-center space-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9 2a1 1 0 00-1 1H5a2 2 0 00-2 2v11a2 2 0 002 2h10a2 2 0 002-2V5a2 2 0 00-2-2h-3a1 1 0 00-1-1H9zM8 4h4v1H8V4z" />
                            </svg>
                            <span class="whitespace-normal break-words">${arg.event.title}</span>
                            <button 
                                data-event-id="${arg.event.id}" 
                                class="ml-1 bg-red-500 hover:bg-red-600 text-white rounded px-1 py-0.5 text-xs eliminar-evento">
                                ✕
                            </button>
                        </div>
                    `
                };
            }
            });
        

        calendar.render();
    }

    document.addEventListener('click', function(e) {
        console.log('Evento click en el documento', e);
        if (e.target && e.target.classList.contains('eliminar-evento')) {
            console.log('Evento click eliminar', e);
            e.stopPropagation();
            const eventId = e.target.getAttribute('data-event-id');
            if (confirm('¿Desea eliminar este evento?')) {
                window.dispatchEvent(new CustomEvent('eliminar-evento', {
                    detail: { id: eventId }
                }));
            }
        }
    });


    document.addEventListener('livewire:load', () => {
        let eventos = @json($eventos);
        inicializarCalendario(eventos);
    });

    window.addEventListener('eventos-actualizados', (e) => {
        console.log('Eventos recibidos dinámicamente', e.detail.eventos);
        inicializarCalendario(e.detail.eventos);
    });
</script>
@endpush
