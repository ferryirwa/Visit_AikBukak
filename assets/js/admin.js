(() => {
  const toggle = document.getElementById('adminMenuToggle');
  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.createElement('button');
  backdrop.type = 'button';
  backdrop.className = 'admin-backdrop';
  backdrop.setAttribute('aria-label', 'Tutup menu');
  document.body.append(backdrop);
  function setMenu(open) {
    document.body.classList.toggle('admin-menu-open', open);
    toggle?.setAttribute('aria-expanded', String(open));
  }
  toggle?.addEventListener('click', () => setMenu(!document.body.classList.contains('admin-menu-open')));
  backdrop.addEventListener('click', () => setMenu(false));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') setMenu(false);
  });
  window.matchMedia('(min-width: 901px)').addEventListener('change', event => {
    if (event.matches) setMenu(false);
  });
  sidebar?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenu(false)));

  document.querySelectorAll('input[type="file"]').forEach(input => {
    if (!input.accept) input.accept = 'image/jpeg,image/png,image/gif,image/webp';
    if (!input.parentElement.querySelector('small')) {
      const hint = document.createElement('small');
      hint.textContent = 'JPEG, PNG, GIF, WebP · maksimal 5 MB';
      input.insertAdjacentElement('afterend', hint);
    }
    const preview = document.createElement('div');
    preview.className = 'upload-preview';
    preview.hidden = true;
    input.insertAdjacentElement('afterend', preview);
    let urls = [];
    function clear() {
      urls.forEach(url => URL.revokeObjectURL(url));
      urls = [];
      preview.replaceChildren();
      preview.hidden = true;
    }
    input.addEventListener('change', () => {
      clear();
      Array.from(input.files || []).filter(file => file.type.startsWith('image/')).forEach(file => {
        const url = URL.createObjectURL(file);
        urls.push(url);
        const image = document.createElement('img');
        image.src = url;
        image.alt = 'Pratinjau ' + file.name;
        preview.append(image);
      });
      preview.hidden = urls.length === 0;
    });
    window.addEventListener('pagehide', clear, { once: true });
  });
  document.querySelectorAll('table.table-aik').forEach(table => {
    const labels = Array.from(table.querySelectorAll('thead th'), cell => cell.textContent.trim());
    table.querySelectorAll('tbody tr').forEach(row => {
      Array.from(row.cells).forEach((cell, index) => { cell.dataset.label = labels[index] || ''; });
    });
  });

  const badges = Array.from(document.querySelectorAll('[data-alert-count]'));
  const previous = Object.fromEntries(badges.map(b => [b.dataset.alertCount, Number(b.dataset.alertLast) || 0]));
  let toastTimer;
  function notify(message) {
    let toast = document.getElementById('adminToast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'adminToast';
      toast.className = 'admin-toast';
      toast.setAttribute('role', 'status');
      document.body.append(toast);
    }
    toast.textContent = message;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.remove(), 6000);
  }
  async function refreshAlerts() {
    if (document.hidden) return;
    try {
      const response = await fetch('notifications.php', { cache: 'no-store', credentials: 'same-origin' });
      if (!response.ok || !response.headers.get('content-type')?.includes('application/json')) return;
      const counts = await response.json();
      const names = { bookings: 'pemesanan baru', chats: 'chat belum dibaca', contacts: 'pesan baru' };
      const increases = [];
      badges.forEach(badge => {
        const key = badge.dataset.alertCount;
        const activity = counts[key];
        if (!activity || !Number.isFinite(activity.last) || !Number.isFinite(activity.count)) return;
        if (activity.last > previous[key]) increases.push(names[key]);
        previous[key] = activity.last;
        badge.textContent = String(activity.count);
        badge.hidden = activity.count === 0;
      });
      if (increases.length) notify('Ada ' + increases.join(', ') + '.');
    } catch (_) {
      // A later poll can recover from a temporary connection failure.
    }
  }
  if (badges.length) {
    setInterval(refreshAlerts, 30000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshAlerts(); });
  }
  async function refreshDashboard() {
    if (document.hidden || !document.querySelector('[data-live-dashboard]')) return;
    try {
      const response = await fetch(location.href, { cache: 'no-store', credentials: 'same-origin' });
      if (!response.ok) return;
      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      ['.dashboard-stats', '[data-dashboard-chart]', '[data-dashboard-recent]'].forEach(selector => {
        const current = document.querySelector(selector);
        const next = page.querySelector(selector);
        if (current && next) current.innerHTML = next.innerHTML;
      });
    } catch (_) {}
  }
  if (document.querySelector('[data-live-dashboard]')) setInterval(refreshDashboard, 30000);
})();
