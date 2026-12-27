<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Data;

use Hryvinskyi\CatalogPicker\Api\Data\CategoryInterface;

/**
 * Holds what is shown of a category, whose name is the last one on the way down to it
 */
class Category implements CategoryInterface
{
    /**
     * @param int $id
     * @param non-empty-list<string> $path
     * @param bool $enabled
     * @param int|null $parentId
     */
    public function __construct(
        private readonly int $id,
        private readonly array $path,
        private readonly bool $enabled,
        private readonly ?int $parentId = null
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @inheritDoc
     */
    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    /**
     * @inheritDoc
     */
    public function getName(): string
    {
        return $this->path[array_key_last($this->path)];
    }

    /**
     * @inheritDoc
     */
    public function getPath(): array
    {
        return $this->path;
    }

    /**
     * @inheritDoc
     */
    public function isEnabled(): bool
    {
        return $this->enabled;
    }
}
