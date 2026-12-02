import fs from 'node:fs';
import path from 'node:path';
import tailwindcss from '@tailwindcss/vite';
import { defineConfig, type Plugin, type ViteDevServer } from 'vite';

const DEV_PORT = 5173;
const DEV_ORIGIN = `http://localhost:${DEV_PORT}`;
const OUT_DIR = path.resolve(import.meta.dirname, 'dist');
const HOT_FILE = path.join(OUT_DIR, 'hot');
const THEME_DIR = path.resolve(import.meta.dirname, '..');

/** dev サーバー起動中は dist/hot を置き、WordPress に dev サーバーから読ませる */
function wordpressHotFile(): Plugin {
  const removeHotFile = () => fs.rmSync(HOT_FILE, { force: true });

  return {
    name: 'vinyl:wordpress-hot-file',
    apply: 'serve',
    configureServer(server: ViteDevServer) {
      server.httpServer?.once('listening', () => {
        fs.mkdirSync(OUT_DIR, { recursive: true });
        fs.writeFileSync(HOT_FILE, DEV_ORIGIN);
      });
      server.httpServer?.once('close', removeHotFile);
      process.once('SIGINT', () => {
        removeHotFile();
        process.exit();
      });
      process.once('SIGTERM', () => {
        removeHotFile();
        process.exit();
      });
    },
  };
}

/** テーマの PHP を保存したらブラウザを再読み込みする */
function phpFullReload(): Plugin {
  return {
    name: 'vinyl:php-full-reload',
    apply: 'serve',
    configureServer(server: ViteDevServer) {
      server.watcher.add(path.join(THEME_DIR, '**/*.php'));
      server.watcher.on('change', (file) => {
        if (file.endsWith('.php')) {
          server.ws.send({ type: 'full-reload', path: '*' });
        }
      });
    },
  };
}

export default defineConfig({
  base: './',
  plugins: [tailwindcss(), wordpressHotFile(), phpFullReload()],
  server: {
    port: DEV_PORT,
    strictPort: true,
    origin: DEV_ORIGIN,
  },
  build: {
    outDir: OUT_DIR,
    emptyOutDir: true,
    manifest: true,
    rolldownOptions: {
      input: path.resolve(import.meta.dirname, 'src/main.ts'),
    },
  },
});
