(() => {
  document.querySelectorAll('[data-chat-feed]').forEach(feed => {
    let last = Math.max(0, ...Array.from(feed.querySelectorAll('[data-message-id]'), el => Number(el.dataset.messageId) || 0));
    let busy = false;
    async function update() {
      if (busy || document.hidden) return;
      busy = true;
      try {
        const url = new URL(feed.dataset.chatFeed, location.href);
        url.searchParams.set('after', String(last));
        const response = await fetch(url, { cache: 'no-store', credentials: 'same-origin' });
        if (!response.ok || !response.headers.get('content-type')?.includes('application/json')) return;
        const messages = await response.json();
        const atBottom = feed.scrollHeight - feed.scrollTop - feed.clientHeight < 60;
        messages.forEach(message => {
          if (Number(message.id) <= last) return;
          feed.querySelector('[data-chat-empty]')?.remove();
          const row = document.createElement('div');
          row.className = 'live-message ' + (message.pengirim === 'admin' ? 'from-admin' : 'from-user');
          row.dataset.messageId = message.id;
          const bubble = document.createElement('div');
          const sender = document.createElement('strong');
          sender.textContent = message.pengirim === 'admin' ? 'CS Aikbukak' : (message.nama || feed.dataset.userLabel || 'Tamu');
          const text = document.createElement('div');
          text.textContent = message.pesan;
          bubble.append(sender, text);
          row.append(bubble);
          feed.append(row);
          last = Number(message.id);
        });
        if (messages.length && atBottom) feed.scrollTop = feed.scrollHeight;
      } catch (_) {} finally { busy = false; }
    }
    setInterval(update, 5000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) update(); });
    feed.scrollTop = feed.scrollHeight;
  });
})();
