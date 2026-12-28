<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Test\Unit\Block\Product\View\Options;

use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionDescription\Block\Product\View\Options\Description;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Helper\Output;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\View\Element\Template\Context;
use PHPUnit\Framework\TestCase;

/**
 * Tests the texts for the product page.
 */
class DescriptionTest extends TestCase
{
    /**
     * Only options and values with a text are passed on.
     *
     * @return void
     */
    public function testGetOptionsConfig(): void
    {
        $product = $this->createStub(Product::class);
        $product->method('getOptions')->willReturn([
            $this->createOption(1, 'Option', [3 => $this->createValue('Value'), 4 => $this->createValue(null)]),
            $this->createOption(2, null, [5 => $this->createValue('0')]),
            $this->createOption(6, '', null)
        ]);

        $this->assertSame(
            '{"1":{"description":"Option","values":{"3":"Value"}},"2":{"values":{"5":"0"}}}',
            $this->createBlock($product)->getOptionsConfig()
        );
    }

    /**
     * The script always gets an object.
     *
     * @return void
     */
    public function testGetOptionsConfigWithoutProduct(): void
    {
        $this->assertSame('{}', $this->createBlock(null)->getOptionsConfig());
    }

    /**
     * The text of the editor is processed by Magento.
     *
     * @return void
     */
    public function testGetOptionsDescription(): void
    {
        $product = $this->createStub(Product::class);
        $product->method('getData')->willReturn('text');

        $this->assertSame('processed text', $this->createBlock($product)->getOptionsDescription());
        $this->assertSame('', $this->createBlock($this->createStub(Product::class))->getOptionsDescription());
        $this->assertSame('', $this->createBlock(null)->getOptionsDescription());
    }

    /**
     * Creates the tested block.
     *
     * @param Product|null $product
     *
     * @return Description
     */
    private function createBlock(?Product $product): Description
    {
        $registryHelper = $this->createStub(Registry::class);
        $registryHelper->method('registry')->willReturn($product);

        $outputHelper = $this->createStub(Output::class);
        $outputHelper->method('productAttribute')->willReturnCallback(
            static fn(Product $product, string $text): string => 'processed ' . $text
        );

        $variables = new Variables();

        return new Description(
            $this->createStub(Context::class),
            $registryHelper,
            new Json($variables),
            $variables,
            $outputHelper,
            ['jsonHelper' => null, 'directoryHelper' => null]
        );
    }

    /**
     * Creates an option.
     *
     * @param int $id
     * @param string|null $text
     * @param Value[]|null $values
     *
     * @return Option
     */
    private function createOption(int $id, ?string $text, ?array $values): Option
    {
        $option = $this->createStub(Option::class);
        $option->method('getOptionId')->willReturn($id);
        $option->method('getData')->willReturn($text);
        $option->method('getValues')->willReturn($values);

        return $option;
    }

    /**
     * Creates an option value.
     *
     * @param string|null $text
     *
     * @return Value
     */
    private function createValue(?string $text): Value
    {
        $value = $this->createStub(Value::class);
        $value->method('getData')->willReturn($text);

        return $value;
    }
}
