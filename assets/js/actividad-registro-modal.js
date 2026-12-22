(function () {
    'use strict';
    if (document.body.dataset.actividadRegistrada === '1' && window.parent !== window) {
        window.parent.postMessage({ tipo: 'actividad-registrada' }, window.location.origin);
    }
})();
