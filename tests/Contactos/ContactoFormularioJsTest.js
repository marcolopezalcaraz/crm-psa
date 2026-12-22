const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const source = fs.readFileSync(path.join(__dirname, '../../assets/js/contactos-formulario.js'), 'utf8');

function formulario(tipoInicial, seleccionado) {
    const tipo = {value: tipoInicial, addEventListener(event, callback) { this[event] = callback; }};
    const cliente = {
        options: [], selectedIndex: 0,
        replaceChildren(option) { this.options = [option]; this.selectedIndex = 0; },
        add(option) { this.options.push(option); },
        set value(value) { this.selectedIndex = this.options.findIndex(option => option.value === value); },
        get value() { return this.options[this.selectedIndex]?.value || ''; }
    };
    const nodes = {
        'contactos-form-data': {textContent: JSON.stringify({
            clientes: [{id: 1, nombre: '<Cliente & compañía>'}],
            prospectos: [{id: 1, nombre: 'Prospecto'}], seleccionado
        })}
    };
    const form = {
        dataset: {contactosJson: 'contactos-form-data'},
        querySelector(selector) {
            if (selector === '[name="tipo_cliente"]') return tipo;
            if (selector === '[name="cliente_id"]') return cliente;
            return null;
        }
    };
    vm.runInNewContext(source, {
        document: {
            getElementById: id => nodes[id] || null,
            querySelectorAll: selector => selector === '[data-contacto-form]' ? [form] : []
        },
        $: () => ({ready: callback => callback()}),
        Option: function(text, value) { this.text = text; this.value = value; }
    });
    return {tipo, cliente};
}

const nuevo = formulario('', '');
assert.equal(nuevo.cliente.options.length, 1);
nuevo.tipo.value = 'cliente'; nuevo.tipo.change();
assert.equal(nuevo.cliente.options[1].text, '<Cliente & compañía>');
assert.equal(nuevo.cliente.value, '');
nuevo.cliente.value = '1';
nuevo.tipo.value = 'potencial'; nuevo.tipo.change();
assert.equal(nuevo.cliente.options[1].text, 'Prospecto');
assert.equal(nuevo.cliente.value, '', 'Cambiar de tipo debe borrar la selección, aunque los IDs coincidan');
nuevo.tipo.value = ''; nuevo.tipo.change();
assert.equal(nuevo.cliente.options.length, 1);
for (const tipo of ['cliente', 'potencial']) {
    assert.equal(formulario(tipo, '1').cliente.value, '1', 'Editar conserva la entidad seleccionada');
}
assert.equal(formulario('cliente', '999').cliente.selectedIndex, 0);
console.log('ContactoFormularioJs: OK');
