const actividadesAgenteDatos=JSON.parse(document.getElementById('actividadesAgenteDatos').textContent||'{}');
// Datos para los charts
        const departamentosData = actividadesAgenteDatos.departamentos;
        const usuariosData = actividadesAgenteDatos.usuarios;
        const tiposData = actividadesAgenteDatos.tipos;
        const clientesData = actividadesAgenteDatos.clientes;
        const tendenciasData = actividadesAgenteDatos.tendencias;

        // Paleta oficial Russell Bedford
        const colors = [
            '#00aed2', // Azul celeste
            '#324693', // Azul oscuro
            '#945295', // Violeta
            '#eb9326', // Naranja
            '#939598', // Gris
            '#00b9b1'  // Verde agua
        ];
        // Función para repetir colores si hay más categorías que colores
        function getColorArray(len) {
            const arr = [];
            for (let i = 0; i < len; i++) {
                arr.push(colors[i % colors.length]);
            }
            return arr;
        }

        // 1. Chart de Actividades por Departamento (Dona)
        if (departamentosData.length > 0) {
            const ctxDepartamentos = document.getElementById('departamentosChart').getContext('2d');
            new Chart(ctxDepartamentos, {
                type: 'doughnut',
                data: {
                    labels: departamentosData.map(item => item.departamento),
                    datasets: [{
                        data: departamentosData.map(item => item.cantidad),
                        backgroundColor: getColorArray(departamentosData.length),
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // 2. Chart de Top 5 Usuarios por Horas (Barras Horizontales)
        if (usuariosData && Object.keys(usuariosData).length > 0) {
            const ctxUsuarios = document.getElementById('usuariosChart').getContext('2d');
            
            // Convertir el objeto a array manteniendo el orden correcto
            const usuariosArray = Object.entries(usuariosData)
                .sort((a, b) => b[1].total_horas - a[1].total_horas) // Ordenar por horas descendente
                .map(entry => entry[1]); // Tomar solo los datos del usuario
            
            new Chart(ctxUsuarios, {
                type: 'bar',
                data: {
                    labels: usuariosArray.map(item => item.nombre),
                    datasets: [{
                        label: 'Horas',
                        data: usuariosArray.map(item => Math.round(item.total_horas * 100) / 100), // Redondear a 2 decimales
                        backgroundColor: getColorArray(usuariosArray.length),
                        borderColor: getColorArray(usuariosArray.length),
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // 3. Chart de Actividades por Tipo (Dona)
        if (tiposData.length > 0) {
            const ctxTipos = document.getElementById('tiposChart').getContext('2d');
            new Chart(ctxTipos, {
                type: 'doughnut',
                data: {
                    labels: tiposData.map(item => item.actividad),
                    datasets: [{
                        data: tiposData.map(item => item.cantidad),
                        backgroundColor: getColorArray(tiposData.length),
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // 4. Chart de Horas por Cliente (Barras)
        if (clientesData.length > 0) {
            const ctxClientes = document.getElementById('horasClienteChart').getContext('2d');
            new Chart(ctxClientes, {
                type: 'bar',
                data: {
                    labels: clientesData.map(item => item.cliente),
                    datasets: [{
                        label: 'Horas',
                        data: clientesData.map(item => item.horas),
                        backgroundColor: getColorArray(clientesData.length),
                        borderColor: getColorArray(clientesData.length),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // 5. Chart de Tendencias (Línea) - Últimos 6 meses
        if (tendenciasData.length > 0) {
            const ctxTendencias = document.getElementById('tendenciasChart').getContext('2d');
            new Chart(ctxTendencias, {
                type: 'line',
                data: {
                    labels: tendenciasData.map(item => {
                        const fecha = new Date(item.mes + '-01');
                        return fecha.toLocaleDateString('es-ES', { month: 'short', year: '2-digit' });
                    }),
                    datasets: [{
                        label: 'Horas',
                        data: tendenciasData.map(item => item.total_horas_mes),
                        borderColor: '#00aed2',
                        backgroundColor: 'rgba(0, 174, 210, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Actividades',
                        data: tendenciasData.map(item => item.total_actividades_mes),
                        borderColor: '#324693',
                        backgroundColor: 'rgba(50, 70, 147, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Clientes',
                        data: tendenciasData.map(item => item.total_clientes_mes),
                        borderColor: '#945295',
                        backgroundColor: 'rgba(148, 82, 149, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        }
                    },
                    elements: {
                        point: {
                            radius: 4,
                            hoverRadius: 6
                        }
                    }
                }
            });
        }

        // Funcionalidad para el botón de expandir/contraer alertas
        document.addEventListener('DOMContentLoaded', function() {
            const collapseButton = document.querySelector('[data-target="#detalleInactivos"]');
            const collapseElement = document.getElementById('detalleInactivos');
            
            if (collapseButton && collapseElement) {
                // Compatibilidad con Bootstrap 4 y 5
                collapseElement.addEventListener('show.bs.collapse', function() {
                    collapseButton.innerHTML = '<i class="fas fa-chevron-up"></i> Ocultar Detalle';
                });
                
                collapseElement.addEventListener('hide.bs.collapse', function() {
                    collapseButton.innerHTML = '<i class="fas fa-chevron-down"></i> Ver Detalle';
                });
                
                // También manejar el evento click directamente
                collapseButton.addEventListener('click', function() {
                    setTimeout(function() {
                        if (collapseElement.classList.contains('show')) {
                            collapseButton.innerHTML = '<i class="fas fa-chevron-up"></i> Ocultar Detalle';
                        } else {
                            collapseButton.innerHTML = '<i class="fas fa-chevron-down"></i> Ver Detalle';
                        }
                    }, 100);
                });
            }

            // Animación de parpadeo para el icono de alerta
            const alertIcon = document.getElementById('alertIcon');
            const totalInactivosHoy = actividadesAgenteDatos.totalInactivosHoy;
            
            if (alertIcon && totalInactivosHoy > 0) {
                let isRed = false;
                
                // Función de parpadeo usando clases CSS
                function blinkIcon() {
                    if (isRed) {
                        alertIcon.classList.remove('blink-red');
                        alertIcon.classList.add('blink-gray');
                    } else {
                        alertIcon.classList.remove('blink-gray');
                        alertIcon.classList.add('blink-red');
                    }
                    isRed = !isRed;
                }
                
                // Iniciar parpadeo
                blinkIcon(); // Primera vez inmediatamente
                setInterval(blinkIcon, 1000); // Luego cada segundo
            }
        });
