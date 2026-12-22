const configNode = document.getElementById('admin-agente-config');
        const dashboardConfig = configNode ? JSON.parse(configNode.textContent || '{}') : {};
        const departamentosData = dashboardConfig.departamentos || [];
        const usuariosData = dashboardConfig.usuarios || [];
        const tiposData = dashboardConfig.tipos || [];
        const clientesData = dashboardConfig.clientes || [];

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
        if (usuariosData.length > 0) {
            const ctxUsuarios = document.getElementById('usuariosChart').getContext('2d');
            new Chart(ctxUsuarios, {
                type: 'bar',
                data: {
                    labels: usuariosData.map(item => item.usuario),
                    datasets: [{
                        label: 'Horas',
                        data: usuariosData.map(item => item.horas),
                        backgroundColor: getColorArray(usuariosData.length),
                        borderColor: getColorArray(usuariosData.length),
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
            const ctxClientes = document.getElementById('clientesChart').getContext('2d');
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
