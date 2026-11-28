<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\BackendProductTierPriceOrder\Plugin\Catalog\Model\ResourceModel\Product\Attribute\Backend;

use Magento\Catalog\Model\ResourceModel\Product\Attribute\Backend\Tierprice as TierpriceResource;
use Magento\Framework\DB\Select;
use Magento\Framework\DB\Sql\Expression;
use Magento\Framework\Exception\LocalizedException;

/**
 * Sorts the tier prices that the admin loads by quantity, customer group and website.
 *
 * Within a quantity, the prices for all customer groups come first, then the customer groups by name; within a
 * customer group, the prices for all websites come first, then the websites by name. The names are read by subqueries,
 * so the selected columns and the conditions of Magento's query stay as they are.
 */
class Tierprice
{
    /**
     * Adds the order to the query of the tier prices.
     *
     * @param TierpriceResource $subject
     * @param Select $result
     *
     * @return Select
     * @throws LocalizedException if the table of the tier prices is not defined
     */
    public function afterGetSelect(TierpriceResource $subject, Select $result): Select
    {
        // the connection of the query, the resource model declares that it may have none
        $connection = $result->getConnection();
        $mainTable = $subject->getMainTable();

        $customerGroupName = $connection->select()
            ->from($subject->getTable('customer_group'), ['customer_group_code'])
            ->where(
                sprintf(
                    'customer_group_id = %s',
                    $connection->quoteIdentifier($mainTable . '.customer_group_id')
                )
            );

        $websiteName = $connection->select()
            ->from($subject->getTable('store_website'), ['name'])
            ->where(sprintf('website_id = %s', $connection->quoteIdentifier($mainTable . '.website_id')));

        $result->order($mainTable . '.qty');
        $result->order($mainTable . '.all_groups DESC');
        $result->order(new Expression(sprintf('(%s)', $customerGroupName)));
        $result->order(
            new Expression(sprintf('%s = 0 DESC', $connection->quoteIdentifier($mainTable . '.website_id')))
        );
        $result->order(new Expression(sprintf('(%s)', $websiteName)));

        return $result;
    }
}
