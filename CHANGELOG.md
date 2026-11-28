# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0 and `magento/module-catalog`; `infrangible/m2-core`, which version 1.x used
  without requiring it, is no longer used.
- The tier prices no longer contain the fields `customer_group_name` and `website_name`, which the joins of version
  1.x added; nothing in Magento or the Infrangible modules reads them.
- The plugin has no constructor arguments anymore.

### Fixed

- In installations with a table prefix, the query of the tier prices failed ("Unknown column
  'catalog_product_entity_tier_price.website_id'"): the joins and conditions named the table without the prefix. The
  plugin now uses the table names of Magento's resource model.
- Tier prices for all customer groups were sorted as if they belonged to the customer group "NOT LOGGED IN", between
  the other customer groups; they now come first for their quantity, like "ALL GROUPS" in the customer group list.
  Tier prices for all websites came first only because the admin website is named "Admin"; they now come first
  regardless of the names of the websites.

### Changed

- The customer group and website names are read by subqueries in the order of the query instead of joins, so the
  conditions of Magento's query are no longer rewritten.
- The module is loaded after the modules it uses.
- Checks with PHPStan level 9, the Magento coding standard and unit tests on every push.

### Added

- Unit tests.
- README with the order and the requirements.
