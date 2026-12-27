<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Model\Category;

/**
 * Puts stored categories in the order a person reads a tree in: each is followed by those below it, and siblings stand
 * by position, then by ID
 *
 * A category that no root leads to is left out: nobody can reach it in the shop either.
 *
 * @phpstan-import-type CategoryRow from CategoryRowsInterface
 * @phpstan-type TreeCategory array{id: int, parentId: int|null, path: non-empty-list<string>, enabled: bool}
 */
class Tree
{
    private const SEPARATOR = '/';

    /** How many IDs the path of a root category has: that of the top of all categories, and its own */
    private const ROOT_DEPTH = 2;

    /**
     * Get the categories below one root, or below every root when none is named
     *
     * Below several roots the way down to each category begins with the name of its root, which alone tells two
     * categories of the same name apart.
     *
     * @param array<int,CategoryRow> $rows
     * @param int|null $rootId
     * @return list<TreeCategory>
     */
    public function below(array $rows, ?int $rootId): array
    {
        $below = $this->siblingsByParent($rows);
        $roots = $rootId === null ? $this->rootsOf($rows) : [$rootId];
        $ordered = [];
        foreach ($roots as $root) {
            $way = count($roots) > 1 ? [$rows[$root]['name']] : [];
            foreach ($below[$root] ?? [] as $id) {
                array_push($ordered, ...$this->branch($id, null, $way, $rows, $below));
            }
        }

        return $ordered;
    }

    /**
     * Get a category and everything below it
     *
     * @param int $id
     * @param int|null $parentId
     * @param list<string> $way The names above the category
     * @param array<int,CategoryRow> $rows
     * @param array<int,list<int>> $below
     * @return list<TreeCategory>
     */
    private function branch(int $id, ?int $parentId, array $way, array $rows, array $below): array
    {
        $path = [...$way, $rows[$id]['name']];
        $branch = [['id' => $id, 'parentId' => $parentId, 'path' => $path, 'enabled' => $rows[$id]['enabled']]];
        foreach ($below[$id] ?? [] as $child) {
            array_push($branch, ...$this->branch($child, $id, $path, $rows, $below));
        }

        return $branch;
    }

    /**
     * Get the IDs of the root categories in their order
     *
     * @param array<int,CategoryRow> $rows
     * @return list<int>
     */
    private function rootsOf(array $rows): array
    {
        return $this->inOrder(array_filter(
            $rows,
            static fn (array $row): bool => count(explode(self::SEPARATOR, $row['path'])) === self::ROOT_DEPTH
        ));
    }

    /**
     * Get the IDs of the categories below each category, in their order
     *
     * @param array<int,CategoryRow> $rows
     * @return array<int,list<int>>
     */
    private function siblingsByParent(array $rows): array
    {
        $siblings = [];
        foreach ($rows as $id => $row) {
            $ids = explode(self::SEPARATOR, $row['path']);
            $siblings[(int)($ids[count($ids) - 2] ?? 0)][$id] = $row;
        }

        return array_map($this->inOrder(...), $siblings);
    }

    /**
     * Get the IDs of categories by their position, then by ID
     *
     * @param array<int,CategoryRow> $rows
     * @return list<int>
     */
    private function inOrder(array $rows): array
    {
        $ids = array_keys($rows);
        usort($ids, static fn (int $one, int $other): int =>
            [$rows[$one]['position'], $one] <=> [$rows[$other]['position'], $other]);

        return $ids;
    }
}
