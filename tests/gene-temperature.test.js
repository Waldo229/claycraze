const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const gene = require('../public/js/gene-temperature');
const now = Date.parse('2026-09-16T14:00:00Z');
const evidence = (temp, overrides = {}) => ({ source_status: 'current', evidence_generated_at: new Date(now).toISOString(), summaries: [{latest_temp: temp}], ...overrides });

for (const [temperature, state] of [
  [-10, 'Normal'], [199, 'Normal'], [199.999, 'Normal'], [200, 'Chili'],
  [200.001, 'Chili'], [799, 'Chili'], [799.999, 'Chili'], [800, 'Safety GENE'],
  [800.001, 'Safety GENE'], [1000, 'Safety GENE'], [1000.999, 'Safety GENE'],
  [1001, 'atomic_gene1'], [1001.001, 'atomic_gene1'], [1800, 'atomic_gene1'],
  [1800.999, 'atomic_gene1'], [1801, 'atomic_Gene2'], [1801.001, 'atomic_Gene2'],
  [1999, 'atomic_Gene2'], [1999.999, 'atomic_Gene2'], [2000, 'ultimate_gene'], [2000.001, 'ultimate_gene'], [2400, 'ultimate_gene']
]) test(`boundary ${temperature} => ${state}`, () => assert.equal(gene.evaluate(evidence(temperature), now).state, state));

test('missing, invalid, stale and unavailable evidence never becomes Normal', () => {
  for (const value of [null, undefined, '', ' ', true, false, [], {}, NaN, Infinity, -Infinity, 'bad', -500]) {
    assert.equal(gene.evaluate(evidence(value), now).state, 'unavailable');
  }
  for (const data of [null, {}, evidence(2200, {source_status: 'unavailable'}), evidence(2200, {source_status: 'stale'}),
    evidence(2200, {gene_visual: {state: 'unavailable'}}), evidence(2200, {summaries: []}),
    evidence(2200, {summaries: [{latest_temp: 2200}, {latest_temp: null}]}),
    evidence(2200, {evidence_generated_at: null, generated_at: new Date(now).toISOString()}),
    evidence(2200, {summaries: [], last_known_summaries: [{latest_temp: 2200}]})]) {
    assert.equal(gene.evaluate(data, now).state, 'unavailable');
  }
  for (const timestamp of ['', 'bad', '2026-99-99 00:00:00', '2026-02-30 00:00:00']) {
    assert.equal(gene.evaluate(evidence(2200, {evidence_generated_at: timestamp}), now).state, 'unavailable');
  }
});
test('freshness boundaries and studio timezone', () => {
  assert.equal(gene.evaluate(evidence(200), now + 119999).state, 'Chili');
  assert.equal(gene.evaluate(evidence(200), now + 120000).state, 'Chili');
  assert.equal(gene.evaluate(evidence(200), now + 120001).state, 'unavailable');
  assert.equal(gene.evaluate(evidence(200), now - 1).state, 'unavailable');
  assert.equal(gene.evidenceTime('2026-09-16 10:00:00'), now);
  assert.equal(gene.evidenceTime('2026-01-16 10:00:00'), Date.parse('2026-01-16T15:00:00Z'));
});
test('evidence badge shares freshness cutoff and prioritizes invalidity over age', () => {
  assert.equal(gene.evaluate(evidence(2000), now + 120000).evidenceStatus, 'LIVE');
  const stale = gene.evaluate(evidence(2000), now + 120001);
  assert.equal(stale.evidenceStatus, 'STALE');
  assert.equal(stale.image, null);
  for (const data of [null, {}, evidence(null), evidence('invalid'), evidence(2000, {source_status:'unavailable'}), evidence(2000, {gene_visual:{state:'unavailable'}}), evidence(2000, {evidence_generated_at:null}), evidence(2000, {summaries:[]})]) {
    assert.equal(gene.evaluate(data, now + 120001).evidenceStatus, 'UNAVAILABLE');
  }
  assert.equal(gene.evaluate(evidence(2000), now - 1).evidenceStatus, 'UNAVAILABLE');
});
test('hottest current probe and numeric strings', () => {
  assert.equal(gene.evaluate(evidence(20, {summaries: [{latest_temp: 20}, {latest_temp: '1801'}]}), now).state, 'atomic_Gene2');
});
test('all image paths exist with exact capitalization', () => {
  for (const temp of [0,200,800,1001,1801,2000]) {
    const filename = gene.classify(temp).image.split('?')[0].split('/').pop();
    assert.ok(fs.readdirSync('public/images').includes(filename), filename);
  }
});

