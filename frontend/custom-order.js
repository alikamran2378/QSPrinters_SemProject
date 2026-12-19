// QS Printers - Custom Order page (sends the order to Laravel: POST /api/custom-orders)
const API_BASE = window.QS_API_BASE || '';

document.addEventListener('DOMContentLoaded', () => {
  const $ = (id) => document.getElementById(id);
  const form = $('customOrderForm');
  const requiredIds = ['fullName', 'email', 'phone', 'category', 'productName', 'quantity', 'reqDate'];
  const deliveryIds = ['city', 'address', 'delPhone'];
  const activeRequiredIds = () => form.delivery_method.value === 'Delivery'
    ? [...requiredIds, ...deliveryIds]
    : requiredIds;

  // Required date cannot be in the past
  const today = new Date();
  const localToday = [today.getFullYear(), String(today.getMonth() + 1).padStart(2, '0'), String(today.getDate()).padStart(2, '0')].join('-');
  const minDate = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 4);
  const minDateValue = [minDate.getFullYear(), String(minDate.getMonth() + 1).padStart(2, '0'), String(minDate.getDate()).padStart(2, '0')].join('-');
  $('reqDate').min = minDateValue;

  // ---------- Validation ----------
  function checkField(el) {
    let ok = el.value.trim() !== '';
    if (ok && el.id === 'email') ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(el.value.trim());
    if (ok && ['phone', 'delPhone'].includes(el.id)) ok = /^[0-9+\-\s()]{7,15}$/.test(el.value.trim());
    if (ok && el.id === 'quantity') ok = Number.isInteger(+el.value) && +el.value >= 1;
    if (ok && el.id === 'reqDate') ok = el.value >= minDateValue;
    if (ok && ['city', 'address'].includes(el.id) && form.delivery_method.value === 'Delivery') ok = el.value.trim().length >= 2;
    el.classList.toggle('is-invalid', !ok);
    el.classList.toggle('is-valid', ok);
    return ok;
  }
  [...new Set([...requiredIds, ...deliveryIds])].forEach((id) => {
    const el = $(id);
    el.addEventListener('blur', () => checkField(el));
    el.addEventListener('input', () => el.classList.contains('is-invalid') && checkField(el));
  });

  // ---------- Selectable option cards ----------
  function syncOptions() {
    form.querySelectorAll('.opt').forEach((label) => {
      label.classList.toggle('active', label.querySelector('input').checked);
    });
  }

  // ---------- Character counter ----------
  const notes = $('notes');
  notes.addEventListener('input', () => { $('charCount').textContent = `${notes.value.length} / 500 characters`; });

  // ---------- Design choice + file upload ----------
  const dropZone = $('dropZone'), fileInput = $('designFile');
  const allowed = ['pdf', 'jpg', 'jpeg', 'png', 'ai', 'psd'];

  let previewUrl = null;
  function showFile(file) {
    const ext = file.name.split('.').pop().toLowerCase();
    if (!allowed.includes(ext) || file.size > 20 * 1024 * 1024) {
      clearFile();
      $('fileError').textContent = file.size > 20 * 1024 * 1024 ? 'File size must be 20 MB or less.' : 'Please choose a PDF, JPG, PNG, AI or PSD file.';
      $('fileError').classList.remove('d-none');
      return;
    }
    $('fileError').classList.add('d-none');
    $('fileName').textContent = file.name;
    $('fileSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
    const img = $('filePreview'), isImg = ['jpg', 'jpeg', 'png'].includes(ext);
    img.classList.toggle('d-none', !isImg);
    $('fileIcon').classList.toggle('d-none', isImg);
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = isImg ? URL.createObjectURL(file) : null;
    if (previewUrl) img.src = previewUrl;
    $('fileInfo').classList.remove('d-none');
  }
  function clearFile() {
    fileInput.value = '';
    $('fileInfo').classList.add('d-none');
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = null;
    $('filePreview').removeAttribute('src');
  }

  dropZone.addEventListener('click', () => fileInput.click());
  dropZone.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileInput.click(); } });
  fileInput.addEventListener('change', () => fileInput.files[0] && showFile(fileInput.files[0]));
  $('removeFile').addEventListener('click', clearFile);
  ['dragenter', 'dragover'].forEach((ev) => dropZone.addEventListener(ev, (e) => { e.preventDefault(); dropZone.classList.add('dragover'); }));
  ['dragleave', 'drop'].forEach((ev) => dropZone.addEventListener(ev, (e) => { e.preventDefault(); dropZone.classList.remove('dragover'); }));
  dropZone.addEventListener('drop', (e) => {
    if (e.dataTransfer.files[0]) { fileInput.files = e.dataTransfer.files; showFile(e.dataTransfer.files[0]); }
  });
  form.querySelectorAll('input[name="has_design"]').forEach((r) => r.addEventListener('change', () => {
    $('uploadWrap').classList.toggle('d-none', r.value === 'no' && r.checked);
  }));

  // ---------- Delivery method ----------
  function syncDelivery() {
    const delivery = form.delivery_method.value === 'Delivery';
    $('deliveryBox').classList.toggle('d-none', !delivery);
    $('city').required = delivery;
    $('address').required = delivery;
    $('delPhone').required = delivery;
  }

  // ---------- Order summary ----------
  function checked(name) { return [...form.querySelectorAll(`input[name="${name}"]:checked`)].map((i) => i.value); }
  function updateSummary() {
    const v = (id) => $(id).value.trim();
    const dims = [v('length'), v('width'), v('height')];
    const size = dims.some(Boolean) ? dims.map((d) => d || '?').join(' x ') + ' ' + v('unit') : '';
    const material = [v('material'), v('thickness') !== 'Standard' ? v('thickness') : ''].filter(Boolean).join(', ');
    const printing = [form.printing.value, form.printing.value !== 'No Printing' ? form.sides.value : ''].filter(Boolean).join(' - ');
    const set = (id, text) => { $(id).textContent = text || '-'; };
    set('sCategory', v('category')); set('sName', v('productName')); set('sQty', v('quantity'));
    set('sSize', size); set('sMaterial', material); set('sPrinting', printing);
    set('sFinishing', checked('finishing[]').join(', ')); set('sDelivery', form.delivery_method.value);
    const touched = [v('category'), v('productName'), v('quantity'), size, v('material'), checked('finishing[]').length ? 'x' : '', form.printing.value !== 'No Printing' ? 'x' : ''].some(Boolean);
    $('summaryEmpty').classList.toggle('d-none', touched);
    $('summaryList').classList.toggle('d-none', !touched);
  }

  form.querySelectorAll('input[name="finishing[]"]').forEach((choice) => choice.addEventListener('change', () => {
    if (choice.checked) form.querySelectorAll('input[name="finishing[]"]').forEach((other) => { if (other !== choice) other.checked = false; });
    syncOptions(); updateSummary();
  }));

  form.addEventListener('input', updateSummary);
  form.addEventListener('change', () => { syncOptions(); syncDelivery(); updateSummary(); });
  // Pre-fill from products page link: custom-order.html?product=...&category=...
  const params = new URLSearchParams(window.location.search);
  if (params.get('product')) $('productName').value = params.get('product');
  const wantedCategory = params.get('category');
  if (wantedCategory && [...$('category').options].some((o) => o.value === wantedCategory || o.text === wantedCategory)) {
    $('category').value = wantedCategory;
  }

  syncOptions(); syncDelivery(); updateSummary();

  // ---------- Submit to Laravel ----------
  // Laravel field name -> id of the input on this page
  const fieldIds = {
    full_name: 'fullName', email: 'email', phone: 'phone', category: 'category',
    product_name: 'productName', quantity: 'quantity', required_date: 'reqDate',
    city: 'city', address: 'address', delivery_phone: 'delPhone'
  };

  function showFormError(messages) {
    const box = $('formError');
    box.replaceChildren(...messages.map((message) => {
      const line = document.createElement('div');
      line.textContent = message;
      return line;
    }));
    box.classList.remove('d-none');
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    $('formError').classList.add('d-none');

    // 1) quick check in the browser
    const fieldsToCheck = activeRequiredIds();
    const results = fieldsToCheck.map((id) => checkField($(id)));
    if (results.includes(false)) {
      const firstBad = fieldsToCheck.map($).find((el) => el.classList.contains('is-invalid'));
      firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
      firstBad.focus({ preventScroll: true });
      return;
    }

    // 2) send everything (including the design file) to Laravel
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

    try {
      const res = await fetch(API_BASE + '/api/custom-orders', {
        method: 'POST',
        headers: { Accept: 'application/json' },   // do NOT set Content-Type: the browser adds it for FormData
        body: new FormData(form)
      });
      const data = await res.json().catch(() => ({}));

      if (res.status === 422) {                      // Laravel validation errors
        const other = [];
        Object.entries(data.errors || {}).forEach(([field, msgs]) => {
          const el = fieldIds[field] && $(fieldIds[field]);
          if (el) {
            el.classList.add('is-invalid');
            el.classList.remove('is-valid');
            const fb = el.parentElement.querySelector('.invalid-feedback');
            if (fb) fb.textContent = msgs[0];
          } else {
            other.push(msgs[0]);
          }
        });
        if (other.length) showFormError(other);
        const firstBad = activeRequiredIds().map($).find((el) => el.classList.contains('is-invalid'));
        if (firstBad) firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
      }
      if (!res.ok) throw new Error(data.message || 'Server error (' + res.status + ')');

      $('orderRef').textContent = data.reference || '-';
      bootstrap.Modal.getOrCreateInstance($('successModal')).show();   // form is reset when this modal closes
    } catch (err) {
      console.error(err);
      showFormError(['Sorry, we could not send your order. Please check your connection and try again.']);
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalHtml;
    }
  });

  // ---------- Reset ----------
  function resetAll() {
    form.reset(); clearFile();
    form.querySelectorAll('.is-valid, .is-invalid').forEach((el) => el.classList.remove('is-valid', 'is-invalid'));
    $('uploadWrap').classList.remove('d-none'); $('fileError').classList.add('d-none');
    $('charCount').textContent = '0 / 500 characters';
    $('formError').classList.add('d-none');
    syncOptions(); syncDelivery(); updateSummary();
  }
  $('resetBtn').addEventListener('click', resetAll);
  $('successModal').addEventListener('hidden.bs.modal', resetAll);

});
