<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Database;
use Magento\Store\Model\Store;

/**
 * Stores the short descriptions of options and option values.
 */
class ShortDescription
{
    /** @var string */
    public const FIELD_NAME = 'short_description';

    /** @var string */
    public const OPTION_TABLE_NAME = 'catalog_product_option_short_desc';

    /** @var string */
    public const VALUE_TABLE_NAME = 'catalog_product_option_type_short_desc';

    /**
     * @param Database $databaseHelper
     * @param Variables $variables
     */
    public function __construct(protected Database $databaseHelper, protected Variables $variables)
    {
    }

    /**
     * Saves the short description of an option.
     *
     * @param int $optionId
     * @param int $storeId
     * @param string $text
     *
     * @return void
     */
    public function saveOption(int $optionId, int $storeId, string $text): void
    {
        $this->save(self::OPTION_TABLE_NAME, 'option_id', $optionId, $storeId, $text);
    }

    /**
     * Saves the short description of an option value.
     *
     * @param int $valueId
     * @param int $storeId
     * @param string $text
     *
     * @return void
     */
    public function saveValue(int $valueId, int $storeId, string $text): void
    {
        $this->save(self::VALUE_TABLE_NAME, 'option_type_id', $valueId, $storeId, $text);
    }

    /**
     * Copies the texts of an option and its values to the copy of the option in a duplicated product.
     *
     * @param int $optionId
     * @param int $newOptionId
     *
     * @return void
     */
    public function duplicate(int $optionId, int $newOptionId): void
    {
        $this->copy(self::OPTION_TABLE_NAME, 'option_id', $optionId, $newOptionId);

        $valueIds = $this->getValueIds($optionId);
        $newValueIds = $this->getValueIds($newOptionId);

        // Magento copies the values one after another
        if (count($valueIds) === count($newValueIds)) {
            foreach ($valueIds as $key => $valueId) {
                $this->copy(self::VALUE_TABLE_NAME, 'option_type_id', $valueId, $newValueIds[$key]);
            }
        }
    }

    /**
     * Saves a text.
     *
     * Store views only keep a text that differs from the default one, so that they follow its later changes. An empty
     * text of a store view hides the default one.
     *
     * @param string $tableName
     * @param string $idFieldName
     * @param int $id
     * @param int $storeId
     * @param string $text
     *
     * @return void
     */
    private function save(string $tableName, string $idFieldName, int $id, int $storeId, string $text): void
    {
        $connection = $this->databaseHelper->getDefaultConnection();
        $tableName = $this->databaseHelper->getTableName($tableName);

        $defaultText = '';

        if ($storeId !== Store::DEFAULT_STORE_ID) {
            $select = $this->databaseHelper->select($tableName, [self::FIELD_NAME]);
            $select->where($idFieldName . ' = ?', $id);
            $select->where('store_id = ?', Store::DEFAULT_STORE_ID);

            $defaultText = $this->variables->stringValueOrDefault($this->databaseHelper->fetchOne($select));
        }

        if ($text === $defaultText) {
            $connection->delete($tableName, [$idFieldName . ' = ?' => $id, 'store_id = ?' => $storeId]);
        } else {
            $connection->insertOnDuplicate(
                $tableName,
                [$idFieldName => $id, 'store_id' => $storeId, self::FIELD_NAME => $text],
                [self::FIELD_NAME]
            );
        }
    }

    /**
     * Copies the texts of all store views.
     *
     * @param string $tableName
     * @param string $idFieldName
     * @param int $id
     * @param int $newId
     *
     * @return void
     */
    private function copy(string $tableName, string $idFieldName, int $id, int $newId): void
    {
        $tableName = $this->databaseHelper->getTableName($tableName);

        $select = $this->databaseHelper->select($tableName, ['store_id', self::FIELD_NAME]);
        $select->where($idFieldName . ' = ?', $id);

        foreach ($this->databaseHelper->fetchAll($select) as $row) {
            $this->databaseHelper->getDefaultConnection()->insertOnDuplicate(
                $tableName,
                [$idFieldName => $newId] + $row,
                [self::FIELD_NAME]
            );
        }
    }

    /**
     * Returns the IDs of the values of an option in the order in which they were created.
     *
     * @param int $optionId
     *
     * @return int[]
     */
    private function getValueIds(int $optionId): array
    {
        $select = $this->databaseHelper->select(
            $this->databaseHelper->getTableName('catalog_product_option_type_value'),
            ['option_type_id']
        );
        $select->where('option_id = ?', $optionId);
        $select->order('option_type_id');

        return array_map(
            fn(array $row): int => $this->variables->intValue($row['option_type_id']),
            array_values($this->databaseHelper->fetchAll($select))
        );
    }
}
