/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */
// @ts-check

/*
 * Builds the catalog picker into the module's view directory, or into `--out <dir>`: one ES module, minified, for
 * ES2022, from `src/main.tsx`.
 *
 * The UI library's three entry points and the admin UI kit stay out of the bundle: the page that loads the module
 * resolves them through its import map to the one copy of each it holds. A bundle that carried a source of either
 * would leave the kit's components without their provider, so the build fails naming that source. It fails as well when
 * the bundle imports anything but those specifiers, which a page could not resolve.
 *
 * The output holds no timestamp, so verify-build can compare it byte for byte.
 */
import { build } from 'esbuild';
import { mkdir, writeFile } from 'node:fs/promises';
import { createRequire } from 'node:module';
import { dirname, isAbsolute, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { parseArgs } from 'node:util';
import { KIT, MODULE_ROOT, packageRoot } from './packages.mjs';

const WORKSPACE = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const FILE = 'catalog-picker.js';

/** Every specifier the page's import map resolves. */
const SHARED = ['preact', 'preact/hooks', 'preact/jsx-runtime', '@hryvinskyi/admin-ui'];

/** The libraries the page loads from their own files. */
const LIBRARIES = [
    {
        label: 'the UI library',
        directory: dirname(createRequire(join(WORKSPACE, 'package.json')).resolve('preact/package.json')),
    },
    { label: 'the admin UI kit', directory: packageRoot(KIT) },
];

/**
 * Leaves exactly the shared specifiers to the page: esbuild's own `external` would take `preact/hooks` with `preact`
 *
 * @type {import('esbuild').Plugin}
 */
const sharedStayOut = {
    name: 'shared-stay-out',
    setup(builder) {
        builder.onResolve({ filter: /.*/ }, function (args) {
            return SHARED.includes(args.path) ? { path: args.path, external: true } : undefined;
        });
    },
};

/**
 * Whether a file lies under a directory
 *
 * @param {string} path
 * @param {string} directory
 * @returns {boolean}
 */
function isInside(path, directory) {
    const rest = relative(directory, path);

    return rest !== '' && !rest.startsWith('..') && !isAbsolute(rest);
}

/**
 * Builds the bundle in memory
 *
 * @returns {Promise<Uint8Array>}
 */
async function bundle() {
    const result = await build({
        absWorkingDir: WORKSPACE,
        entryPoints: ['src/main.tsx'],
        tsconfig: join(WORKSPACE, 'tsconfig.json'),
        outfile: FILE,
        plugins: [sharedStayOut],
        bundle: true,
        format: 'esm',
        platform: 'browser',
        target: 'es2022',
        minify: true,
        legalComments: 'eof',
        charset: 'utf8',
        metafile: true,
        write: false,
        logLevel: 'warning',
    });
    for (const source of Object.keys(result.metafile.inputs)) {
        const library = LIBRARIES.find(function (candidate) {
            return isInside(resolve(WORKSPACE, source), candidate.directory);
        });
        if (library !== undefined) {
            throw new Error(`${FILE} would bundle ${library.label} (${source}); import it through its shared specifier`);
        }
    }
    const [file] = result.outputFiles;
    if (file === undefined || result.outputFiles.length !== 1) {
        throw new Error(`${FILE}: expected exactly one output file`);
    }

    return file.contents;
}

const { values } = parseArgs({ options: { out: { type: 'string' } } });
const directory = resolve(values.out ?? join(MODULE_ROOT, 'view', 'adminhtml', 'web', 'js'));
const contents = await bundle();
await mkdir(directory, { recursive: true });
await writeFile(join(directory, FILE), contents);
process.stdout.write(`Built ${join(directory, FILE)} (${contents.length} bytes)\n`);
