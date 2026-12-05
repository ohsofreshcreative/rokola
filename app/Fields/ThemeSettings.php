<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class ThemeSettings extends Field
{
	public function fields(): array
	{
		$theme = new FieldsBuilder('theme_settings');

		$theme
			->setLocation('options_page', '==', 'theme-settings')
			->addTab('Logo', ['placement' => 'top'])
			->addImage('logo', [
				'label' => 'Logo',
				'return_format' => 'array',
				'preview_size' => 'medium',
				'library' => 'all',
			])
			->addImage('logo_footer', [
				'label' => 'Logo Stopka',
				'return_format' => 'array', 
				'preview_size' => 'medium',
				'library' => 'all',
			])

			->addTab('Dane kontaktowe (Stopka)', ['placement' => 'top'])
			->addGroup('footer_contact', ['label' => 'Dane w pierwszej kolumnie stopki'])

			->addWysiwyg('address', [
				'label' => 'Adres / Dane firmy',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addText('phone', [
				'label' => 'Numer telefonu',
			])
			->addText('email', [
				'label' => 'Adres E-mail',
			])
			->endGroup()

			->addTab('Sekcja Kontakt', ['placement' => 'top'])
			->addGroup('contact_defaults', [
				'label' => 'Domyślne dane bloku „Kontakt”',
				'instructions' => 'Używane na każdej podstronie z blokiem Kontakt; pole wypełnione w bloku nadpisuje wartość stąd.',
			])
				->addText('header', ['label' => 'Nagłówek'])
				->addText('phone2', ['label' => 'Telefon'])
				->addText('mail', ['label' => 'Adres e-mail'])
				->addTextarea('hours', [
					'label' => 'Godziny otwarcia',
					'rows' => 2,
					'new_lines' => '',
				])
				->addTextarea('address', [
					'label' => 'Adres',
					'rows' => 2,
					'new_lines' => '',
				])
				->addText('shortcode', [
					'label' => 'Formularz (shortcode Contact Form 7)',
				])
			->endGroup()

			->addTab('Media społecznościowe', ['placement' => 'top'])
			->addGroup('socials', ['label' => 'Ikony w stopce (puste pole = brak ikony)'])
			->addUrl('facebook', [
				'label' => 'Facebook',
			])
			->addUrl('instagram', [
				'label' => 'Instagram',
			])
			->endGroup();

		return [$theme];
	}
}
