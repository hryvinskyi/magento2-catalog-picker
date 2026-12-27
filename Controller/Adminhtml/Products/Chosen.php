<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Controller\Adminhtml\Products;

use Hryvinskyi\AdminUi\Api\Endpoint\EndpointInterface;
use Hryvinskyi\AdminUi\Api\Endpoint\RequestReaderInterface;
use Hryvinskyi\CatalogPicker\Api\ProductsInterface;
use Hryvinskyi\CatalogPicker\Model\Admin\WindowAccess;
use Hryvinskyi\CatalogPicker\Model\Admin\WindowJson;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;

/**
 * Answers the products of an earlier choice in its order, without those that are gone:
 * `{"products": [{"id", "name", "sku", "price", "thumbnail", "enabled", "visible"}]}`
 *
 * The address names `ids`, joined with commas, and `storeId`, 0 for no store view.
 */
class Chosen extends Action implements HttpGetActionInterface
{
    private const IDS = '/^\d+(,\d+)*$/D';

    /**
     * @param Context $context
     * @param WindowAccess $access
     * @param EndpointInterface $endpoint
     * @param RequestReaderInterface $requests
     * @param ProductsInterface $products
     * @param WindowJson $json
     */
    public function __construct(
        Context $context,
        private readonly WindowAccess $access,
        private readonly EndpointInterface $endpoint,
        private readonly RequestReaderInterface $requests,
        private readonly ProductsInterface $products,
        private readonly WindowJson $json
    ) {
        parent::__construct($context);
    }

    /**
     * Read the choice from the address and answer its products
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        return $this->endpoint->answer('catalog_picker.products.chosen', function (): array {
            $asked = $this->requests->params($this->getRequest());
            $ids = $asked->text('ids');
            if (preg_match(self::IDS, $ids) !== 1) {
                $asked->refuse('ids', 'IDs are whole numbers joined with commas.');
            }
            $chosen = $this->products->chosen(array_map('intval', explode(',', $ids)), $asked->number('storeId'));

            return ['products' => $this->json->products($chosen)];
        });
    }

    /**
     * @inheritDoc
     */
    protected function _isAllowed(): bool
    {
        return $this->access->mayChooseProducts();
    }
}
