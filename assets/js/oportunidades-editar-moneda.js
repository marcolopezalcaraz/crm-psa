        (function () {
            function parseMontoParaguay(valor) {
                var s = String(valor || '').trim();
                if (!s) return 0;
                var lastComma = s.lastIndexOf(',');
                var lastDot = s.lastIndexOf('.');
                if (lastComma !== -1 && (lastDot === -1 || lastComma > lastDot)) {
                    s = s.replace(/\./g, '').replace(',', '.');
                } else if ((s.match(/\./g) || []).length > 1 || /\.\d{3}$/.test(s)) {
                    s = s.replace(/\./g, '');
                }
                s = s.replace(/[^\d.]/g, '');
                var n = parseFloat(s);
                return isNaN(n) ? 0 : n;
            }

            function formatearGuaranies(valor) {
                var numero = String(valor || '').replace(/[^\d]/g, '');
                if (!numero) return '';
                var valorFormateado = '';
                for (var i = numero.length - 1, j = 0; i >= 0; i--, j++) {
                    if (j > 0 && j % 3 === 0) valorFormateado = '.' + valorFormateado;
                    valorFormateado = numero[i] + valorFormateado;
                }
                return valorFormateado;
            }

            function actualizarPreviewPyg() {
                var moneda = document.getElementById('moneda').value;
                var origen = parseMontoParaguay(document.getElementById('valor_moneda_origen').value);
                var tc = parseMontoParaguay(document.getElementById('tipo_cambio_usd_pyg').value) || 6350;
                var pyg = moneda === 'USD' ? Math.round(origen * tc) : origen;
                document.getElementById('valor_pyg_preview').textContent =
                    formatearGuaranies(String(pyg)) + ' ₲';
            }

            document.getElementById('moneda').addEventListener('change', function () {
                document.getElementById('wrap_tipo_cambio_edit').style.display =
                    this.value === 'USD' ? '' : 'none';
                actualizarPreviewPyg();
            });

            var importeEl = document.getElementById('valor_moneda_origen');
            importeEl.addEventListener('input', function () {
                var valor = this.value;
                var cursorPos = this.selectionStart;
                var valorFormateado = formatearGuaranies(valor);
                if (valorFormateado !== valor) {
                    this.value = valorFormateado;
                    var nuevaPos = cursorPos + (valorFormateado.length - valor.length);
                    this.setSelectionRange(nuevaPos, nuevaPos);
                }
                actualizarPreviewPyg();
            });
            importeEl.addEventListener('blur', function () {
                if (this.value) this.value = formatearGuaranies(this.value);
                actualizarPreviewPyg();
            });

            ['tipo_cambio_usd_pyg'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) el.addEventListener('input', actualizarPreviewPyg);
            });
        })();
