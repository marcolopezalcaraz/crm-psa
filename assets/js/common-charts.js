Chart.defaults.font.family = 'Nunito, -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
Chart.defaults.color = '#667085';
Chart.defaults.borderColor = 'rgba(37, 41, 81, 0.1)';

// Colores Russell Bedford para gráficos
const russellColors = {
    blue: '#002884',
    darkBlue: '#252951',
    purple: '#9a3597',
    cyan: '#00afd3',
    green: '#00aeab',
    orange: '#eb9326'
};

// Función para crear gráfico con colores Russell Bedford
function createRussellChart(ctx, type, data, options = {}) {
    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#667085',
                    font: {
                        family: 'Nunito, sans-serif'
                    },
                    usePointStyle: true,
                    boxWidth: 8
                }
            },
            tooltip: {
                backgroundColor: '#252951',
                titleColor: '#fff',
                bodyColor: '#fff',
                padding: 10,
                cornerRadius: 6
            }
        }
    };
    
    const finalOptions = $.extend(true, {}, defaultOptions, options);
    
    return new Chart(ctx, {
        type: type,
        data: data,
        options: finalOptions
    });
}

// Función para formatear tooltips de moneda
function currencyTooltip(context) {
    const value = context.parsed && typeof context.parsed.y !== 'undefined'
        ? context.parsed.y
        : context.parsed;
    return formatCurrency(value);
}
