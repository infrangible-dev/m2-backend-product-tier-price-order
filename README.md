# Infrangible Backend Product Tier Price Order

Sorts the tier prices of a product in the admin, so that long lists of tier prices stay easy to read and check.

## Behavior

The tier prices that the admin loads, for example in "Advanced Pricing" of the product form, are sorted by:

1. quantity,
2. customer group: "ALL GROUPS" first, then the customer groups by name,
3. website: "All Websites" first, then the websites by name.

Magento itself only sorts tier prices by quantity. The storefront and the stored prices are not changed. There are no
settings.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-backend-product-tier-price-order
bin/magento module:enable Infrangible_BackendProductTierPriceOrder
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Backend Product Tier Price Order is licensed under the MIT License - see the LICENSE file for details.
