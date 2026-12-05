<?php

/*--- CPT - Uroczystości ---*/
// Klucz `offer` zostaje (używa go blok Slider i pola OfferFields) — zmienione są etykiety i adresy.

add_action('init', function () {
	register_post_type('offer', [
		'label'         => 'Uroczystości',
		'labels'        => [
			'name'               => 'Uroczystości',
			'singular_name'      => 'Uroczystość',
			'menu_name'          => 'Uroczystości',
			'all_items'          => 'Wszystkie uroczystości',
			'add_new'            => 'Dodaj nową',
			'add_new_item'       => 'Dodaj nową uroczystość',
			'edit_item'          => 'Edytuj uroczystość',
			'new_item'           => 'Nowa uroczystość',
			'view_item'          => 'Zobacz uroczystość',
			'view_items'         => 'Zobacz uroczystości',
			'search_items'       => 'Szukaj uroczystości',
			'not_found'          => 'Nie znaleziono uroczystości',
			'not_found_in_trash' => 'Brak uroczystości w koszu',
			'parent_item_colon'  => 'Uroczystość nadrzędna:',
		],
		'public'        => true,
		'hierarchical'  => true,
		// Archiwum pod /uroczystosci/ (szablon archive-offer.blade.php — lista z Figmy 83406:21111)
		'has_archive'   => 'uroczystosci',
		'menu_icon'     => 'dashicons-calendar-alt',
		'menu_position' => 20,
		'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
		'show_in_rest'  => true,
		'rewrite'       => ['slug' => 'uroczystosci', 'with_front' => false],
	]);
});

add_action('init', function () {
	register_taxonomy('offer_category', ['offer'], [
		'label'        => 'Kategorie uroczystości',
		'labels'       => [
			'name'              => 'Kategorie uroczystości',
			'singular_name'     => 'Kategoria uroczystości',
			'search_items'      => 'Szukaj kategorii',
			'all_items'         => 'Wszystkie kategorie',
			'parent_item'       => 'Kategoria nadrzędna',
			'parent_item_colon' => 'Kategoria nadrzędna:',
			'edit_item'         => 'Edytuj kategorię',
			'update_item'       => 'Aktualizuj kategorię',
			'add_new_item'      => 'Dodaj nową kategorię',
			'new_item_name'     => 'Nazwa nowej kategorii',
			'menu_name'         => 'Kategorie',
		],
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
		'rewrite'      => ['slug' => 'kategoria-uroczystosci', 'with_front' => false],
	]);
});

// Dodaj kolumnę "Kategoria" na liście uroczystości w adminie
add_filter('manage_offer_posts_columns', function ($columns) {
	return [
		'cb'             => $columns['cb'],
		'title'          => $columns['title'],
		'offer_category' => 'Kategoria',
		'date'           => $columns['date'],
	];
});

add_action('manage_offer_posts_custom_column', function ($column, $post_id) {
	if ($column === 'offer_category') {
		$terms = get_the_terms($post_id, 'offer_category');
		if (!empty($terms) && !is_wp_error($terms)) {
			$links = array_map(function ($term) {
				$url = add_query_arg([
					'post_type'      => 'offer',
					'offer_category' => $term->slug,
				], admin_url('edit.php'));
				return '<a href="' . esc_url($url) . '">' . esc_html($term->name) . '</a>';
			}, $terms);
			echo implode(', ', $links);
		} else {
			echo '—';
		}
	}
}, 10, 2);
