import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { gzipSync } from 'node:zlib';

const [buildPath, page] = process.argv.slice(2);
const manifest = JSON.parse(readFileSync(join(buildPath, 'manifest.json')));
const visited = new Set();
const files = new Set();

function visit(key) {
    if (visited.has(key)) return;
    visited.add(key);
    const { file, imports = [] } = manifest[key];
    if (file.endsWith('.js')) files.add(file);
    for (const dependency of imports) visit(dependency);
}

visit('resources/js/app.jsx');
if (page && manifest[page]) visit(page);
const buffers = [...files].map(file => readFileSync(join(buildPath, file)));
console.log(JSON.stringify({
    entry: 'resources/js/app.jsx',
    page,
    files: files.size,
    bytes: buffers.reduce((sum, buffer) => sum + buffer.length, 0),
    gzipBytes: buffers.reduce((sum, buffer) => sum + gzipSync(buffer).length, 0),
}, null, 2));
