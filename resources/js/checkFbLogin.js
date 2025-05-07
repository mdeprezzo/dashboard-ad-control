import { chromium } from 'playwright';
import fs from 'fs';

const storagePath = process.argv[2]; // Percorso al file di sessione JSON

if (!fs.existsSync(storagePath)) {
  console.error(JSON.stringify({
    status: false,
    message: "File di sessione non trovato."
  }));
  process.exit(1);
}

(async () => {
  const browser = await chromium.launch({ headless: false });
  const context = await browser.newContext({ 
    storageState: storagePath,
    userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
    viewport: { width: 1280, height: 800 },      
  });
  const page = await context.newPage();

  try {
    await page.goto('https://www.facebook.com/', { waitUntil: 'domcontentloaded', timeout: 15000 });
    await page.waitForTimeout(2000);

    // Controllo: se trova il pulsante "Home" o il profilo, siamo loggati
    const isLoggedIn = await page.locator('[aria-label="Home"]').first().isVisible({ timeout: 15000 }).catch(() => false);

    if (isLoggedIn) {
      console.log(JSON.stringify({
        status: true,
        message: "Sessione Facebook ancora valida."
      }));
    } else {
      console.log(JSON.stringify({
        status: false,
        message: "Sessione scaduta o non valida."
      }));
    }

    await browser.close();
    process.exit(0);
  } catch (err) {
    console.error(JSON.stringify({
      status: false,
      message: "Errore durante il controllo login.",
      error: err.message
    }));
    await browser.close();
    process.exit(1);
  }
})();