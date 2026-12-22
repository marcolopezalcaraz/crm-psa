(function () {
    'use strict';

    const configNode = document.getElementById('cotizadorCatalogo');
    if (!configNode) return;
    const catalogo = JSON.parse(configNode.textContent);
    const p = catalogo.parametros;
    const area = document.getElementById('cotArea');
    const servicio = document.getElementById('cotServicio');
    const estandar = document.getElementById('cotizadorEstandar');
    const recupero = document.getElementById('cotizadorRecupero');
    const precioFinal = document.getElementById('precioFinalConIva');
    const rfPrecioFinal = document.getElementById('rfPrecioFinal');
    const money = new Intl.NumberFormat('es-PY', {maximumFractionDigits: 0});
    const decimal = new Intl.NumberFormat('es-PY', {minimumFractionDigits: 1, maximumFractionDigits: 1});
    const historyNode = document.getElementById('cotizadorHistorico');
    const historyRows = historyNode ? JSON.parse(historyNode.textContent) : [];
    const historyById = new Map(historyRows.map(function (row) { return [String(row.id), row]; }));
    const clienteValor = document.getElementById('cotCliente');
    const clienteSeleccionado = document.getElementById('cotClienteSeleccionado');
    const clienteTipo = document.getElementById('cotClienteTipo');
    const clienteBusqueda = document.getElementById('cotClienteModalBusqueda');
    const clienteResultados = document.getElementById('cotClienteModalResultados');
    let esperaCliente;

    const n = (value) => Math.max(0, Number(value || 0));
    const gs = (value) => 'Gs. ' + money.format(Math.round(value || 0));
    const percent = (part, total) => total > 0 ? decimal.format(part / total * 100) + '%' : '0,0%';
    const field = (name) => document.querySelector('[name="' + name + '"]');

    function cerrarClientes() {
        clienteResultados.innerHTML = '';
    }

    function mostrarClientes(clientes) {
        cerrarClientes();
        if (!clientes.length) {
            const vacio = document.createElement('div');
            vacio.className = 'list-group-item text-muted';
            vacio.textContent = 'Sin coincidencias';
            clienteResultados.appendChild(vacio);
            return;
        }
        clientes.forEach(function (cliente) {
            const opcion = document.createElement('button');
            opcion.type = 'button';
            opcion.className = 'list-group-item list-group-item-action';
            const nombre = document.createElement('span');
            nombre.textContent = cliente.nombre;
            const tipo = document.createElement('span');
            tipo.className = 'badge ml-2 ' + (cliente.tipo === 'prospecto' ? 'badge-warning' : 'badge-primary');
            tipo.textContent = cliente.tipo === 'prospecto' ? 'Cliente potencial' : 'Cliente';
            opcion.appendChild(nombre);
            opcion.appendChild(tipo);
            opcion.addEventListener('click', function () {
                clienteValor.value = cliente.nombre;
                clienteTipo.value = cliente.tipo;
                clienteSeleccionado.value = cliente.nombre;
                cerrarClientes();
                $('#cotizadorClienteBuscadorModal').modal('hide');
            });
            clienteResultados.appendChild(opcion);
        });
    }

    async function buscarClientes(texto) {
        const respuesta = await fetch('cotizador/clientes?search=' + encodeURIComponent(texto), {
            headers: {Accept: 'application/json'}
        });
        const tipo = (respuesta.headers.get('content-type') || '').toLowerCase();
        if (!tipo.includes('application/json')) throw new Error('Respuesta inesperada al buscar clientes.');
        const datos = await respuesta.json();
        if (!respuesta.ok || !Array.isArray(datos)) throw new Error(datos.error || 'No se pudieron buscar los clientes.');
        mostrarClientes(datos);
    }

    clienteBusqueda.addEventListener('input', function () {
        clearTimeout(esperaCliente);
        const texto = this.value.trim();
        if (texto.length < 2) {
            cerrarClientes();
            return;
        }
        esperaCliente = setTimeout(function () {
            buscarClientes(texto).catch(function (error) {
                cerrarClientes();
            });
        }, 250);
    });

    $('#cotizadorClienteBuscadorModal').on('shown.bs.modal', function () {
        clienteBusqueda.value = '';
        cerrarClientes();
        clienteBusqueda.focus();
    }).on('hidden.bs.modal', function () {
        clearTimeout(esperaCliente);
        cerrarClientes();
    });

    document.getElementById('cotizadorForm').addEventListener('submit', function (event) {
        if (clienteValor.value) return;
        event.preventDefault();
        alert('Seleccione un cliente con la lupa antes de guardar la cotización.');
        $('#cotizadorClienteBuscadorModal').modal('show');
    });

    function setText(id, value) {
        const node = document.getElementById(id);
        if (node) node.textContent = value === null || value === undefined || value === '' ? '—' : String(value);
    }

    function clearAndAppendRows(targetId, rows) {
        const target = document.getElementById(targetId);
        target.innerHTML = '';
        rows.forEach(function (values) {
            const tr = document.createElement('tr');
            values.forEach(function (value, index) {
                const td = document.createElement('td');
                td.textContent = String(value);
                if (index > 0) td.classList.add('text-right');
                tr.appendChild(td);
            });
            target.appendChild(tr);
        });
    }

    function showQuoteDetail(row) {
        let detail = {};
        try { detail = JSON.parse(row.detalle_json || '{}'); } catch (error) { detail = {}; }
        const hours = detail.horas || {};
        const costs = detail.costos_hora || {};
        const created = row.created_at ? new Date(String(row.created_at).replace(' ', 'T')) : null;
        const createdLabel = created && !Number.isNaN(created.getTime())
            ? created.toLocaleString('es-PY')
            : (row.created_at || '—');

        setText('cotDetalleNumero', row.numero);
        setText('cotDetalleCliente', row.cliente);
        setText('cotDetalleResponsable', row.responsable);
        setText('cotDetalleCreacion', createdLabel + ' · ' + (row.creado_por_nombre || '—'));
        setText('cotDetalleServicio', (row.area || '—') + ' / ' + (row.servicio || '—'));
        setText('cotDetalleModo', row.modo);
        setText('cotDetalleLugar', row.lugar);
        setText('cotDetalleSugerido', gs(row.precio_sugerido_sin_iva));
        setText('cotDetalleSinIva', gs(row.precio_final_sin_iva));
        setText('cotDetalleIva', gs(row.iva));
        setText('cotDetalleConIva', gs(row.precio_final_con_iva));
        setText('cotDetalleComision', gs(row.comision));
        setText('cotDetalleMargen', gs(row.margen_neto) + ' (' + decimal.format(Number(row.margen_porcentaje || 0)) + '%)');

        const cargos = Array.from(new Set(catalogo.cargos.concat(Object.keys(hours))));
        clearAndAppendRows('cotDetalleHoras', cargos.map(function (cargo) {
            const horas = n(hours[cargo]);
            const costo = n(costs[cargo]);
            return [cargo, decimal.format(horas), gs(costo), gs(horas * costo)];
        }));

        clearAndAppendRows('cotDetalleCostos', [
            ['Salario', gs(detail.salario)],
            ['Otros costos laborales', gs(detail.otros_laborales)],
            ['Costo laboral total', gs(detail.costo_laboral)],
            ['Gasto administrativo', gs(detail.gasto_administrativo)],
            ['Gastos de interior', gs(detail.gastos_interior)],
            ['Participación de asociados', gs(detail.participacion_asociados)],
            ['Participación del equipo', gs(detail.participacion_equipo)],
            ['Honorario fijo', gs(detail.honorario_fijo)],
            ['Honorario variable', gs(detail.honorario_variable)]
        ]);

        const special = detail.especial && typeof detail.especial === 'object' ? detail.especial : {};
        const specialLabels = {
            ejercicio: 'Ejercicio fiscal', monto_recuperar: 'Monto a recuperar', documentos: 'Cantidad de comprobantes',
            productividad: 'Documentos por día', dias_adicionales: 'Días adicionales', dias_junior: 'Días Junior'
        };
        const specialRows = Object.keys(special).map(function (key) {
            const monetary = key === 'monto_recuperar';
            return [specialLabels[key] || key, monetary ? gs(special[key]) : special[key]];
        });
        document.getElementById('cotDetalleEspecialContenedor').classList.toggle('d-none', specialRows.length === 0);
        clearAndAppendRows('cotDetalleEspecial', specialRows);
    }

    function exportQuotePdf(row) {
        if (!window.pdfMake) {
            alert('No se pudo cargar el generador de PDF. Recargue la página e intente nuevamente.');
            return;
        }
        let detail = {};
        try { detail = JSON.parse(row.detalle_json || '{}'); } catch (error) { detail = {}; }
        const hours = detail.horas || {};
        const costs = detail.costos_hora || {};
        const created = row.created_at ? new Date(String(row.created_at).replace(' ', 'T')) : null;
        const createdLabel = created && !Number.isNaN(created.getTime())
            ? created.toLocaleString('es-PY')
            : (row.created_at || '—');
        const cargos = Array.from(new Set(catalogo.cargos.concat(Object.keys(hours))));
        const hoursBody = [[
            {text: 'Cargo', style: 'tableHeader'},
            {text: 'Horas', style: 'tableHeader'},
            {text: 'Costo por hora', style: 'tableHeader'},
            {text: 'Costo total', style: 'tableHeader'}
        ]].concat(cargos.map(function (cargo) {
            const horas = n(hours[cargo]);
            const costo = n(costs[cargo]);
            return [cargo, {text: decimal.format(horas), alignment: 'right'}, {text: gs(costo), alignment: 'right'}, {text: gs(horas * costo), alignment: 'right'}];
        }));
        const costRows = [
            ['Salario', detail.salario],
            ['Otros costos laborales', detail.otros_laborales],
            ['Costo laboral total', detail.costo_laboral],
            ['Gasto administrativo', detail.gasto_administrativo],
            ['Gastos de interior', detail.gastos_interior],
            ['Participación de asociados', detail.participacion_asociados],
            ['Participación del equipo', detail.participacion_equipo],
            ['Honorario fijo', detail.honorario_fijo],
            ['Honorario variable', detail.honorario_variable]
        ];
        const costsBody = [[{text: 'Concepto', style: 'tableHeader'}, {text: 'Monto', style: 'tableHeader'}]]
            .concat(costRows.map(function (item) { return [item[0], {text: gs(item[1]), alignment: 'right'}]; }));
        const metric = function (label, value, color) {
            return {margin: [5, 6], stack: [{text: label, style: 'metricLabel'}, {text: value, bold: true, color: color || '#4a5568', margin: [0, 3, 0, 0]}]};
        };
        const content = [
            {table: {widths: ['*'], body: [[{fillColor: '#20284f', margin: [12, 10], stack: [
                {text: 'DETALLE DE COTIZACIÓN', color: '#55d6e8', bold: true, fontSize: 9},
                {text: row.numero || 'Cotización', color: '#ffffff', bold: true, fontSize: 20, margin: [0, 4, 0, 2]},
                {text: 'Russell Bedford Paraguay', color: '#dce3f0', fontSize: 9}
            ]}]]}, layout: 'noBorders', margin: [0, 0, 0, 14]},
            {columns: [
                {width: '*', stack: [{text: 'Cliente', style: 'label'}, {text: row.cliente || '—', style: 'value'}]},
                {width: '*', stack: [{text: 'Responsable', style: 'label'}, {text: row.responsable || '—', style: 'value'}]},
                {width: '*', stack: [{text: 'Fecha y creador', style: 'label'}, {text: createdLabel + ' · ' + (row.creado_por_nombre || '—'), style: 'value'}]}
            ], columnGap: 12, margin: [0, 0, 0, 10]},
            {columns: [
                {width: '*', stack: [{text: 'Área / Servicio', style: 'label'}, {text: (row.area || '—') + ' / ' + (row.servicio || '—'), style: 'value'}]},
                {width: '*', stack: [{text: 'Modalidad', style: 'label'}, {text: row.modo || '—', style: 'value'}]},
                {width: '*', stack: [{text: 'Lugar', style: 'label'}, {text: row.lugar || '—', style: 'value'}]}
            ], columnGap: 12, margin: [0, 0, 0, 14]},
            {table: {widths: ['*', '*', '*'], body: [
                [metric('Precio sugerido sin IVA', gs(row.precio_sugerido_sin_iva), '#003a8c'), metric('Precio final sin IVA', gs(row.precio_final_sin_iva)), metric('IVA', gs(row.iva))],
                [metric('Total con IVA', gs(row.precio_final_con_iva), '#00a7c4'), metric('Comisión', gs(row.comision)), metric('Margen neto', gs(row.margen_neto) + ' (' + decimal.format(Number(row.margen_porcentaje || 0)) + '%)')]
            ]}, layout: {hLineColor: '#d9dfeb', vLineColor: '#d9dfeb'}, margin: [0, 0, 0, 16]},
            {text: 'Horas y costos por cargo', style: 'sectionTitle'},
            {table: {headerRows: 1, widths: ['*', 55, 90, 90], body: hoursBody}, layout: 'lightHorizontalLines', margin: [0, 0, 0, 16]},
            {text: 'Desglose económico guardado', style: 'sectionTitle'},
            {table: {headerRows: 1, widths: ['*', 110], body: costsBody}, layout: 'lightHorizontalLines'}
        ];
        const special = detail.especial && typeof detail.especial === 'object' ? detail.especial : {};
        const specialLabels = {ejercicio: 'Ejercicio fiscal', monto_recuperar: 'Monto a recuperar', documentos: 'Cantidad de comprobantes', productividad: 'Documentos por día', dias_adicionales: 'Días adicionales', dias_junior: 'Días Junior'};
        if (Object.keys(special).length) {
            content.push({text: 'Datos especiales del servicio', style: 'sectionTitle', margin: [0, 16, 0, 6]});
            content.push({table: {widths: ['*', 110], body: Object.keys(special).map(function (key) {
                return [specialLabels[key] || key, {text: key === 'monto_recuperar' ? gs(special[key]) : String(special[key]), alignment: 'right'}];
            })}, layout: 'lightHorizontalLines'});
        }
        window.pdfMake.createPdf({
            pageSize: 'A4',
            pageMargins: [34, 30, 34, 35],
            content: content,
            footer: function (currentPage, pageCount) { return {text: 'Cotización ' + (row.numero || '') + ' · Página ' + currentPage + ' de ' + pageCount, alignment: 'center', color: '#8490a6', fontSize: 8}; },
            defaultStyle: {fontSize: 9, color: '#5c667a'},
            styles: {
                label: {fontSize: 8, color: '#8490a6'},
                value: {bold: true, color: '#4a5568', margin: [0, 2, 0, 0]},
                metricLabel: {fontSize: 7, color: '#8490a6'},
                sectionTitle: {fontSize: 11, bold: true, color: '#003a8c', margin: [0, 0, 0, 6]},
                tableHeader: {bold: true, color: '#4a5568', fillColor: '#e9edf5', margin: [3, 3]}
            }
        }).download((row.numero || 'cotizacion').replace(/[^A-Za-z0-9_-]+/g, '-') + '.pdf');
    }

    function setSectionEnabled(section, enabled) {
        section.querySelectorAll('input, select, textarea').forEach(function (control) {
            control.disabled = !enabled;
        });
    }

    function fillAreas() {
        area.innerHTML = '';
        Object.keys(catalogo.areas).forEach(function (nombre) {
            area.add(new Option(nombre, nombre));
        });
        fillServices();
    }

    function fillServices() {
        servicio.innerHTML = '';
        Object.keys(catalogo.areas[area.value].servicios).forEach(function (nombre) {
            servicio.add(new Option(nombre, nombre));
        });
        loadService();
    }

    function current() {
        return catalogo.areas[area.value].servicios[servicio.value];
    }

    function loadService() {
        const selected = current();
        const isRecovery = selected.modo === 'recupero';
        document.getElementById('opcionesCotizacionEstandar').classList.toggle('d-none', isRecovery);
        document.getElementById('gastosInterior').classList.toggle('d-none', isRecovery || !document.getElementById('lugarInterior').checked);
        document.getElementById('datosComision').classList.toggle('d-none', isRecovery || !document.getElementById('comisionSi').checked);
        estandar.classList.toggle('d-none', isRecovery);
        recupero.classList.toggle('d-none', !isRecovery);
        setSectionEnabled(estandar, !isRecovery);
        setSectionEnabled(recupero, isRecovery);
        updateParticipationInputs();
        document.getElementById('modoServicio').textContent = isRecovery
            ? 'RECUPERO DE CRÉDITO FISCAL'
            : (selected.modo === 'mensual' ? 'MENSUAL RECURRENTE' : 'TOTAL POR PROYECTO');
        document.getElementById('tituloModo').textContent = selected.modo === 'mensual'
            ? 'MENSUAL RECURRENTE (horas y precio son por mes)'
            : 'TOTAL POR PROYECTO';

        const inputs = isRecovery
            ? document.querySelectorAll('.horas-recupero')
            : document.querySelectorAll('.horas-estandar');
        inputs.forEach(function (input, index) { input.value = selected.horas[index] || 0; });
        precioFinal.dataset.auto = '1';
        rfPrecioFinal.dataset.auto = '1';
        calculate();
    }

    function salaryBreakdown(hours, costs) {
        let salary = 0;
        let other = 0;
        let total = 0;
        catalogo.cargos.forEach(function (cargo) {
            const cost = n(hours[cargo]) * n(costs[cargo]);
            total += cost;
            if (cargo === 'Socio Director') {
                salary += cost;
            } else {
                const base = cost / (1 + p.recargo_dependencia);
                salary += base;
                other += cost - base;
            }
        });
        return {salary: salary, other: other, total: total};
    }

    function commonExpenses() {
        if (!document.getElementById('lugarInterior').checked) return 0;
        return n(field('viatico').value) + n(field('hospedaje').value) + n(field('combustible').value);
    }

    function commission(base) {
        if (!document.getElementById('comisionSi').checked) return 0;
        return field('comision_modo').value === 'monto'
            ? n(field('comision_monto').value)
            : base * n(field('comision_porcentaje').value) / 100;
    }

    function participation(mode, value, base) {
        if (mode === 'pct') return base * n(value) / 100;
        if (mode === 'monto') return n(value);
        return 0;
    }

    function updateParticipationInputs() {
        field('asociados_valor').disabled = field('asociados_modo').value === 'no';
        field('equipo_valor').disabled = field('equipo_modo').value === 'no';
    }

    function calculateStandard() {
        const costs = catalogo.areas[area.value].costos_hora;
        const hours = {};
        let totalHours = 0;
        let totalPrice = 0;
        let costRows = '';
        document.querySelectorAll('#tablaHoras tbody tr').forEach(function (row) {
            const cargo = row.dataset.cargo;
            const h = n(row.querySelector('.horas-estandar').value);
            const cost = costs[cargo];
            const sale = cost / (1 - p.gasto_administrativo - p.margen_minimo);
            const subtotal = h * sale;
            hours[cargo] = h;
            totalHours += h;
            totalPrice += subtotal;
            row.querySelector('.dias').textContent = decimal.format(h / p.horas_dia);
            row.querySelector('.precio-hora').textContent = gs(sale);
            row.querySelector('.precio-cargo').textContent = gs(subtotal);
            costRows += '<tr><td>' + cargo + '</td><td class="text-right">' + gs(cost) + '</td><td class="text-right">' + gs(h * cost) + '</td></tr>';
        });
        document.getElementById('totalHoras').textContent = decimal.format(totalHours);
        document.getElementById('totalDias').textContent = decimal.format(totalHours / p.horas_dia);
        document.getElementById('totalPrecio').textContent = gs(totalPrice);
        document.getElementById('tablaCostosBody').innerHTML = costRows;

        const expenses = commonExpenses();
        const suggestedNet = totalPrice + expenses;
        const suggestedGross = suggestedNet * (1 + p.iva);
        if (precioFinal.dataset.auto !== '0' || !precioFinal.value) precioFinal.value = Math.round(suggestedGross);
        const finalGross = n(precioFinal.value);
        const finalNet = finalGross / (1 + p.iva);
        const iva = finalGross - finalNet;
        const labor = salaryBreakdown(hours, costs);
        const ga = finalNet * p.gasto_administrativo;
        const margin = finalNet - labor.salary - labor.other - ga - expenses;
        const marginPct = finalNet > 0 ? margin / finalNet * 100 : 0;
        const comm = commission(finalGross);

        document.getElementById('precioHoras').textContent = gs(totalPrice);
        document.getElementById('precioSugeridoIva').textContent = gs(suggestedGross);
        document.getElementById('precioSinIva').textContent = gs(finalNet);
        document.getElementById('montoIva').textContent = gs(iva);
        document.getElementById('montoComision').textContent = gs(comm);
        document.getElementById('totalConComision').textContent = gs(finalGross + comm);
        document.getElementById('desgloseTotal').textContent = gs(finalNet);

        const items = [
            ['Salario', labor.salary],
            ['Otros Costos Laborales (Recargo Dependencia 30% s/Salario)', labor.other],
            ['Gasto Administrativo (G.A.)', ga],
            ['Gastos de interior', expenses],
            ['Margen Neto (resultante — absorbe el ajuste comercial)', margin],
        ];
        document.getElementById('desgloseEstandar').innerHTML = items
            .filter(function (item) { return item[1] !== 0 || item[0].indexOf('Margen') >= 0; })
            .map(function (item) { return '<tr><td>' + item[0] + '</td><td>' + percent(item[1], finalNet) + '</td><td class="text-right ' + (item[1] < 0 ? 'text-danger' : '') + '">' + gs(item[1]) + '</td></tr>'; }).join('');

        const status = document.getElementById('estadoRentabilidad');
        const ok = marginPct >= p.margen_minimo * 100;
        status.className = 'alert mt-3 mb-0 ' + (ok ? 'alert-success' : 'alert-danger');
        status.innerHTML = '<strong>Estado de rentabilidad:</strong> ' + (ok ? 'OK' : 'REVISAR') + ' — margen neto ' + decimal.format(marginPct) + '% (mínimo del área ' + decimal.format(p.margen_minimo * 100) + '%).';
    }

    function calculateRecovery() {
        const costs = catalogo.areas[area.value].costos_hora;
        const documents = n(field('documentos').value);
        const productivity = Math.max(1, n(field('productividad').value));
        const extraDays = n(field('dias_adicionales').value);
        const juniorDays = documents > 0
            ? Math.ceil(documents / productivity) + extraDays
            : 0;
        const hours = {};
        let totalHours = 0;
        let totalCost = 0;
        document.getElementById('rfDiasJunior').value = juniorDays;
        document.querySelectorAll('#tablaRecupero tbody tr').forEach(function (row) {
            const cargo = row.dataset.cargo;
            const input = row.querySelector('.horas-recupero');
            if (cargo === 'Junior') input.value = juniorDays * p.horas_dia;
            const h = n(input.value);
            const cost = costs[cargo];
            hours[cargo] = h;
            totalHours += h;
            totalCost += h * cost;
            row.querySelector('.rf-costo-hora').textContent = gs(cost);
            row.querySelector('.rf-costo-total').textContent = gs(h * cost);
        });
        document.getElementById('rfTotalHoras').textContent = decimal.format(totalHours);
        document.getElementById('rfCostoTotal').textContent = gs(totalCost);

        const fixed = n(field('entrega_inicial').value) + n(field('entrega_final').value);
        const variable = n(field('monto_recuperar').value) * n(field('porcentaje_exito').value) / 100;
        const calculated = fixed + variable;
        if (rfPrecioFinal.dataset.auto !== '0') rfPrecioFinal.value = calculated > 0 ? Math.round(calculated) : '';
        const finalNet = n(rfPrecioFinal.value);
        const assoc = participation(field('asociados_modo').value, field('asociados_valor').value, finalNet);
        const team = participation(field('equipo_modo').value, field('equipo_valor').value, Math.max(0, finalNet - assoc));
        const ga = finalNet * p.gasto_administrativo;
        const labor = salaryBreakdown(hours, costs);
        const margin = finalNet - labor.salary - labor.other - assoc - team - ga;
        const marginPct = finalNet > 0 ? margin / finalNet * 100 : 0;
        const assocPct = field('asociados_modo').value === 'pct' ? n(field('asociados_valor').value) / 100 : 0;
        const teamPct = field('equipo_modo').value === 'pct' ? n(field('equipo_valor').value) / 100 : 0;
        const fixedParts = (field('asociados_modo').value === 'monto' ? n(field('asociados_valor').value) : 0) + (field('equipo_modo').value === 'monto' ? n(field('equipo_valor').value) : 0);
        const denom = 1 - p.gasto_administrativo - p.margen_minimo - assocPct - teamPct * (1 - assocPct);
        const minimum = denom > 0 ? (labor.total + fixedParts) / denom : 0;
        const iva = finalNet * p.iva;

        document.getElementById('rfHonorarioFijo').textContent = gs(fixed);
        document.getElementById('rfHonorarioVariable').textContent = gs(variable);
        document.getElementById('rfHonorarioCalculado').textContent = gs(calculated);
        document.getElementById('rfMinimo').textContent = gs(minimum);
        document.getElementById('rfIva').textContent = gs(iva);
        document.getElementById('rfConIva').textContent = gs(finalNet + iva);
        document.getElementById('rfMargen').textContent = gs(margin);
        const rows = [['Salario', labor.salary], ['Otros Costos Laborales (Recargo Dependencia)', labor.other], ['Participación asociados', assoc], ['Participación del equipo', team], ['Gasto Administrativo (G.A.)', ga], ['Margen Neto (resultante)', margin]];
        document.getElementById('desgloseRecupero').innerHTML = rows.map(function (item) { return '<tr><td>' + item[0] + '</td><td>' + percent(item[1], finalNet) + '</td><td class="text-right ' + (item[1] < 0 ? 'text-danger' : '') + '">' + gs(item[1]) + '</td></tr>'; }).join('');
        const status = document.getElementById('estadoRecupero');
        const ok = finalNet > 0 && marginPct >= p.margen_minimo * 100;
        status.className = 'alert mt-3 mb-0 ' + (finalNet <= 0 ? 'alert-info' : (ok ? 'alert-success' : 'alert-danger'));
        status.innerHTML = '<strong>Estado de rentabilidad:</strong> ' + (finalNet <= 0 ? 'Completá los honorarios' : (ok ? 'OK' : 'REVISAR')) + (finalNet > 0 ? ' — margen neto ' + decimal.format(marginPct) + '%.' : '');
    }

    function calculate() {
        if (current().modo === 'recupero') calculateRecovery(); else calculateStandard();
    }

    area.addEventListener('change', fillServices);
    servicio.addEventListener('change', loadService);
    document.querySelectorAll('input[name="lugar"]').forEach(function (input) { input.addEventListener('change', function () { document.getElementById('gastosInterior').classList.toggle('d-none', !document.getElementById('lugarInterior').checked); calculate(); }); });
    document.querySelectorAll('input[name="tiene_comision"]').forEach(function (input) { input.addEventListener('change', function () { document.getElementById('datosComision').classList.toggle('d-none', !document.getElementById('comisionSi').checked); calculate(); }); });
    document.addEventListener('input', function (event) {
        if (event.target === precioFinal) precioFinal.dataset.auto = '0';
        if (event.target === rfPrecioFinal) rfPrecioFinal.dataset.auto = '0';
        if (event.target.matches('.horas-estandar,.horas-recupero,.recalcular,.rf-input')) calculate();
    });
    document.addEventListener('change', function (event) {
        if (event.target.matches('[name="asociados_modo"],[name="equipo_modo"]')) updateParticipationInputs();
        if (event.target.matches('.recalcular,.rf-input')) calculate();
    });
    document.querySelectorAll('.btn-ver-cotizacion').forEach(function (button) {
        button.addEventListener('click', function () {
            const row = historyById.get(String(button.dataset.id));
            if (row) showQuoteDetail(row);
        });
    });
    document.querySelectorAll('.btn-exportar-cotizacion-pdf').forEach(function (button) {
        button.addEventListener('click', function () {
            const row = historyById.get(String(button.dataset.id));
            if (row) exportQuotePdf(row);
        });
    });
    updateParticipationInputs();
    fillAreas();
})();
