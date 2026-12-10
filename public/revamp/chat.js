/* Chat assistant. Ready answers are local; typed questions go to our own server, never straight to the AI provider. */
(() => {
  const box = document.querySelector('[data-chat]');
  if (!box) return;
  const panel = box.querySelector('.hc-panel');
  const opener = box.querySelector('[data-chat-open]');
  const log = box.querySelector('[data-chat-log]');
  const form = box.querySelector('[data-chat-form]');
  const input = form.querySelector('input');
  const send = form.querySelector('button');
  const token = document.querySelector('meta[name="csrf-token"]').content;
  const history = [];

  const toggle = (open) => {
    panel.hidden = !open;
    opener.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) input.focus(); else opener.focus();
  };
  opener.addEventListener('click', () => toggle(panel.hidden));
  box.querySelector('[data-chat-close]').addEventListener('click', () => toggle(false));
  box.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.hidden) { e.stopPropagation(); toggle(false); } });

  // keep: true for text already in the visitor's language, so the page translator leaves it alone
  const say = (text, who, keep) => {
    const el = document.createElement('div');
    el.className = 'hc-msg ' + (who === 'me' ? 'is-me' : 'is-bot') + (keep ? ' notranslate' : '');
    if (keep) el.setAttribute('translate', 'no');
    el.textContent = text;
    log.appendChild(el);
    log.scrollTop = log.scrollHeight;
    return el;
  };
  const links = (list) => {
    if (!list || !list.length) return;
    const row = document.createElement('div');
    row.className = 'hc-links notranslate';
    list.forEach((l) => {
      const a = document.createElement('a');
      a.href = l.url;
      a.textContent = l.name;
      if (l.url.indexOf(location.origin) !== 0) { a.target = '_blank'; a.rel = 'noopener'; }
      row.appendChild(a);
    });
    log.appendChild(row);
    log.scrollTop = log.scrollHeight;
  };

  box.querySelectorAll('[data-answer]').forEach((b) => b.addEventListener('click', () => {
    const r = JSON.parse(b.dataset.answer);
    say(b.textContent, 'me');
    say(r.a, 'bot');
    links(r.links);
  }));

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const message = input.value.trim();
    if (!message || send.disabled) return;
    input.value = '';
    send.disabled = true;
    say(message, 'me', true);
    const wait = say('…', 'bot', true);
    wait.classList.add('is-wait');
    try {
      const res = await fetch(box.dataset.url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ message, history: history.slice(-4) }),
      });
      const data = await res.json();
      wait.remove();
      say(data.reply || box.dataset.error, 'bot', !!data.reply && res.ok);
      links(data.links);
      if (res.ok && data.reply) history.push({ role: 'user', content: message }, { role: 'assistant', content: data.reply.slice(0, 1200) });
    } catch (err) {
      wait.remove();
      say(box.dataset.error, 'bot');
    }
    send.disabled = false;
    input.focus();
  });
})();
