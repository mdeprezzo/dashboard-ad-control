import { chromium } from 'playwright';

const url = process.argv[2];

(async () => {
  // STEP 1: Usa la sessione salvata
  const browser = await chromium.launch({ 
    headless: true
  });
  const context = await browser.newContext({
    storageState: './storage/facebook-login.json',
  });

  const page = await context.newPage();

  // STEP 2: Vai direttamente all'annuncio
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 15000 });

  // STEP 3: Aspetta e clicca su "Contatta il venditore"
  await page.waitForSelector('text="Messaggio"', { timeout: 15000 });
  await page.click('text="Messaggio"');

  // STEP 4: Scrivi e invia il messaggio
  await page.waitForSelector('textarea');
  await page.fill('textarea', '¿Sigue estando disponible este artículo?');

  await page.click('text="Invia messaggio"');

  console.log('✅ Messaggio inviato.');

  await browser.close(); // opzionale
})();