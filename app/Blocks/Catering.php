<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\Catering as CateringData;

class Catering extends Block
{
	public $name = 'Catering — konfigurator';
	public $description = 'Wybór pozycji cateringu z podsumowaniem i formularzem zapytania (CF7)';
	public $slug = 'catering';
	public $category = 'formatting';
	public $icon = 'carrot';
	public $keywords = ['catering', 'formularz', 'zamówienie'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => true,
		'customClassName' => true,
	];

	public function fields()
	{
		$catering = new FieldsBuilder('catering');

		$catering
			->setLocation('block', '==', 'acf/catering')
			/*--- FIELDS ---*/
			->addTab('Elementy', ['placement' => 'top'])
			->addGroup('g_catering_block', [
				'label' => '',
				'instructions' => 'Kategorie i pozycje edytujesz w menu „Catering”. Telefon, e-mail, godziny i adres pochodzą z Ustawień motywu → Sekcja Kontakt.',
			])
			->addText('header', [
				'label' => 'Nagłówek',
				'default_value' => 'Zapytanie o catering',
			])
			->addText('shortcode', [
				'label' => 'Formularz (shortcode)',
				'instructions' => 'Shortcode formularza Contact Form 7. Formularz musi zawierać pole [hidden catering-order]; w treści maila użyj [catering-summary].',
			])
			->endGroup()

			/*--- USTAWIENIA BLOKU ---*/
			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			]);

		return $catering;
	}

	public function with(): array
	{
		$block = get_field('g_catering_block') ?: [];
		$contact = get_field('contact_defaults', 'option') ?: [];

		return [
			'g_catering' => [
				'header' => ($block['header'] ?? '') ?: __('Zapytanie o catering', 'sage'),
				'shortcode' => $block['shortcode'] ?? '',
			],
			'categories' => CateringData::categories(),
			'contact' => $contact,
			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),
		];
	}
}
