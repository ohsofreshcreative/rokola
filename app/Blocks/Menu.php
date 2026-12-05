<?php

// charsi:block slug=menu version=1 schema=1 sha=0741c9e764d60948

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Menu extends Block
{
	public $name = 'Karta dań';
	public $description = 'Polecane dania z cenami, przyciskiem do pełnego menu i zdjęciem';
	public $slug = 'menu';
	public $category = 'formatting';
	public $icon = 'list-view';
	public $keywords = ['menu'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$menu = new FieldsBuilder('menu');

		$menu
			->setLocation('block', '==', 'acf/menu')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_menu', ['label' => ''])
				->addText('label', [
					'label' => 'Napis pionowy',
				])
				->addText('header', [
					'label' => 'Nagłówek',
				])
				->addLink('button', [
					'label' => 'Przycisk',
					'return_format' => 'array',
				])
				->addImage('image', [
					'label' => 'Zdjęcie',
					'return_format' => 'array',
					'preview_size' => 'thumbnail',
				])
			->endGroup()

			/*--- DANIA ---*/
			->addTab('Dania', ['placement' => 'top'])
			->addRepeater('r_menu', [
				'label' => 'Dania',
				'layout' => 'block',
				'min' => 0,
				'max' => 12,
				'button_label' => 'Dodaj danie',
			])
				->addText('name', [
					'label' => 'Nazwa dania',
				])
				->addText('price', [
					'label' => 'Cena',
				])
				->addText('text', [
					'label' => 'Dodatki / opis',
				])
			->endRepeater()

			/*--- USTAWIENIA BLOKU ---*/
			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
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
				'default_value' => 'section-dark',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $menu;
	}

	public function with(): array
	{
		$fields = [
			'g_menu' => get_field('g_menu') ?: [],
			'r_menu' => get_field('r_menu') ?: [],

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'flip' => (bool) get_field('flip'),
			'nomt' => (bool) get_field('nomt'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'nomt' => '!mt-0',
		]);

		return $fields;
	}
}
