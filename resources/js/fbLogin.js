import { chromium } from 'playwright';

const username = process.argv[2];
const password = process.argv[3];

if (!username || !password) {
  console.error(JSON.stringify({
    status: false,
    message: "Username o password mancanti."
  }));
  process.exit(1);
}

(async () => {
  const browser = await chromium.launch({ headless: false });
  const context = await browser.newContext();
  const page = await context.newPage();

  let loginCompletato = false;

  try {
    await page.goto('https://www.facebook.com/login');

    await page.fill('input[name="email"]', username);
    await page.fill('input[name="pass"]', password);
    await page.click('button[name="login"]');

    console.log("👉 Se richiesto, completa manualmente CAPTCHA o 2FA. Premere INVIO oppure attendere il rilevamento automatico.");

    // Fallback: se l'utente preme INVIO
    process.stdin.once("data", async () => {
      if (loginCompletato) return;
      loginCompletato = true;

      const storagePath = 'storage/facebook-login.json';
      await context.storageState({ path: storagePath });

      console.log(JSON.stringify({
        status: true,
        message: "Login completato manualmente (via INVIO).",
        storage_path: storagePath
      }));

      await browser.close();
      process.exit(0);
    });

    // Controllo automatico
    const maxWait = 90_000; // 90 secondi
    const pollInterval = 3000;
    const start = Date.now();

    while (Date.now() - start < maxWait && !loginCompletato) {
      try {
        const homeVisible = await page.locator('[aria-label="Home"]').first().isVisible({ timeout: 1000 });
        if (homeVisible) {
          loginCompletato = true;

          const storagePath = 'storage/facebook-login.json';
          await context.storageState({ path: storagePath });

          console.log(JSON.stringify({
            status: true,
            message: "Login rilevato automaticamente.",
            storage_path: storagePath
          }));

          await browser.close();
          process.exit(0);
        }
      } catch (_) {
        // Ignora se elemento non ancora visibile
      }

      await new Promise(resolve => setTimeout(resolve, pollInterval));
    }

    // Timeout
    if (!loginCompletato) {
      console.error(JSON.stringify({
        status: false,
        message: "Timeout: login non completato automaticamente e nessun INVIO ricevuto."
      }));
      await browser.close();
      process.exit(1);
    }

  } catch (error) {
    console.error(JSON.stringify({
      status: false,
      message: "Errore durante il login.",
      error: error.message
    }));
    await browser.close();
    process.exit(1);
  }
})();