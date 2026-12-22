(function () {
  'use strict';

  function ready(callback) {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', callback);
    else callback();
  }

  ready(function () {
    var modal = document.getElementById('userProfileModal');
    if (!modal) return;
    var intro = document.querySelector('.js-user-profile-intro');
    var introStorageKey = 'crm.profile-tools-intro.v1';
    var feedback = modal.querySelector('.user-profile-modal__feedback');
    var profileForm = modal.querySelector('.js-user-profile-form');
    var passwordForm = modal.querySelector('.js-user-password-form');
    var photoInput = modal.querySelector('.js-user-profile-photo-input');
    var removePhoto = modal.querySelector('.js-user-profile-remove-photo');
    var basePhotoUrl = modal.querySelector('.js-user-profile-image').getAttribute('src').split('?')[0];

    function introWasSeen() {
      try { return window.localStorage.getItem(introStorageKey) === 'seen'; } catch (error) { return false; }
    }

    function markIntroSeen() {
      try { window.localStorage.setItem(introStorageKey, 'seen'); } catch (error) { /* El aviso funciona aunque el navegador bloquee storage. */ }
    }

    function hideIntro() {
      if (!intro) return;
      intro.classList.remove('is-visible');
      window.setTimeout(function () { intro.hidden = true; }, 200);
      markIntroSeen();
    }

    if (intro && !introWasSeen()) {
      window.setTimeout(function () {
        intro.hidden = false;
        window.requestAnimationFrame(function () { intro.classList.add('is-visible'); });
      }, 700);
      intro.querySelectorAll('.js-user-profile-intro-dismiss').forEach(function (button) { button.addEventListener('click', hideIntro); });
      intro.querySelector('.js-user-profile-intro-configure').addEventListener('click', function () {
        hideIntro();
        if (window.jQuery) window.jQuery(modal).modal('show');
      });
    }

    function message(text, success) {
      feedback.textContent = text;
      feedback.className = 'alert user-profile-modal__feedback ' + (success ? 'alert-success' : 'alert-danger');
    }

    function busy(form, active) {
      var button = form.querySelector('button[type="submit"]');
      button.disabled = active;
      button.classList.toggle('is-loading', active);
    }

    function refreshPhoto() {
      var url = basePhotoUrl + (basePhotoUrl.indexOf('?') === -1 ? '?' : '&') + 'v=' + Date.now();
      document.querySelectorAll('.js-user-profile-image').forEach(function (image) { image.src = url; });
    }

    async function submit(form) {
      busy(form, true);
      try {
        var response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        var payload;
        try { payload = await response.json(); } catch (error) { throw new Error('El servidor devolvió una respuesta no válida.'); }
        if (!response.ok || !payload.success) throw new Error(payload.message || 'No se pudo completar la operación.');
        message(payload.message, true);
        if (payload.photo_updated) refreshPhoto();
        if (form === passwordForm) form.reset();
      } catch (error) {
        message(error.message, false);
      } finally {
        busy(form, false);
      }
    }

    profileForm.addEventListener('submit', function (event) { event.preventDefault(); submit(profileForm); });
    passwordForm.addEventListener('submit', function (event) { event.preventDefault(); submit(passwordForm); });
    photoInput.addEventListener('change', function () {
      if (!photoInput.files || !photoInput.files[0]) return;
      var preview = URL.createObjectURL(photoInput.files[0]);
      modal.querySelector('.js-user-profile-image').src = preview;
    });
    removePhoto.addEventListener('click', function () {
      var data = new FormData();
      data.append('csrf_token', profileForm.querySelector('[name="csrf_token"]').value);
      data.append('accion', 'eliminar_foto');
      removePhoto.disabled = true;
      fetch(profileForm.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
        .then(function (response) { return response.json().then(function (payload) { return { ok: response.ok, payload: payload }; }); })
        .then(function (result) { if (!result.ok || !result.payload.success) throw new Error(result.payload.message || 'No se pudo quitar la foto.'); message(result.payload.message, true); refreshPhoto(); })
        .catch(function (error) { message(error.message, false); })
        .finally(function () { removePhoto.disabled = false; });
    });
  });
}());
