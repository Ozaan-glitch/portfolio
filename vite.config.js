import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    plugins: [
        tailwindcss(),
    ],

    build: {

        outDir: 'public/build',

        manifest: false,

        rollupOptions: {

            input: {
                app: 'resources/js/app.js',
            },

            output: {

                entryFileNames: 'assets/app.js',
                assetFileNames: 'assets/app.css',

            },

        },

    },

})