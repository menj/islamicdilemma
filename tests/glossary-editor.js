/** Exercise the shipped filter and editor registrations without a WordPress server. */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const root = path.join(__dirname, '..');
const read = file => fs.readFileSync(path.join(root, file), 'utf8');
const tags = JSON.parse(read('content/terms.json')).tags.filter(tag => tag.definition);
const items = tags.map(tag => ({
  closest: () => null,
  getAttribute: key => key === 'data-cat' ? tag.category : [tag.name, tag.arabic, tag.definition].join(' ')
}));
const chip = category => ({
  getAttribute: () => category,
  classList: { toggle() {} },
  setAttribute() {},
  addEventListener(event, handler) { this[event] = handler; }
});
const input = { value: '', addEventListener(event, handler) { this[event] = handler; } };
const count = {};
const chips = [chip(''), chip("Qur'an")];
const bar = {
  getAttribute: () => 'glossary-list',
  querySelector: selector => selector === '.tool-count' ? count : input,
  querySelectorAll: () => chips
};
const list = { querySelectorAll: selector => selector === '.tool-item' ? items : [] };
vm.runInNewContext(read('assets/js/tools.js'), {
  window: { addEventListener() {}, getComputedStyle: () => ({}) },
  document: { documentElement: { style: {} }, querySelectorAll: () => [bar], getElementById: () => list }
});
function search(text) {
  input.value = text;
  input.input();
  return tags.filter((tag, index) => !items[index].hidden);
}
const arabic = tags.filter(tag => tag.arabic);
assert.ok(arabic.length > 0);
for (const tag of arabic) assert.ok(search(tag.arabic).includes(tag), tag.slug);
const entry = tags.find(tag => tag.slug === 'ahl-al-kitab');
for (const term of ['أهل الكتاب', 'أَهْلُ الْكِتَابِ', 'اهل الكتاب', 'Ahl al-Kitab', 'Ahl al-Kitāb']) {
  assert.ok(search(term).includes(entry), term);
}
chips[1].click();
assert.deepEqual(search(''), tags.filter(tag => tag.category === "Qur'an"));
assert.ok(search('أهل الكتاب').includes(entry));
chips[0].click();
assert.equal(search('').length, tags.length);
assert.equal(count.textContent, tags.length + ' entries');

const blocks = new Map();
const wp = {
  element: { createElement: (...args) => args }, i18n: { __: text => text },
  blockEditor: { useBlockProps: () => ({}) }, richText: { registerFormatType() {} },
  blocks: { registerBlockType(name, details) { blocks.set(name, details); } }
};
vm.runInNewContext(read('assets/js/editor.js'), { window: { wp } });
for (const dir of fs.readdirSync(path.join(root, 'blocks'))) {
  const file = path.join('blocks', dir, 'block.json');
  if (!fs.existsSync(path.join(root, file))) continue;
  const meta = JSON.parse(read(file));
  const registration = blocks.get(meta.name);
  assert.ok(registration, meta.name);
  assert.ok(registration.edit(), meta.name);
  assert.equal(registration.save(), null);
  for (const [name, field] of Object.entries(meta.attributes || {})) {
    assert.equal(registration.attributes[name].type, field.type);
    assert.equal(registration.attributes[name].default, field.default);
  }
}
console.log(arabic.length + ' Arabic entries and ' + blocks.size + ' editor blocks passed');

// The letter moves to the first entry still shown in its group.
items.forEach((item, index) => {
  const plain = item.getAttribute;
  item.getAttribute = key => key === 'data-letter' ? (index < 2 ? 'A' : 'B') : plain(key);
  item.classList = { toggle(name, on) { item.first = on; } };
});
search('');
assert.deepEqual([0, 1, 2, 3].map(i => items[i].first), [true, false, true, false]);
const second = tags[1].name;
search(second);
assert.equal(items[1].first, !items[1].hidden && items[0].hidden);
