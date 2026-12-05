<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class OfferFields extends Field
{
	public function fields(): array
	{
		$offer = new FieldsBuilder('offer_fields', [
			'title'    => 'Ustawienia oferty',
			'style'    => 'seamless',
			'position' => 'side',
		]);

		$offer
			->setLocation('post_type', '==', 'offer')
			->addImage('offer_icon', [
				'label'         => 'Ikona',
				'instructions'  => 'Dodaj ikonę (SVG, PNG) wyświetlaną nad tytułem oferty.',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
				'allow_null'    => 1,
			]);

		/*
		 * Sekcje widoku pojedynczej uroczystości (resources/views/partials/content-single-offer.blade.php, Figma 83406:21212).
		 * Tytuł i zdjęcie nagłówka pochodzą z tytułu wpisu i obrazka wyróżniającego. Puste sekcje nie są wyświetlane.
		 * Rezerwację i formularz kontaktowy dodaje się blokami (CTA, Kontakt) w treści wpisu — wyświetlane pod sekcjami.
		 */
		$content = new FieldsBuilder('offer_content', [
			'title'      => 'Sekcje uroczystości',
			'position'   => 'normal',
			'menu_order' => 0,
		]);

		$content
			->setLocation('post_type', '==', 'offer')

			/*--- NAGŁÓWEK ---*/
			->addTab('Nagłówek', ['placement' => 'top'])
			->addGroup('g_offer_hero', [
				'label' => '',
				'instructions' => 'Zdjęcie w tle pochodzi z obrazka wyróżniającego.',
			])
				->addText('title', [
					'label' => 'Tytuł',
					'instructions' => 'Gdy pusty, wyświetlany jest tytuł wpisu.',
				])
				->addTextarea('text', [
					'label' => 'Opis pod tytułem',
					'instructions' => 'Gdy pusty, wyświetlana jest zajawka wpisu.',
					'rows' => 3,
					'new_lines' => '',
				])
				->addLink('button', [
					'label' => 'Przycisk',
					'return_format' => 'array',
				])
			->endGroup()

			/*--- WSTĘP ---*/
			->addTab('Wstęp', ['placement' => 'top'])
			->addGroup('g_offer_intro', ['label' => ''])
				->addText('label', [
					'label' => 'Pionowy napis przy zdjęciu',
					'instructions' => 'Gdy pusty, wyświetlany jest tytuł wpisu.',
				])
				->addImage('image', [
					'label' => 'Zdjęcie główne',
					'return_format' => 'array',
					'preview_size' => 'medium',
				])
				->addText('header', ['label' => 'Nagłówek'])
				->addWysiwyg('text', [
					'label' => 'Treść',
					'tabs' => 'all',
					'toolbar' => 'basic',
					'media_upload' => false,
				])
				->addImage('image2', [
					'label' => 'Zdjęcie pod treścią',
					'return_format' => 'array',
					'preview_size' => 'medium',
				])
			->endGroup()

			/*--- DLACZEGO WARTO ---*/
			->addTab('Dlaczego warto', ['placement' => 'top'])
			->addGroup('g_offer_values', ['label' => ''])
				->addText('header', ['label' => 'Nagłówek'])
				->addRepeater('r_values', [
					'label' => 'Wyróżniki',
					'instructions' => 'Kliknięcie wyróżnika pokazuje przypisane mu zdjęcia i podpis.',
					'layout' => 'block',
					'min' => 0,
					'max' => 8,
					'button_label' => 'Dodaj wyróżnik',
					'collapsed' => 'title',
				])
					->addText('title', ['label' => 'Nazwa'])
					->addImage('image', [
						'label' => 'Zdjęcie główne',
						'return_format' => 'array',
						'preview_size' => 'thumbnail',
					])
					->addImage('image2', [
						'label' => 'Zdjęcie nakładane (opcjonalnie)',
						'return_format' => 'array',
						'preview_size' => 'thumbnail',
					])
					->addText('caption', ['label' => 'Podpis'])
				->endRepeater()
			->endGroup()

			/*--- ORGANIZACJA ---*/
			->addTab('Organizacja', ['placement' => 'top'])
			->addGroup('g_offer_process', ['label' => ''])
				->addText('header', ['label' => 'Nagłówek'])
				->addRepeater('r_steps', [
					'label' => 'Kroki',
					'instructions' => 'Numeracja kroków jest automatyczna.',
					'layout' => 'table',
					'min' => 0,
					'max' => 6,
					'button_label' => 'Dodaj krok',
				])
					->addText('title', ['label' => 'Tytuł'])
					->addTextarea('text', [
						'label' => 'Opis',
						'rows' => 3,
						'new_lines' => '',
					])
				->endRepeater()
			->endGroup()

			/*--- GALERIA ---*/
			->addTab('Galeria', ['placement' => 'top'])
			->addGroup('g_offer_gallery', ['label' => ''])
				->addText('header', ['label' => 'Nagłówek'])
				->addGallery('gallery', [
					'label' => 'Zdjęcia',
					'instructions' => 'Kolaż na 5 zdjęć, w kolejności: duże poziome, dwa pionowe, szerokie poziome, wysokie pionowe.',
					'return_format' => 'array',
					'preview_size' => 'medium',
					'library' => 'all',
					'min' => 0,
					'max' => 5,
				])
			->endGroup();

		/*
		 * Kategoria uroczystości (taxonomy-offer_category.blade.php): zdjęcie w tle nagłówka (widok bloku Banner, gradient czerwony).
		 */
		$category = new FieldsBuilder('offer_category_fields', [
			'title' => 'Ustawienia kategorii',
			'style' => 'seamless',
		]);

		$category
			->setLocation('taxonomy', '==', 'offer_category')
			->addImage('offer_category_image', [
				'label'         => 'Zdjęcie w nagłówku',
				'instructions'  => 'Zdjęcie w tle sekcji z tytułem kategorii. Gdy puste, wyświetlane jest ciemnoczerwone tło.',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'allow_null'    => 1,
			]);

		return [$offer, $content, $category];
	}
}
