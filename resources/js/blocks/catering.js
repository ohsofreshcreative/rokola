/**
 * Konfigurator cateringu (resources/views/blocks/catering.blade.php).
 * Rejestrowany statycznie w app.js, bo Alpine.data musi istnieć przed Alpine.start().
 * Ceny służą tu tylko do podglądu — mail przelicza je po stronie serwera (App\Support\Catering).
 */
import Alpine from 'alpinejs';

const MAX_QTY = 1000;
const ORDER_FIELD = 'catering-order';

Alpine.data('cateringConfigurator', (categories = []) => {
  const items = Object.fromEntries(
    categories.flatMap((category) => category.items).map((item) => [item.id, item])
  );

  return {
    step: 1,
    open: categories.length ? 0 : null,
    qty: Object.fromEntries(Object.keys(items).map((id) => [id, 0])),

    init() {
      // „Powrót” jest w szablonie formularza CF7, więc obsługa przez delegację zdarzeń
      this.$root.addEventListener('click', (event) => {
        if (event.target.closest('[data-catering-back]')) {
          event.preventDefault();
          this.back();
        }
      });
    },

    get lines() {
      return Object.values(items)
        .filter((item) => this.qty[item.id] > 0)
        .map((item) => ({ ...item, qty: this.qty[item.id] }));
    },

    get total() {
      return this.lines.reduce((sum, line) => sum + line.qty * line.price, 0);
    },

    // Po rozwinięciu przewijamy do góry kategorii — gdy wyżej zwija się dłuższa, rozwinięta uciekałaby poza ekran
    toggle(index, el) {
      this.open = this.open === index ? null : index;

      if (this.open === index && el) {
        this.$nextTick(() => el.scrollIntoView({ behavior: 'smooth', block: 'start' }));
      }
    },

    // Poniżej minimum (np. 5 porcji) nie da się zamówić: + skacze z 0 do minimum, − z minimum do 0
    inc(id) {
      const current = this.qty[id];
      this.set(id, current < items[id].min ? items[id].min : current + 1);
    },

    dec(id) {
      const current = this.qty[id];
      this.set(id, current <= items[id].min ? 0 : current - 1);
    },

    set(id, value) {
      this.qty[id] = Math.max(0, Math.min(value, MAX_QTY));
      this.sync();
    },

    sync() {
      const field = this.$root.querySelector(`input[name="${ORDER_FIELD}"]`);

      if (field) {
        field.value = JSON.stringify(
          Object.fromEntries(this.lines.map((line) => [line.id, line.qty]))
        );
      }
    },

    next() {
      if (!this.lines.length) return;
      this.sync();
      this.step = 2;
      this.scrollTop();
    },

    back() {
      this.step = 1;
      this.scrollTop();
    },

    // Po wysłaniu (zdarzenie CF7 wpcf7mailsent) czyścimy wybór; komunikat CF7 zostaje widoczny w kroku 2
    reset() {
      Object.keys(this.qty).forEach((id) => (this.qty[id] = 0));
      this.sync();
    },

    scrollTop() {
      this.$nextTick(() => this.$refs.top.scrollIntoView({ behavior: 'smooth', block: 'start' }));
    },

    price(value) {
      return Number.isInteger(value) ? String(value) : value.toFixed(2).replace('.', ',');
    },
  };
});
