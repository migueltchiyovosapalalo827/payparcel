import { expect, test } from '@playwright/test'

test('login, compra na loja, plano e primeira prestação paga', async ({ page }) => {
  await page.goto('/login')
  await page.getByTestId('login-email').fill('miguel@demo.test')
  await page.getByTestId('login-password').fill('password')
  await page.getByTestId('login-submit').click()

  await expect(page.getByTestId('dashboard-greeting')).toContainText('Miguel', { timeout: 15_000 })

  await page.goto('/shop')
  await page.getByTestId('product-teclado-mecanico').click()
  await expect(page.getByTestId('checkout-product')).toContainText('Teclado')

  await page.getByTestId('plan-4').click()
  await page.getByTestId('checkout-confirm').click()

  await expect(page).toHaveURL(/\/orders\//, { timeout: 20_000 })
  await expect(page.getByTestId('installment-1-status')).toContainText('Paga', { timeout: 15_000 })
})
