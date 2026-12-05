<?php

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class MenuTabs extends Block
{
	public $name = 'Karta menu — zakładki';
	public $description = 'Pełna karta menu z zakładkami i zdjęciem. Treść edytujemy w „Karta menu” w panelu administratora.';
	public $slug = 'menu-tabs';
	public $category = 'formatting';
	public $icon = 'food';
	public $keywords = ['menu', 'karta', 'zakładki'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$menuTabs = new FieldsBuilder('menu_tabs');

		$menuTabs
			->setLocation('block', '==', 'acf/menu-tabs')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addMessage('Edycja', 'Zakładki, kategorie i dania edytujemy w menu panelu administratora „Karta menu”.')

			/*--- USTAWIENIA BLOKU ---*/
			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionBackgrounds::choices(),
				'default_value' => 'none',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $menuTabs;
	}

	public function with(): array
	{
		$menu = get_field('g_omenu', 'option') ?: [];
		$default = !empty($menu['image']['ID']) ? $menu['image'] : null;

		// Zakładki bez nazwy pomijamy; każda dostaje zdjęcie własne albo domyślne
		$tabs = array_values(array_filter((array) ($menu['r_tabs'] ?? []), fn ($tab) => !empty($tab['tab'])));
		$tabs = array_map(fn ($tab) => array_merge($tab, [
			'image' => !empty($tab['image']['ID']) ? $tab['image'] : $default,
			'r_groups' => array_values(array_filter((array) ($tab['r_groups'] ?? []))),
		]), $tabs);

		$fields = [
			'tabs' => $tabs,
			// Jedno zdjęcie dla wszystkich zakładek — bez przełączania obrazów w JS
			'sharedImage' => count(array_unique(array_map(fn ($tab) => $tab['image']['ID'] ?? 0, $tabs))) <= 1 ? ($tabs[0]['image'] ?? $default) : null,

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'nomt' => (bool) get_field('nomt'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'nomt' => '!mt-0',
		]);

		return $fields;
	}
}
