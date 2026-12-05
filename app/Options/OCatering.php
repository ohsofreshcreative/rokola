<?php

namespace App\Options;

use Log1x\AcfComposer\Options;
use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * Oferta cateringu: kategorie (np. „Przystawki”) → pozycje z ceną za porcję / kg.
 * Wyświetlana blokiem „Catering — konfigurator” (acf/catering); te same dane przelicza mail CF7 (App\Support\Catering).
 */
class OCatering extends Options
{
	public $name = 'Catering';
	public $slug = 'ocatering';
	public $title = 'Catering';
	public $position = 101;
	public $capability = 'edit_posts';
	public $redirect = false;

	public function fields(): FieldsBuilder
	{
		$catering = new FieldsBuilder('ocatering');

		$catering
			->addGroup('g_catering', ['label' => ''])
				->addText('info', [
					'label' => 'Informacja w kategoriach',
					'instructions' => 'Wyświetlana na górze każdej rozwiniętej kategorii, chyba że kategoria ma własną.',
					'default_value' => 'Minimalna ilość zamówienia danej pozycji to 5 porcji lub 1kg',
				])

				->addRepeater('r_categories', [
					'label' => 'Kategorie',
					'layout' => 'block',
					'min' => 0,
					'max' => 30,
					'button_label' => 'Dodaj kategorię',
					'collapsed' => 'name',
				])
					->addText('name', [
						'label' => 'Nazwa kategorii',
					])
					->addText('info', [
						'label' => 'Własna informacja (opcjonalnie)',
					])
					->addRepeater('r_items', [
						'label' => 'Pozycje',
						'layout' => 'table',
						'min' => 0,
						'max' => 100,
						'button_label' => 'Dodaj pozycję',
					])
						->addText('name', [
							'label' => 'Nazwa',
						])
						->addNumber('price', [
							'label' => 'Cena (zł)',
							'min' => 0,
							'step' => 0.01,
						])
						->addSelect('unit', [
							'label' => 'Za',
							'choices' => [
								'porcja' => 'porcję',
								'kg' => 'kg',
								'szt.' => 'sztukę',
							],
							'default_value' => 'porcja',
							'ui' => 0,
							'allow_null' => 0,
						])
						->addNumber('min', [
							'label' => 'Minimalna ilość',
							'instructions' => 'Puste: 5 dla porcji, 1 dla kg i sztuk.',
							'min' => 1,
							'step' => 1,
						])
					->endRepeater()
				->endRepeater()
			->endGroup();

		return $catering;
	}
}
