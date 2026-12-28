<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionDescription\Model\ShortDescription;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value\Collection as ValueCollection;
use Magento\Store\Model\Store;

/**
 * Adds the short descriptions to collections of options and option values.
 */
class Data
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Adds the short descriptions for the store view to a collection of options.
     *
     * @param Collection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addShortDescriptionToResult(Collection $collection, int|string $storeId): void
    {
        $this->addToResult($collection, ShortDescription::OPTION_TABLE_NAME, 'option_id', $storeId);
    }

    /**
     * Adds the short descriptions for the store view to a collection of option values.
     *
     * @param ValueCollection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addValueShortDescriptionToResult(ValueCollection $collection, int|string $storeId): void
    {
        $this->addToResult($collection, ShortDescription::VALUE_TABLE_NAME, 'option_type_id', $storeId);
    }

    /**
     * Joins the texts of the store view and the default ones.
     *
     * @param Collection|ValueCollection $collection
     * @param string $tableName
     * @param string $idFieldName
     * @param int|string $storeId
     *
     * @return void
     */
    private function addToResult(
        Collection|ValueCollection $collection,
        string $tableName,
        string $idFieldName,
        int|string $storeId
    ): void {
        if ($collection->isLoaded() || $collection->hasFlag(ShortDescription::FIELD_NAME)) {
            return;
        }

        $select = $collection->getSelect();
        $tables = ['default' => Store::DEFAULT_STORE_ID, 'store' => $this->variables->intValue($storeId)];

        foreach ($tables as $prefix => $tableStoreId) {
            $alias = $prefix . '_short_desc';

            $select->joinLeft(
                [$alias => $collection->getTable($tableName)],
                sprintf(
                    '%s.%s = main_table.%s AND %s.store_id = %d',
                    $alias,
                    $idFieldName,
                    $idFieldName,
                    $alias,
                    $tableStoreId
                ),
                [$prefix . '_short_description' => ShortDescription::FIELD_NAME]
            );
        }

        $select->columns([
            ShortDescription::FIELD_NAME => $collection->getConnection()->getIfNullSql(
                'store_short_desc.' . ShortDescription::FIELD_NAME,
                'default_short_desc.' . ShortDescription::FIELD_NAME
            )
        ]);

        $collection->setFlag(ShortDescription::FIELD_NAME, true);
    }
}
