import asyncio
from pathlib import Path
from playwright.async_api import async_playwright

BASE = 'http://127.0.0.1:8000'
OUT = Path('docs/screenshots')
OUT.mkdir(parents=True, exist_ok=True)

async def main():
    async with async_playwright() as p:
        browser = await p.chromium.launch(headless=True)
        page = await browser.new_page(viewport={'width': 1440, 'height': 900}, device_scale_factor=1)
        await page.goto(BASE, wait_until='networkidle')
        await page.screenshot(path=str(OUT/'homepage.png'), full_page=True)
        await page.goto(BASE + '/lowongan', wait_until='networkidle')
        await page.screenshot(path=str(OUT/'halaman-lowongan-jobnex.png'), full_page=True)
        for role, email, filename in [
            ('admin', 'admin@jobnex.test', 'dashboard-admin.png'),
            ('hrd', 'hrd@jobnex.test', 'dashboard-hrd.png'),
            ('pelamar', 'pelamar@jobnex.test', 'dashboard-pelamar.png'),
        ]:
            await page.context.clear_cookies()
            await page.goto(BASE + '/login', wait_until='networkidle')
            await page.locator('input[name="email"]').fill(email)
            await page.locator('input[name="password"]').fill('password')
            await page.locator('form[action*="login"] button:not([type="button"])').click()
            await page.wait_for_load_state('networkidle')
            await page.screenshot(path=str(OUT/filename), full_page=True)
        await browser.close()

asyncio.run(main())
