<?php

// charsi:block slug=lunch version=1 schema=1 sha=612e9a1c21f8c07b

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Lunch extends Block
{
	public $name = 'Oferta lunchowa';
	public $description = 'Tygodniowa oferta lunchowa: dni z zupą i drugim daniem, cena zestawu i informacje dodatkowe';
	public $slug = 'lunch';
	public $category = 'formatting';
	public $icon = 'food';
	public $keywords = ['lunch'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$lunch = new FieldsBuilder('lunch');

		$lunch
			->setLocation('block', '==', 'acf/lunch')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_lunch', ['label' => ''])
				->addText('header', [
					'label' => 'Nagłówek',
				])
				->addText('date', [
					'label' => 'Zakres dat',
				])
				->addText('price', [
					'label' => 'Cena zestawu',
				])
				->addText('price_note', [
					'label' => 'Ceny oddzielne',
				])
				->addText('info', [
					'label' => 'Informacja dodatkowa',
				])
			->endGroup()

			/*--- DNI ---*/
			->addTab('Dni', ['placement' => 'top'])
			->addRepeater('r_lunch', [
				'label' => 'Dni',
				'layout' => 'block',
				'min' => 0,
				'max' => 7,
				'button_label' => 'Dodaj dzień',
			])
				->addText('day', [
					'label' => 'Dzień',
				])
				->addText('soup', [
					'label' => 'Zupa',
				])
				->addTextarea('dish', [
					'label' => 'Drugie danie',
					'rows' => 3,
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

		return $lunch;
	}

	public function with(): array
	{
		$fields = [
			'g_lunch' => get_field('g_lunch') ?: [],
			'r_lunch' => get_field('r_lunch') ?: [],

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'nomt' => (bool) get_field('nomt'),

			'background' => get_field('background') ?: 'none',

			// Numer dnia tygodnia (1 = poniedziałek … 7 = niedziela) w strefie czasowej WordPressa — karta o tej pozycji jest wyróżniona.
			'today' => (int) wp_date('N'),
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'nomt' => '!mt-0',
		]);

		return $fields;
	}
}
