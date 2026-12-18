/** Homepage verdict alignment regression, using the actual pattern and theme stylesheet. */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { chromium } = require('playwright');

const root = path.join(__dirname, '..');
const markup = ['bible-mirror', 'begin-here']
  .map(name => fs.readFileSync(path.join(root, 'patterns', name + '.php'), 'utf8'))
  .join('\n')
  .replace(/<\?php[\s\S]*?\?>/g, '')
  .replace(/src="[^"]*"/g, 'src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"');
const theme = JSON.parse(fs.readFileSync(path.join(root, 'theme.json'), 'utf8'));
const wide = theme.settings.layout.wideSize;
const gap = theme.styles.spacing.blockGap;

// The pattern's saved markup lacks the layout classes and styles that WordPress
// adds during rendering. Reproduce the constrained/flow layout cascade here.
const coreLayout = `
  :root {
    --wp--preset--font-family--marcellus: Georgia, serif;
    --wp--preset--font-family--sabon: Georgia, serif;
    --wp--preset--font-family--ibm-plex-sans: Arial, sans-serif;
  }
  body { margin: 0; padding-inline: 16px; }
  .wp-block-group, .wp-block-columns, .wp-block-image { box-sizing: border-box; }
  .is-layout-constrained > :where(:not(.alignleft):not(.alignright):not(.alignfull)) {
    max-width: ${wide}; margin-left: auto !important; margin-right: auto !important;
  }
  .is-layout-flow > * + * { margin-block-start: ${gap}; margin-block-end: 0; }
  .wp-block-columns { display: flex; }
  .wp-block-column { flex: 1; min-width: 0; }
  @media (max-width: 781px) {
    .wp-block-columns { flex-wrap: wrap; }
    .wp-block-column { flex-basis: 100%; }
  }
`;

const near = (a, b, description) => assert.ok(Math.abs(a - b) < 1, description + ': ' + a + ' vs ' + b);

(async () => {
  const browser = await chromium.launch();
  try {
    for (const width of [320, 390, 720, 721, 768, 781, 782, 1024, 1440, 1920]) {
      const page = await browser.newPage({ viewport: { width, height: 900 } });
      try {
        await page.setContent('<!doctype html><html><head><style>' + coreLayout + '</style></head><body><main class="site-main is-layout-flow">' + markup + '</main></body></html>');
        await page.evaluate(() => {
          document.querySelectorAll('.section').forEach(section => section.classList.add('is-layout-constrained'));
          document.querySelector('.verdict-answers').classList.add('is-layout-flow');
          document.querySelectorAll('.verdict-row').forEach(row => row.classList.add('is-layout-flow'));
        });
        await page.addStyleTag({ path: path.join(root, 'assets/css/theme.css') });

        const r = await page.evaluate(() => {
          const rect = selector => {
            const { left, right, top, bottom } = document.querySelector(selector).getBoundingClientRect();
            return { left, right, top, bottom };
          };
          const second = document.querySelector('.verdict-row + .verdict-row');
          const style = getComputedStyle(second);
          return {
            mirror: rect('.mirror'),
            panel: rect('.mirror-verdict'),
            steps: rect('.section + .section .section-head'),
            first: rect('.verdict-row:first-child'),
            second: rect('.verdict-row:last-child'),
            firstLabel: rect('.verdict-row:first-child .verdict-case'),
            secondLabel: rect('.verdict-row:last-child .verdict-case'),
            dividerLeft: parseFloat(style.borderLeftWidth),
            dividerTop: parseFloat(style.borderTopWidth),
            overflow: document.documentElement.scrollWidth - innerWidth,
          };
        });
        near(r.panel.left, r.mirror.left, width + 'px left edge');
        near(r.panel.right, r.mirror.right, width + 'px right edge');
        near(r.panel.left, width - r.panel.right, width + 'px horizontal centring');
        near(r.steps.top - r.panel.bottom, width <= 781 ? 52 : 72, width + 'px gap before the three steps');
        assert.ok(r.overflow <= 0, width + 'px horizontal overflow: ' + r.overflow);
        if (width > 720) {
          near(r.firstLabel.top, r.secondLabel.top, width + 'px answer alignment');
          assert.ok(r.dividerLeft > 0 && r.dividerTop === 0, width + 'px desktop divider');
        } else {
          near(r.second.top - r.first.bottom, 22, width + 'px stacked answer spacing');
          assert.ok(r.dividerTop > 0 && r.dividerLeft === 0, width + 'px mobile divider');
        }
        console.log(width + 'px verdict layout passed');
      } finally { await page.close(); }
    }
  } finally { await browser.close(); }
})().catch(error => { console.error(error); process.exitCode = 1; });
