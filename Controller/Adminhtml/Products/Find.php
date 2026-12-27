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
 * Answers a page of the products a text finds in a store view:
 * `{"products": [{"id", "name", "sku", "price", "thumbnail", "enabled", "visible"}], "total", "page", "pageSize"}`
 *
 * The address names `text`, `page` from 1 and `storeId`, 0 for no store view.
 */
class Find extends Action implements HttpGetActionInterface
{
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
     * Read the search from the address and answer what it finds
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        return $this->endpoint->answer('catalog_picker.products.find', function (): array {
            $asked = $this->requests->params($this->getRequest());
            $page = $asked->number('page');
            if ($page < 1) {
                $asked->refuse('page', 'Pages are counted from 1.');
            }
            $found = $this->products->find($asked->text('text'), $asked->number('storeId'), $page);

            return [
                'products' => $this->json->products($found->getProducts()),
                'total' => $found->getTotal(),
                'page' => $found->getPage(),
                'pageSize' => $found->getPageSize(),
            ];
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
