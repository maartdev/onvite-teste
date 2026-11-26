import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/vitrine.css/', 'resources/css/tela_pesquisa.css', 'resources/css/tela_produto.css', 'resources/css/cadastro_produtos.css', 'resources/css/pagamentos.css'], // Lista os arquivos de entrada que o Vite processa
            refresh: true, // recarrega o navegador quando você salva um arquivo blade
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(), // plugin do tailwind v4. Le as classe e aplica o CSS
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
