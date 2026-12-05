<?php

namespace App\Options;

use Log1x\AcfComposer\Options;
use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * Karta menu restauracji: zakładki (np. „Zupy”) → grupy z nagłówkiem (np. „Przystawki”) → dania z ceną.
 * Wyświetlana blokiem „Karta menu — zakładki” (acf/menu-tabs).
 */
class Omenu extends Options
{
	public $name = 'Karta menu';
	public $slug = 'omenu';
	public $title = 'Karta menu';
	public $position = 101;
	public $capability = 'edit_posts';
	public $redirect = false;

	public function fields(): FieldsBuilder
	{
		$omenu = new FieldsBuilder('omenu');

		$omenu
			->addGroup('g_omenu', ['label' => ''])
				->addImage('image', [
					'label' => 'Zdjęcie domyślne',
					'instructions' => 'Wyświetlane obok karty, gdy zakładka nie ma własnego zdjęcia.',
					'return_format' => 'array',
					'preview_size' => 'medium',
				])

				->addRepeater('r_tabs', [
					'label' => 'Zakładki',
					'layout' => 'block',
					'min' => 0,
					'max' => 20,
					'button_label' => 'Dodaj zakładkę',
					'collapsed' => 'tab',
				])
					->addText('tab', [
						'label' => 'Nazwa zakładki',
					])
					->addImage('image', [
						'label' => 'Zdjęcie zakładki (opcjonalnie)',
						'return_format' => 'array',
						'preview_size' => 'thumbnail',
					])

					->addRepeater('r_groups', [
						'label' => 'Kategorie dań',
						'layout' => 'block',
						'min' => 0,
						'max' => 20,
						'button_label' => 'Dodaj kategorię',
					])
						->addText('header', [
							'label' => 'Nagłówek kategorii',
						])
						->addRepeater('r_items', [
							'label' => 'Dania',
							'layout' => 'table',
							'min' => 0,
							'max' => 100,
							'button_label' => 'Dodaj danie',
						])
							->addText('name', [
								'label' => 'Nazwa dania',
							])
							->addText('price', [
								'label' => 'Cena',
							])
							->addText('text', [
								'label' => 'Opis (opcjonalnie)',
							])
						->endRepeater()
					->endRepeater()
				->endRepeater()
			->endGroup();

		return $omenu;
	}
}
