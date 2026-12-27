<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Controller\Adminhtml\Categories;

use Hryvinskyi\AdminUi\Api\Endpoint\EndpointInterface;
use Hryvinskyi\AdminUi\Api\Endpoint\RequestReaderInterface;
use Hryvinskyi\CatalogPicker\Api\CategoriesInterface;
use Hryvinskyi\CatalogPicker\Model\Admin\WindowAccess;
use Hryvinskyi\CatalogPicker\Model\Admin\WindowJson;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;

/**
 * Answers the categories of a store view in the order of the tree:
 * `{"categories": [{"id", "parentId", "path", "enabled"}]}`
 *
 * The address names `storeId`, 0 for the categories below every root.
 */
class Tree extends Action implements HttpGetActionInterface
{
    /**
     * @param Context $context
     * @param WindowAccess $access
     * @param EndpointInterface $endpoint
     * @param RequestReaderInterface $requests
     * @param CategoriesInterface $categories
     * @param WindowJson $json
     */
    public function __construct(
        Context $context,
        private readonly WindowAccess $access,
        private readonly EndpointInterface $endpoint,
        private readonly RequestReaderInterface $requests,
        private readonly CategoriesInterface $categories,
        private readonly WindowJson $json
    ) {
        parent::__construct($context);
    }

    /**
     * Read the store view from the address and answer its categories
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        return $this->endpoint->answer('catalog_picker.categories.tree', function (): array {
            $storeId = $this->requests->params($this->getRequest())->number('storeId');

            return ['categories' => $this->json->categories($this->categories->tree($storeId))];
        });
    }

    /**
     * @inheritDoc
     */
    protected function _isAllowed(): bool
    {
        return $this->access->mayChooseCategories();
    }
}
