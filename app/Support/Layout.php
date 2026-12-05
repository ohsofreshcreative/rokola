<?php
// charsi:block slug=layout version=1 schema=1 sha=4c7a24d63166cbda

namespace App\Support;

/**
 * Dane nagłówka i stopki oraz wybór wariantu dla bieżącej strony (pole „layout_header” /
 * „layout_footer” strony; brak lub nieistniejący wariant = wariant domyślny).
 */
class Layout
{
	private static ?array $data = null;

	public const DEFAULTS = [
		'logo' => null,
		'logo_footer' => null,
		'cta' => null,
		'phone' => '',
		'email' => '',
		'address' => '',
		'copyright' => '',
		'r_socials' => [],
	];

	public static function data(): array
	{
		if (self::$data !== null) {
			return self::$data;
		}

		$options = function_exists('get_field') ? get_field('g_layout', 'option') : [];
		$layout = array_merge(self::DEFAULTS, is_array($options) ? array_filter($options, fn ($v) => $v !== null) : []);
		$menus = [];

		foreach (array_keys(get_registered_nav_menus()) as $location) {
			$menus[$location] = Menu::tree($location);
		}

		return self::$data = [
			'layout' => $layout,
			'menus' => $menus,
			'customLogo' => (int) get_theme_mod('custom_logo'),
			'siteName' => get_bloginfo('name', 'display'),
			'phoneHref' => $layout['phone'] ? 'tel:' . preg_replace('/[^0-9+]/', '', (string) $layout['phone']) : '',
			'headerView' => self::view('header'),
			'footerView' => self::view('footer'),
		];
	}

	/** Warianty z plików resources/views/sections/{part}-{nazwa}.blade.php. */
	public static function variants(string $part): array
	{
		$out = [];

		foreach (glob(get_theme_file_path("resources/views/sections/{$part}-*.blade.php")) ?: [] as $file) {
			$name = substr(basename($file, '.blade.php'), strlen($part) + 1);
			if (preg_match('/^[a-z][a-z0-9]*$/', $name)) {
				$out[] = $name;
			}
		}

		sort($out);

		return $out;
	}

	public static function view(string $part): string
	{
		$id = is_singular() ? (int) get_queried_object_id() : (is_home() ? (int) get_option('page_for_posts') : 0);
		$variant = $id ? (string) get_post_meta($id, "layout_{$part}", true) : '';

		return ($variant !== '' && in_array($variant, self::variants($part), true)) ? "sections.{$part}-{$variant}" : "sections.{$part}";
	}
}
