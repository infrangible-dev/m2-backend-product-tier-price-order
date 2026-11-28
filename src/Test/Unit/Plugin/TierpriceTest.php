<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\BackendProductTierPriceOrder\Test\Unit\Plugin;

use Infrangible\BackendProductTierPriceOrder\Plugin\Catalog\Model\ResourceModel\Product\Attribute\Backend\Tierprice;
use Magento\Catalog\Model\ResourceModel\Product\Attribute\Backend\Tierprice as TierpriceResource;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\TestCase;
use Stringable;

/**
 * Tests the order of the query of the tier prices.
 */
class TierpriceTest extends TestCase
{
    /** @var list<string> the parts of the order of the query */
    private array $orders = [];

    /**
     * Returns a subquery that prints its table, column and condition.
     *
     * @return Select
     */
    private function createSubquery(): Select
    {
        $parts = [];

        $subquery = $this->createStub(Select::class);
        $subquery->method('from')->willReturnCallback(
            function (string $table, array $columns) use ($subquery, &$parts): Select {
                $parts[] = sprintf('%s from %s', implode(', ', $columns), $table);

                return $subquery;
            }
        );
        $subquery->method('where')->willReturnCallback(
            function (string $condition) use ($subquery, &$parts): Select {
                $parts[] = 'where ' . $condition;

                return $subquery;
            }
        );
        $subquery->method('__toString')->willReturnCallback(
            function () use (&$parts): string {
                return implode(' ', $parts);
            }
        );

        return $subquery;
    }

    /**
     * Returns a connection that creates subqueries and quotes identifiers with backticks.
     *
     * @return AdapterInterface
     */
    private function createConnection(): AdapterInterface
    {
        $connection = $this->createStub(AdapterInterface::class);
        $connection->method('select')->willReturnCallback(fn(): Select => $this->createSubquery());
        $connection->method('quoteIdentifier')->willReturnCallback(
            fn(string $identifier): string => '`' . str_replace('.', '`.`', $identifier) . '`'
        );

        return $connection;
    }

    /**
     * Returns the resource model of the tier prices with the table prefix "pfx_".
     *
     * @return TierpriceResource
     */
    private function createResource(): TierpriceResource
    {
        $resource = $this->createStub(TierpriceResource::class);
        $resource->method('getMainTable')->willReturn('pfx_catalog_product_entity_tier_price');
        $resource->method('getTable')->willReturnCallback(fn(string $table): string => 'pfx_' . $table);

        return $resource;
    }

    /**
     * @throws LocalizedException
     */
    public function testOrderByQuantityCustomerGroupAndWebsite(): void
    {
        $select = $this->createStub(Select::class);
        $select->method('getConnection')->willReturn($this->createConnection());
        $select->method('order')->willReturnCallback(
            function (mixed $spec) use ($select): Select {
                $this->orders[] = is_scalar($spec) || $spec instanceof Stringable ? (string)$spec : '';

                return $select;
            }
        );

        $result = (new Tierprice())->afterGetSelect($this->createResource(), $select);

        $this->assertSame($select, $result);
        $this->assertSame(
            [
                'pfx_catalog_product_entity_tier_price.qty',
                'pfx_catalog_product_entity_tier_price.all_groups DESC',
                '(customer_group_code from pfx_customer_group where customer_group_id = ' .
                '`pfx_catalog_product_entity_tier_price`.`customer_group_id`)',
                '`pfx_catalog_product_entity_tier_price`.`website_id` = 0 DESC',
                '(name from pfx_store_website where website_id = `pfx_catalog_product_entity_tier_price`.`website_id`)'
            ],
            $this->orders
        );
    }
}
