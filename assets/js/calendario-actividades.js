const configNode = document.getElementById('calendario-config');
const calendarConfig = configNode ? JSON.parse(configNode.textContent || '{}') : {};

        document.addEventListener('DOMContentLoaded', function() {
            // Configuración del calendario
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                },
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    day: 'Día',
                    list: 'Lista'
                },
                height: 'auto',
                editable: false,
                selectable: true,
                selectMirror: true,
                dayMaxEvents: true,
                weekends: true,
                
                // Eventos del calendario
                events: function(fetchInfo, successCallback, failureCallback) {
                    // Cargar eventos desde la base de datos
                    fetch('/actividades/calendario/datos?user_id=' + encodeURIComponent(calendarConfig.userId || 0))
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Error en la respuesta del servidor');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (Array.isArray(data)) {
                                var events = data.map(function(item) {
                                    return {
                                        id: item.id,
                                        title: item.title,
                                        start: item.start,
                                        end: item.end,
                                        backgroundColor: item.backgroundColor,
                                        borderColor: item.borderColor,
                                        extendedProps: item.extendedProps || {}
                                    };
                                });
                                successCallback(events);
                            } else {
                                successCallback([]);
                            }
                        })
                        .catch(error => {
                            failureCallback(error);
                        });
                },

                // Manejar clic en evento
                eventClick: function(info) {
                    showEventDetails(info.event);
                },

                // Manejar selección de fecha
                select: function(info) {
                    calendar.unselect();
                },

                // Configuración de fechas
                firstDay: 1, // Lunes
                slotMinTime: '08:00:00',
                slotMaxTime: '18:00:00',
                
                // Configuración de vistas
                views: {
                    dayGridMonth: {
                        dayMaxEvents: 4
                    },
                    timeGridWeek: {
                        slotDuration: '00:30:00'
                    }
                }
            });

            calendar.render();

            // Función para mostrar detalles del evento
            function showEventDetails(event) {
                var modalBody = document.getElementById('eventModalBody');
                var modalTitle = document.getElementById('eventModalLabel');
                
                modalTitle.textContent = event.title;
                
                var html = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="event-detail">
                                <label><i class="fas fa-calendar"></i> Fecha:</label>
                                <p>${event.start.toLocaleDateString('es-ES', { 
                                    weekday: 'long', 
                                    year: 'numeric', 
                                    month: 'long', 
                                    day: 'numeric' 
                                })}</p>
                            </div>
                            <div class="event-detail">
                                <label><i class="fas fa-clock"></i> Horario:</label>
                                <p>${event.start.toLocaleTimeString('es-ES', { 
                                    hour: '2-digit', 
                                    minute: '2-digit' 
                                })} - ${event.end.toLocaleTimeString('es-ES', { 
                                    hour: '2-digit', 
                                    minute: '2-digit' 
                                })}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="event-detail">
                                <label><i class="fas fa-user"></i> Cliente:</label>
                                <p>${event.extendedProps.cliente || 'No especificado'}</p>
                            </div>
                            <div class="event-detail">
                                <label><i class="fas fa-tasks"></i> Actividad:</label>
                                <p>${event.extendedProps.actividad || 'No especificado'}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="event-detail">
                                <label><i class="fas fa-building"></i> Departamento:</label>
                                <p>${event.extendedProps.departamento || 'No especificado'}</p>
                            </div>
                            ${event.extendedProps.ejercicio_anio ? `
                            <div class="event-detail">
                                <label><i class="fas fa-calendar-alt"></i> Ejercicio:</label>
                                <p>${event.extendedProps.ejercicio_anio}</p>
                            </div>
                            ` : ''}
                            ${event.extendedProps.ubicacion ? `
                            <div class="event-detail">
                                <label><i class="fas fa-map-marker-alt"></i> Ubicación:</label>
                                <p>${event.extendedProps.ubicacion}</p>
                            </div>
                            ` : ''}
                            ${event.extendedProps.comentario ? `
                            <div class="event-detail">
                                <label><i class="fas fa-comment"></i> Comentario:</label>
                                <p>${event.extendedProps.comentario}</p>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                `;
                
                modalBody.innerHTML = html;
                
                $('#eventModal').modal('show');
            }
        });
