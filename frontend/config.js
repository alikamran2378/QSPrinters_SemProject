// QS Printers settings. Empty API base uses the current Laravel origin (same-origin requests).
window.QS_API_BASE = '';
// Replace with the business WhatsApp number in international digits-only format (no + or spaces).
// Example format for Pakistan: 923001234567. Keep the placeholder until the real number is supplied.
window.QS_WHATSAPP_NUMBER = '923XXXXXXXXX';
window.QS_WHATSAPP_MESSAGE = 'Hello QS Printers, I would like to know more about your printing and packaging services.';

document.addEventListener('DOMContentLoaded', function () {
  const rawNumber = String(window.QS_WHATSAPP_NUMBER || '').trim();
  const number = rawNumber.replace(/\D/g, '');
  const validNumber = /^\d{10,15}$/.test(rawNumber) && number.length >= 10;
  const message = encodeURIComponent(window.QS_WHATSAPP_MESSAGE || 'Hello QS Printers.');

  document.querySelectorAll('[data-whatsapp-link]').forEach(function (link) {
    if (validNumber) {
      link.href = 'https://wa.me/' + number + '?text=' + message;
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
    } else {
      link.href = '#';
      link.addEventListener('click', function (event) {
        event.preventDefault();
        alert('Please set a valid business WhatsApp number in frontend/config.js first.');
      });
    }
  });
});
