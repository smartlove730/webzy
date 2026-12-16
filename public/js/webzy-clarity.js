(() => {
  const panel = document.querySelector('[data-webzy-clarity]');
  if (!panel || location.hostname !== 'webzy.co.in' || location.protocol !== 'https:' || location.search) return;

  const key = 'webzy-analytics-v1';
  const choices = panel.querySelector('[data-analytics-choices]');
  const settings = panel.querySelector('[data-analytics-settings]');
  let loaded = false;
  const read = () => { try { return localStorage.getItem(key); } catch { return null; } };
  function start() {
    if (loaded || typeof window.clarity === 'function') return;
    loaded = true;
    window.clarity = function () { (window.clarity.q ||= []).push(arguments); };
    window.clarity('consentv2', { ad_Storage: 'denied', analytics_Storage: 'granted' });
    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.clarity.ms/tag/zu2i7yiqzs';
    document.head.appendChild(script);
  }
  function select(choice) {
    try { localStorage.setItem(key, choice); } catch {
      if (loaded && choice === 'denied') location.reload();
      return;
    }
    choices.hidden = true;
    if (choice === 'granted') start();
    if (choice === 'denied' && loaded) {
      window.clarity('consentv2', { ad_Storage: 'denied', analytics_Storage: 'denied' });
      location.reload();
    }
  }
  panel.hidden = false;
  const stored = read();
  choices.hidden = stored === 'granted' || stored === 'denied';
  if (stored === 'granted') start();
  settings.addEventListener('click', () => { choices.hidden = !choices.hidden; });
  panel.querySelector('[data-analytics-allow]').addEventListener('click', () => select('granted'));
  panel.querySelector('[data-analytics-deny]').addEventListener('click', () => select('denied'));
  window.addEventListener('storage', (event) => {
    if (event.key === key && event.newValue !== 'granted' && loaded) {
      window.clarity('consentv2', { ad_Storage: 'denied', analytics_Storage: 'denied' });
      location.reload();
    }
  });
  window.addEventListener('pageshow', (event) => {
    if (event.persisted && loaded && read() !== 'granted') location.reload();
  });
})();