test('kiln-watch-graph.html: live transitions, failure clears hot image, recovery and expiry', async () => {
  const html = fs.readFileSync('public/kiln-watch-graph.html', 'utf8');
  assert.ok(html.includes('<meta charset="UTF-8">'));
  const elements = new Map();
  function element(id) {
    if (!elements.has(id)) elements.set(id, {style: {setProperty() {}}, classList: {toggle() {}}, setAttribute(k,v) {this[k]=v;}, removeAttribute(k) {delete this[k];}});
    return elements.get(id);
  }
  let current = evidence(2000), fail = false;
  let clockNow = now;
  current.summaries[0].latest_rate = 0;
  let noteText = 'Ramp 0 ?F/hr.';
  const intervals = [];
  const context = { GeneTemperature: {...gene, evaluate: data => gene.evaluate(data, clockNow)},
    document: {getElementById: element}, window: {setInterval(fn, ms) {intervals.push({fn,ms});}},
    Date, Intl, AbortSignal, console: {warn() {}},
    fetch: async url => {
      if (fail && url.includes('kiln_watch_latest.json')) throw Error('offline');
      return {ok: true, json: async () => url.includes('gene_state') ? {} : current, text: async () => noteText};
    }
  };
  for (const [, script] of html.matchAll(/<script>([\s\S]*?)<\/script>/g)) vm.runInNewContext(script, context);
  const flush = () => new Promise(resolve => setImmediate(resolve));
  await flush();
  assert.equal(element('evidenceBadge').textContent, 'LIVE');
  assert.equal(element('evidenceBadge')['aria-label'], 'Temperature evidence: LIVE');
  assert.equal(element('firingNote').textContent, 'Ramp 0 \u00B0F/hr.');
  const refreshNote = intervals.find(item => item.ms === 300000).fn;
  for (const unit of ['?', '\uFFFD', '\u00C2\u00B0', '\u00B0']) {
    noteText = `Existing note. Ramp 0 ${unit}F/hr. Keep this wording.`;
    await refreshNote();
    assert.equal(element('firingNote').textContent, 'Existing note. Ramp 0 \u00B0F/hr. Keep this wording.');
  }
  const mascot = element('pocketGene');
  const label = element('geneTemperatureState');
  const refresh = intervals.find(item => item.ms === 10000).fn;
  for (const temp of [0,200,800,1001,1801,2000]) {
    current = evidence(temp); await refresh();
    assert.equal(label.textContent, gene.displayName(gene.classify(temp).state));
    assert.equal(mascot.src, gene.classify(temp).image);
    if (temp === 1001) {
      assert.equal(label.textContent, 'Atomic GENE I');
      assert.equal(mascot.alt, 'Atomic GENE I');
    }
    assert.equal(element('evidenceBadge').textContent, 'LIVE');
  }
  const tick = intervals.find(item => item.ms === 1000).fn;
  clockNow = now + 120000; tick();
  assert.equal(element('evidenceBadge').textContent, 'LIVE');
  clockNow = now + 120001; tick();
  assert.equal(element('evidenceBadge').textContent, 'STALE');
  assert.equal(mascot.src, undefined);
  clockNow = now; await refresh();
  assert.equal(element('evidenceBadge').textContent, 'LIVE');
  fail = true; await refresh();
  assert.equal(element('evidenceBadge').textContent, 'UNAVAILABLE');
  assert.equal(label.textContent, 'Temperature unavailable'); assert.equal(mascot.src, undefined); assert.equal(mascot.hidden, true);
  fail = false; current = evidence(1801); await refresh(); assert.equal(mascot.hidden, false);
  assert.equal(element('evidenceBadge').textContent, 'LIVE');
  current.evidence_generated_at = new Date(now - 120001).toISOString();
  intervals.find(item => item.ms === 1000).fn();
  assert.equal(label.textContent, 'Temperature unavailable'); assert.equal(mascot.src, undefined);
  assert.equal(element('evidenceBadge').textContent, 'STALE');
});

