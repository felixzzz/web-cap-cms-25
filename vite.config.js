import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import fs from 'fs';
import path from 'path';
import { createRequire } from 'module';

const require = createRequire(import.meta.url);
const glob = require('glob');

const projectRoot = __dirname;

function ensureDir(dirPath) {
    fs.mkdirSync(dirPath, { recursive: true });
}

function concatFiles(fileList, outputPath) {
    const chunks = fileList.map((relPath) => {
        const absPath = path.resolve(projectRoot, relPath);
        if (!fs.existsSync(absPath)) {
            throw new Error(`[metronic-assets] Missing script source: ${relPath}`);
        }
        return fs.readFileSync(absPath, 'utf8');
    });
    ensureDir(path.dirname(outputPath));
    fs.writeFileSync(outputPath, chunks.join(';\n'), 'utf8');
}

function copyDirRecursive(srcDir, destDir) {
    if (!fs.existsSync(srcDir)) {
        return;
    }
    ensureDir(destDir);
    fs.cpSync(srcDir, destDir, { recursive: true, force: true });
}

function copyFile(srcPath, destPath) {
    ensureDir(path.dirname(destPath));
    fs.copyFileSync(srcPath, destPath);
}

function buildMetronicAssets() {
    // 1. Concatenate 3rd-party global plugins JS (classic global scripts for Metronic/jQuery/BS5)
    const pluginScripts = require('./resources/assets/core/plugins/plugins.js');
    concatFiles(
        pluginScripts,
        path.resolve(projectRoot, 'public/plugins/global/plugins.bundle.js')
    );

    // 2. Concatenate Metronic core/layout scripts JS
    const coreScripts = require('./resources/assets/js/scripts.js');
    concatFiles(
        coreScripts,
        path.resolve(projectRoot, 'public/js/scripts.bundle.js')
    );

    // 3. Copy extended JS files for Laravel
    const extendedOutputs = new Set();
    (glob.sync('resources/assets/extended/js/**/*.js') || []).forEach((file) => {
        const relOut = `public/${file.replace('resources/assets/extended/', '')}`;
        copyFile(path.resolve(projectRoot, file), path.resolve(projectRoot, relOut));
        extendedOutputs.add(relOut);
    });

    // 4. Copy custom JS files (if not overridden by extended JS)
    (glob.sync('resources/assets/js/custom/**/*.js') || []).forEach((file) => {
        const relOut = `public/${file.replace('resources/assets/', '')}`;
        if (!extendedOutputs.has(relOut)) {
            copyFile(path.resolve(projectRoot, file), path.resolve(projectRoot, relOut));
        }
    });

    // 5. Copy TinyMCE (prefer Composer vendor/tinymce/tinymce as in Mix, fallback to node_modules/tinymce)
    const vendorTinymce = path.resolve(projectRoot, 'vendor/tinymce/tinymce');
    const npmTinymce = path.resolve(projectRoot, 'node_modules/tinymce');
    const tinymceDest = path.resolve(projectRoot, 'public/js/tinymce');
    if (fs.existsSync(vendorTinymce)) {
        copyDirRecursive(vendorTinymce, tinymceDest);
    } else if (fs.existsSync(npmTinymce)) {
        copyDirRecursive(npmTinymce, tinymceDest);
    }

    // 6. Copy Font Awesome webfonts
    copyDirRecursive(
        path.resolve(projectRoot, 'resources/assets/font-awesome/webfonts'),
        path.resolve(projectRoot, 'public/webfonts')
    );

    // 7. Copy plugin fonts (core plugins & node_modules icon packs)
    (glob.sync('resources/assets/core/plugins/**/*.+(woff|woff2|eot|ttf|svg)') || []).forEach((file) => {
        const match = file.match(/resources\/.*?\/core\/plugins\/(.*?)\/.*?/);
        if (match && match[1]) {
            copyFile(
                path.resolve(projectRoot, file),
                path.resolve(projectRoot, `public/plugins/global/fonts/${match[1]}/${path.basename(file)}`)
            );
        }
    });

    (glob.sync('node_modules/+(@fortawesome|socicon|line-awesome|bootstrap-icons)/**/*.+(woff|woff2|eot|ttf)') || []).forEach((file) => {
        const match = file.match(/node_modules\/(.*?)\//);
        if (match && match[1]) {
            copyFile(
                path.resolve(projectRoot, file),
                path.resolve(projectRoot, `public/plugins/global/fonts/${match[1]}/${path.basename(file)}`)
            );
        }
    });
}

function metronicAssetsPlugin() {
    let built = false;
    return {
        name: 'metronic-assets',
        buildStart() {
            if (!built) {
                buildMetronicAssets();
                built = true;
            }
        },
        configureServer() {
            if (!built) {
                buildMetronicAssets();
                built = true;
            }
        },
    };
}

const pageScss = (glob.sync('resources/assets/sass/pages/**/!(_)*.scss') || []).map((f) =>
    f.replace(/[\\\/]+/g, '/')
);
const themeScss = (glob.sync('resources/assets/sass/themes/**/!(_)*.scss') || []).map((f) =>
    f.replace(/[\\\/]+/g, '/')
);

export default defineConfig({
    plugins: [
        metronicAssetsPlugin(),
        laravel({
            input: [
                'resources/assets/core/plugins/plugins.scss',
                'resources/assets/sass/plugins.scss',
                'resources/assets/sass/style.scss',
                'resources/sass/backend/app.scss',
                'resources/sass/frontend/app.scss',
                'resources/js/backend/app.js',
                'resources/js/app.js',
                ...pageScss,
                ...themeScss,
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: [
            {
                find: 'vue',
                replacement: 'vue/dist/vue.esm-bundler.js',
            },
            {
                find: /^~(.*)$/,
                replacement: `${path.resolve(projectRoot, 'node_modules')}/$1`,
            },
        ],
    },
    css: {
        preprocessorOptions: {
            scss: {
                api: 'modern-compiler',
                loadPaths: [path.resolve(projectRoot, 'node_modules')],
                quietDeps: true,
                silenceDeprecations: [
                    'import',
                    'global-builtin',
                    'color-functions',
                    'if-function',
                    'legacy-js-api',
                    'slash-div',
                ],
            },
        },
    },
    build: {
        chunkSizeWarningLimit: 1500,
    },
});
