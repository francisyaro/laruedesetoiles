(function () {
  'use strict';

  function showCopyToast(message) {
    const toastEl = document.getElementById('copyToast');
    if (!toastEl || typeof bootstrap === 'undefined') return;
    const body = toastEl.querySelector('.toast-body');
    if (body && message) body.textContent = message;
    const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 1800 });
    toast.show();
  }

  async function copyText(text) {
    if (!text) return false;
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch (_) {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      let ok = false;
      try {
        ok = document.execCommand('copy');
      } catch (__) {
        ok = false;
      }
      ta.remove();
      return ok;
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    // 1) Boutons de copie QR / lien
    document.addEventListener('click', async function (e) {
      const btn = e.target.closest('.js-copy, #copyLinkBtn');
      if (!btn) return;
      const text = btn.getAttribute('data-copy') || '';
      const ok = await copyText(text);
      showCopyToast(ok ? 'Lien copié dans le presse-papiers' : 'Impossible de copier le lien');
    });

    // 2) Modales d'agrandissement d'images (Comité, Règlement, Médiathèque)
    document.querySelectorAll('.js-image-modal').forEach(function (modal) {
      modal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;
        const img = btn.getAttribute('data-img') || '';
        const title = btn.getAttribute('data-title') || 'Aperçu';
        const titleEl = modal.querySelector('.js-modal-title');
        const imgEl = modal.querySelector('.js-modal-img');
        if (titleEl) titleEl.textContent = title;
        if (imgEl) {
          imgEl.src = img;
          imgEl.alt = title;
        }
      });
    });
  });
})();
