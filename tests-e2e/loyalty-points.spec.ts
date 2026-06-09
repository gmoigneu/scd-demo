import { test, expect } from '@shopware-ag/acceptance-test-suite';

// Validation evidence: an e2e test against the Bet's SIGNAL, recorded as proof.
// Uses the official Shopware Acceptance Test Suite (Playwright). Failed/passed,
// a video is attached to the PR — no video, no review.
//
//   npm install @shopware-ag/acceptance-test-suite
//   npx playwright test
test('loyalty points accrue on order, visible on the dashboard', async ({
  ShopCustomer,
  StorefrontHome,
  TestDataService,
}) => {
  const product = await TestDataService.createBasicProduct({ price: 50 });

  await ShopCustomer.goesTo(StorefrontHome.url());
  await ShopCustomer.addsProductToCart(product);
  await ShopCustomer.completesCheckout();

  // The Bet's signal: points appear, accrued from launch on order-placed only.
  await expect(ShopCustomer.page.getByTestId('loyalty-points-balance')).toHaveText('50');
});