test('consolidated Kiln Watch links and live readings', async () => {
  const legacy = fs.readFileSync('public/kilnwatch.html', 'utf8');
  const html = fs.readFileSync('public/observatory.html', 'utf8');
  assert.match(legacy, /http-equiv="refresh" content="0; url=\/observatory\.html"/);
  assert.match(html, /href="\/missjour\.html">Mission Journal<\/a>\s*<a[^>]* href="\/kiln-watch-graph\.html">View firing graph<\/a>/);

  const elements = new Map();
  function element(id) {
    if (!elements.has(id)) elements.set(id, {
      style: {},
      dataset: {},
      classList: {toggle() {}},
      getAttribute(name) { return this[name]; }
    });
    return elements.get(id);
  }

  let clockNow = now;
  let temperature = 2000;
  let geneOffline = false;
  let kilnOffline = false;
  const mission = {
    mission_id: 'major-tom-4', mission_name: 'Major Tom 4', mission_status: 'COMPLETE',
    actual_ignition: new Date(now - 3600000).toISOString()
  };
  const archiveUrl = `/gene/firing-missions/${'a'.repeat(64)}.json`;
  const journal = {
    mission_id: mission.mission_id, mission_status: 'COMPLETE', archive_url: archiveUrl,
    events: []
  };
  const archive = {
    mission_id: mission.mission_id, mission_status: 'COMPLETE',
    events: [{
      mission_id: mission.mission_id, kind: 'mission',
      observed_at_utc: new Date(now - 60000).toISOString(),
      evidence: {mission_status: 'COMPLETE'}
    }]
  };
  const intervals = [];
  const listeners = {};
  const context = {
    document: {getElementById: element, addEventListener(type, fn) {listeners[type] = fn;}},
    window: {
      GeneTemperature: {...gene, evaluate: data => gene.evaluate(data, clockNow)},
      GeneFiringMeasurements: require('../public/js/gene-firing-measurements'),
      setInterval(fn, ms) { intervals.push({fn, ms}); }
    },
    Date: class extends Date { static now() { return clockNow; } },
    AbortSignal,
    console: {warn() {}},
    async fetch(url) {
      if (url.includes('gene_state_latest')) {
        if (geneOffline) throw Error('GENE offline');
        return {ok: true, json: async () => ({
          generated_unix: now / 1000, arousal: 0, mic_available: true, sound_level: 10
        })};
      }
      if (url.includes('kiln_watch_latest')) {
        if (kilnOffline) throw Error('kiln feed offline');
        return {ok: true, json: async () => evidence(temperature)};
      }
      if (url.includes('mission_control_latest')) return {ok: true, json: async () => mission};
      if (url.includes('firing_broadcast_latest')) return {ok: true, json: async () => journal};
      if (url.startsWith(`${archiveUrl}?`)) return {ok: true, json: async () => archive};
      throw Error(`Unexpected Kiln Watch feed: ${url}`);
    }
  };
  const [, script] = html.match(/<script>([\s\S]*?)<\/script>/);
  vm.runInNewContext(script, context);
  await new Promise(resolve => setImmediate(resolve));
  const refresh = () => listeners.visibilitychange();
  const tick = () => intervals.filter(item => item.ms === 1000).forEach(({fn}) => fn());

  assert.equal(element('missionFiringStatus').textContent, '[COMPLETE]');
  assert.equal(element('countdownMission').textContent, 'Major Tom 4 · Mission complete.');
  assert.equal(element('countdownMinutes').textContent, '59');
  assert.equal(element('countdownSeconds').textContent, '00');
  assert.equal(element('awareness').textContent, '0.00');
  assert.equal(element('soundLevel').textContent, '10.0');
  for (const temp of [0, 200, 800, 1001, 1801, 2000]) {
    temperature = temp;
    await refresh();
    assert.equal(element('geneStateImage').src, gene.classify(temp).image);
  }

  geneOffline = true;
  await refresh();
  assert.equal(element('awareness').textContent, '--');
  assert.equal(element('soundLevel').textContent, '--');
  assert.equal(element('temperature').textContent, '2000 °F');

  geneOffline = false;
  kilnOffline = true;
  await refresh();
  assert.equal(element('awareness').textContent, '0.00');
  assert.equal(element('geneStateLabel').textContent, 'Current state unavailable');

  kilnOffline = false;
  await refresh();
  clockNow += 120000;
  tick();
  assert.equal(element('countdownMinutes').textContent, '59');
  assert.equal(element('countdownSeconds').textContent, '00');
  mission.mission_status = 'COOLING';
  tick();
  assert.equal(element('missionFiringStatus').textContent, '[COOLING]');
  assert.equal(element('countdownHours').textContent, '01');
  assert.equal(element('countdownMinutes').textContent, '02');
  assert.equal(element('awareness').textContent, '0.00');
  assert.equal(element('temperature').textContent, '2000 °F');
  clockNow++;
  tick();
  assert.equal(element('awareness').textContent, '--');
  assert.equal(element('soundLevel').textContent, '--');
  assert.equal(element('temperature').textContent, '-- °F');
  assert.equal(element('geneStateLabel').textContent, 'Current state unavailable');
});

