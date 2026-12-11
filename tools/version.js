// tools/version.js
/* Prints the theme version from style.css. With a tag argument (e.g. v1.2.3),
   exits non-zero unless the tag matches that version. */

const fs   = require('fs');
const path = require('path');

const styleCss = fs.readFileSync(path.resolve(__dirname, '..', 'style.css'), 'utf8');
const match    = styleCss.match(/^Version:\s*(\S+)\s*$/m);

if (!match) {
  console.error('No "Version:" header found in style.css.');
  process.exit(1);
}

const version = match[1];

if (!/^\d+\.\d+\.\d+$/.test(version)) {
  console.error(`style.css Version "${version}" is not MAJOR.MINOR.PATCH.`);
  process.exit(1);
}

const tag = process.argv[2];

if (tag && tag.replace(/^v/, '') !== version) {
  console.error(`Tag ${tag} does not match style.css Version ${version}.`);
  process.exit(1);
}

console.log(version);
