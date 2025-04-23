import { chromium } from 'playwright';

const url = process.argv[2];

(async () => {
  try {
    const browser = await chromium.launch({ 
      headless: true,
      args: [
        '--disable-blink-features=AutomationControlled',
        '--no-sandbox',
        '--disable-dev-shm-usage'
      ]      
    });
    const context = await browser.newContext({
      storageState: './storage/facebook-login.json',
      userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
      viewport: { width: 1280, height: 800 },      
    });

    const page = await context.newPage();
    await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 15000 });
    await page.waitForTimeout(2000);

    const html = await page.content();

    const nonDisponibile = html.includes("Questo annuncio non è più disponibile") ||
                           html.includes("This ad is no longer available") ||
                           html.includes("Marketplace Item Not Found") ||
                           html.includes("Spiacenti, questo contenuto non è al momento disponibile");

    console.log(nonDisponibile ? "false" : "true");
    await browser.close();
  } catch (error) {
    console.error('Errore:', error.message);
  }
})();