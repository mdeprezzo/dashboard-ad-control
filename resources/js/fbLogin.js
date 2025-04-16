import { chromium } from 'playwright';
import fs from 'fs';

(async () => {
  const browser = await chromium.launch({ headless: false });
  const context = await browser.newContext();

  const page = await context.newPage();

  await page.goto('https://www.facebook.com/login');

  // Attendi che l'utente completi manualmente login e CAPTCHA
  console.log("Completa login e CAPTCHA, poi premi INVIO nel terminale.");
  process.stdin.once("data", async () => {
    await context.storageState({ path: 'storage/facebook-login.json' });
    console.log("✅ Login salvato. Ora puoi usare questa sessione nei tuoi script.");
    await browser.close();
    process.exit(0);
  });
})();