test('Observatory polls at 60s idle, 10s active, refreshes on return and prevents overlap', async () => {
  const html = fs.readFileSync('public/observatory.html', 'utf8');
  const elements = new Map(), intervals = [], listeners = {}, requests = [];
  let clockNow = now, missionStatus = 'COMPLETE', planned = null, missionOffline = false;
  let release;
  const element = id => {
    if (!elements.has(id)) elements.set(id, {
      style: {}, dataset: {}, classList: {toggle() {}}, getAttribute(name) {return this[name];}
    });
    return elements.get(id);
  };
  const context = {
    document: {hidden: false, getElementById: element, addEventListener(type, fn) {listeners[type] = fn;}},
    window: {
      GeneTemperature: {...gene, evaluate: data => gene.evaluate(data, clockNow)},
      GeneFiringMeasurements: require('../public/js/gene-firing-measurements'),
      setInterval(fn, ms) {intervals.push({fn, ms});}
    },
    Date: class extends Date {static now() {return clockNow;}},
    AbortSignal, console: {warn() {}},
    async fetch(url) {
      requests.push(url.split('?')[0]);
      if (release) await release.promise;
      if (url.includes('mission_control_latest')) {
        if (missionOffline) throw Error('offline');
        return {ok: true, json: async () => ({mission_id: 'test', mission_status: missionStatus, planned_ignition: planned})};
      }
      if (url.includes('gene_state_latest')) return {ok: true, json: async () => ({generated_unix: clockNow/1000, arousal: 0.1})};
      if (url.includes('kiln_watch_latest')) return {ok: true, json: async () => evidence(200, {evidence_generated_at: new Date(clockNow).toISOString()})};
      if (url.includes('firing_broadcast_latest')) return {ok: true, json: async () => ({})};
      throw Error('Unexpected feed: ' + url);
    }
  };
  vm.runInNewContext(html.match(/<script>([\s\S]*?)<\/script>/)[1], context);
  await new Promise(resolve => setImmediate(resolve));
  const net = intervals.filter(i => i.ms === 10000);
  assert.equal(net.length, 1);
  assert.equal(intervals.filter(i => i.ms === 1000).length, 3);
  assert.equal(requests.length, 4);
  const advance = async (seconds, expected) => {
    clockNow += seconds * 1000;
    const before = requests.length;
    await net[0].fn();
    assert.equal(requests.length-before, expected);
  };
  for(let i=0;i<5;i++) await advance(10,0);
  await advance(10,4);
  missionStatus = 'PLANNED'; planned = new Date(clockNow + 3600000).toISOString();
  await advance(60,4);
  await advance(10,4);
  assert.equal(element('missionFiringStatus').textContent, '[PLANNED]');
  missionStatus = 'GO'; await advance(10,4);
  assert.equal(element('missionFiringStatus').textContent, '[GO]');
  missionStatus = 'FIRING'; await advance(10,4);
  missionStatus = 'COOLING'; await advance(10,4);
  missionStatus = 'RECOVERY'; await advance(10,4);
  missionStatus = 'COMPLETE'; await advance(10,4);
  await advance(10,0);
  missionStatus = 'HOLD';
  await listeners.visibilitychange();
  assert.equal(element('missionFiringStatus').textContent, '[ON HOLD]');
  await advance(10,0);
  missionStatus = 'NO-GO'; await advance(50,4);
  assert.equal(element('missionFiringStatus').textContent, '[NO GO]');
  await advance(10,0);
  missionStatus = 'PLANNED'; planned = null; await advance(50,4);
  await advance(10,0);
  missionOffline = true; await advance(50,4);
  assert.equal(element('missionFiringStatus').textContent, '[UNAVAILABLE]');
  await advance(10,4);
  missionOffline = false; missionStatus = 'FIRING'; await advance(10,4);
  let resolve; release = {promise: new Promise(r => {resolve=r;})};
  clockNow += 10000;
  const before = requests.length;
  const pending = net[0].fn();
  assert.equal(requests.length-before,4);
  assert.equal(net[0].fn(),pending);
  assert.equal(listeners.visibilitychange(),pending);
  assert.equal(requests.length-before,4);
  resolve(); await pending;
  release = null;
  await advance(10,4);
  context.document.hidden = true;
  const previous = requests.length;
  await listeners.visibilitychange();
  assert.equal(requests.length,previous);
  context.document.hidden = false;
  await listeners.visibilitychange();
  assert.equal(requests.length-previous,4);
});
