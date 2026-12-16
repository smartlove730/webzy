const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const program = fs.readFileSync('public/js/webzy-clarity.js', 'utf8');
function page(initial = null, overrides = {}) {
  const nodes = Object.fromEntries(['choices','settings','allow','deny'].map(key => [key, {
    addEventListener(type, action) { this[type] = action; }
  }]));
  const panel = { querySelector: s => nodes[s.match(/data-analytics-(\w+)/)[1]] };
  let stored = initial, reload = 0;
  const scripts = [];
  const location = { hostname: 'webzy.co.in', protocol: 'https:', search: '', reload: () => reload++, ...overrides };
  const window = { addEventListener(type, handler) { this[type] = handler; } };
  vm.runInNewContext(program, { window, location, localStorage: { getItem: () => stored, setItem: (_, value) => {stored = value;} },
    document: { querySelector: () => panel, createElement: () => ({}), head: { appendChild: script => scripts.push(script) } }
  });
  return { scripts, window, nodes, reloads: () => reload };
}
test('no vendor script before choice or on decline', () => {
  const p = page();
  assert.equal(p.scripts.length, 0);
  p.nodes.deny.click();
  assert.equal(p.scripts.length, 0);
  assert.equal(page('denied').scripts.length, 0);
});
test('opt-in loads Webzy only and advertising stays denied', () => {
  const p=page();
  p.nodes.allow.click(); p.nodes.allow.click();
  assert.equal(p.scripts.length, 1);
  assert.equal(p.scripts[0].src, 'https://www.clarity.ms/tag/zu2i7yiqzs');
  assert.equal(p.window.clarity.q[0][0], 'consentv2');
  assert.equal(p.window.clarity.q[0][1].ad_Storage, 'denied');
  assert.equal(p.window.clarity.q[0][1].analytics_Storage, 'granted');
});
test('withdrawing declines analytics and reloads without the tracker', () => {
  const p = page('granted');
  p.nodes.deny.click();
  assert.equal(p.window.clarity.q[1][1].analytics_Storage, 'denied');
  assert.equal(p.reloads(), 1);
});
test('an alternate host or query-string URL never loads Clarity', () => {
  assert.equal(page('granted', {hostname:'wapzy.webzy.co.in'}).scripts.length, 0);
  assert.equal(page('granted', {search:'?test=1'}).scripts.length, 0);
});
test('Blade allowlist excludes contact, admin and auth routes', () => {
  const template=fs.readFileSync('resources/views/front/partials/clarity-consent.blade.php','utf8');
  const allowlist=template.split('\n')[0];
  assert.match(allowlist, /'home'/);
  assert.doesNotMatch(allowlist,/contact|admin|auth|\*/);
});
