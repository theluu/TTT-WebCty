// One-off helper: extracts the shared CSS, logo and inline SVGs from ../Design/*.html.
// Usage: node scripts/extract-design.mjs ../Design
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { join } from 'node:path';

const dir = process.argv[2] ?? '../Design';
const html = readFileSync(join(dir, 'Home - Website 3T.html'), 'utf8');
const css = html.slice(html.indexOf('<style>') + 7, html.indexOf('</style>'));
mkdirSync('storage/design', { recursive: true });
writeFileSync('storage/design/original.css', css);
const logo = html.match(/data:image\/png;base64,([A-Za-z0-9+/=]+)/)[1];
writeFileSync('public/images/logo-3t.png', Buffer.from(logo, 'base64'));
console.log('CSS and logo extracted. SVGs are kept in resources/js/data/svgs.js (curated by hand).');
