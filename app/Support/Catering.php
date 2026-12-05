<?php

namespace App\Support;

/**
 * Konfigurator cateringu: kategorie i pozycje ze strony opcji „Catering” (App\Options\OCatering).
 * Ten sam zestaw danych zasila blok acf/catering i serwerowe przeliczenie zamówienia w mailu CF7,
 * więc ceny w wiadomości nie pochodzą z przeglądarki.
 */
class Catering
{
	/** Nazwa ukrytego pola CF7, do którego skrypt bloku wpisuje wybrane ilości ({"0-1": 5, ...}). */
	public const ORDER_FIELD = 'catering-order';

	/** Znacznik maila CF7 z podsumowaniem zamówienia. */
	public const SUMMARY_TAG = 'catering-summary';

	/** Górna granica ilości jednej pozycji — chroni przed absurdalnymi wartościami z formularza. */
	private const MAX_QTY = 1000;

	/**
	 * Kategorie z pozycjami, z identyfikatorem pozycji „indeksKategorii-indeksPozycji”.
	 *
	 * @return array<int, array{name: string, info: string, items: array<int, array{id: string, name: string, price: float, unit: string, min: int}>}>
	 */
	public static function categories(): array
	{
		$options = get_field('g_catering', 'option') ?: [];
		$defaultInfo = trim((string) ($options['info'] ?? ''));
		$categories = [];

		foreach ((array) ($options['r_categories'] ?? []) as $c => $category) {
			$items = [];

			foreach ((array) ($category['r_items'] ?? []) as $i => $item) {
				$name = trim((string) ($item['name'] ?? ''));
				$price = (float) str_replace(',', '.', (string) ($item['price'] ?? ''));

				if ($name === '' || $price <= 0) {
					continue;
				}

				$unit = (string) ($item['unit'] ?? '') ?: 'porcja';
				$min = (int) ($item['min'] ?? 0);

				$items[] = [
					'id' => $c . '-' . $i,
					'name' => $name,
					'price' => $price,
					'unit' => $unit,
					'min' => $min > 0 ? $min : ($unit === 'porcja' ? 5 : 1),
				];
			}

			$name = trim((string) ($category['name'] ?? ''));

			if ($name === '' || !$items) {
				continue;
			}

			$categories[] = [
				'name' => $name,
				'info' => trim((string) ($category['info'] ?? '')) ?: $defaultInfo,
				'items' => $items,
			];
		}

		return $categories;
	}

	/**
	 * Pozycje zamówienia przeliczone z danych opcji; pomija nieznane identyfikatory i ilości spoza zakresu.
	 *
	 * @return array<int, array{name: string, qty: int, price: float, unit: string, sum: float}>
	 */
	public static function lines(string $json): array
	{
		$order = json_decode($json, true);

		if (!is_array($order)) {
			return [];
		}

		$lines = [];

		foreach (self::categories() as $category) {
			foreach ($category['items'] as $item) {
				$qty = (int) ($order[$item['id']] ?? 0);

				if ($qty < $item['min'] || $qty > self::MAX_QTY) {
					continue;
				}

				$lines[] = [
					'name' => $item['name'],
					'qty' => $qty,
					'price' => $item['price'],
					'unit' => $item['unit'],
					'sum' => $qty * $item['price'],
				];
			}
		}

		return $lines;
	}

	/**
	 * Podsumowanie do maila: lista pozycji i łączna kwota.
	 */
	public static function summary(string $json, bool $html = false): string
	{
		$lines = self::lines($json);

		if (!$lines) {
			return __('Brak wybranych pozycji.', 'sage');
		}

		$rows = array_map(fn ($line) => sprintf(
			'%dx %s — %s zł / %s = %s zł',
			$line['qty'],
			$line['name'],
			self::price($line['price']),
			$line['unit'],
			self::price($line['sum'])
		), $lines);

		$rows[] = sprintf(
			__('Łączna kwota: %s zł', 'sage'),
			self::price(array_sum(array_column($lines, 'sum')))
		);

		if ($html) {
			return implode('<br>', array_map('esc_html', $rows));
		}

		return implode("\n", $rows);
	}

	/**
	 * Cena bez zbędnych zer: 10 → „10”, 12.5 → „12,50”.
	 */
	public static function price(float $value): string
	{
		return number_format($value, fmod($value, 1.0) === 0.0 ? 0 : 2, ',', ' ');
	}
}
