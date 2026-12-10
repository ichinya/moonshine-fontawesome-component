import {defineConfig} from 'vite';

export default defineConfig({
    base: './',
    publicDir: false,
    build: {
        emptyOutDir: false,
        manifest: 'manifest.json',
        assetsInlineLimit: 0,
        rollupOptions: {
            input: ['resources/css/all.min.css'],
            output: {
                assetFileNames: file => {
                    const ext = file.name?.split('.').pop();
                    if (ext === 'css') {
                        return 'css/moonshine-fontawesome.css';
                    }

                    if (ext === 'woff2' || ext === 'woff' || ext === 'ttf') {
                        return 'webfonts/[name].[ext]';
                    }

                    return 'assets/[name].[ext]';
                },
            },
        },
        outDir: 'public',
        assetsDir: 'assets',
    },
});
