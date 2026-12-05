<?php
// charsi:block slug=layout version=1 schema=1 sha=33da207e78866cd2

namespace App\Support;

/**
 * Drzewo menu z lokalizacji motywu (dwa poziomy) z aktywnymi pozycjami — dane z WordPressa.
 */
class Menu
{
	/** @var array<string, array> */
	private static array $cache = [];

	public static function tree(string $location): array
	{
		if (isset(self::$cache[$location])) {
			return self::$cache[$location];
		}

		$locations = get_nav_menu_locations();
		$items = empty($locations[$location]) ? [] : wp_get_nav_menu_items($locations[$location], ['update_post_term_cache' => false]);

		if (! $items) {
			return self::$cache[$location] = [];
		}

		if (function_exists('_wp_menu_item_classes_by_context')) {
			_wp_menu_item_classes_by_context($items);
		}

		$nodes = [];
		$top = [];

		foreach ($items as $item) {
			$nodes[$item->ID] = [
				'id' => (int) $item->ID,
				'title' => (string) $item->title,
				'url' => (string) $item->url,
				'target' => (string) $item->target,
				'current' => (bool) $item->current,
				'active' => (bool) ($item->current || $item->current_item_ancestor || $item->current_item_parent),
				'children' => [],
			];
			$top[$item->ID] = (int) $item->menu_item_parent;
		}

		// Głębsze poziomy trafiają pod pozycję najwyższego poziomu (nawigacja ma dwa poziomy).
		$root = function (int $id) use ($top): int {
			$guard = 0;
			while (! empty($top[$id]) && isset($top[$top[$id]]) && $guard++ < 20) {
				$id = $top[$id];
			}

			return $id;
		};

		$tree = [];

		foreach ($nodes as $id => $node) {
			if (empty($top[$id]) || ! isset($nodes[$top[$id]])) {
				$tree[$id] = $node;
			}
		}

		foreach ($nodes as $id => $node) {
			if (! isset($tree[$id])) {
				$parent = $root($id);
				if (isset($tree[$parent])) {
					$tree[$parent]['children'][] = $node;
					$tree[$parent]['active'] = $tree[$parent]['active'] || $node['active'];
				}
			}
		}

		return self::$cache[$location] = array_values($tree);
	}
}
