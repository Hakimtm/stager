const { app, BrowserWindow } = require('electron');

function createWindow () {
  const win = new BrowserWindow({
    width: 1200,
    height: 800,
    webPreferences: {
      nodeIntegration: false
    }
  });

  win.loadURL('http://127.0.0.1:8000'); // Laravel dev server
}

app.whenReady().then(createWindow);

const { app, BrowserWindow } = require('electron');
const { spawn } = require('child_process');
const path = require('path');

let phpServer;

function createWindow() {
  const win = new BrowserWindow({
    width: 1000,
    height: 800,
    webPreferences: {
      nodeIntegration: true
    }
  });

  // تشغيل السيرفر PHP
  const laravelPath = path.join(__dirname, 'laravel-project-name', 'public');
  phpServer = spawn('php', ['-S', '127.0.0.1:8000', '-t', laravelPath]);

  phpServer.stdout.on('data', (data) => {
    console.log(`PHP Server: ${data}`);
  });

  phpServer.stderr.on('data', (data) => {
    console.error(`PHP Error: ${data}`);
  });

  win.loadURL('http://127.0.0.1:8000');
}

app.whenReady().then(() => {
  createWindow();
});

app.on('window-all-closed', () => {
  if (phpServer) phpServer.kill();
  if (process.platform !== 'darwin') app.quit();
});
