# AGENTS.md — OhSoFresh | WordPress / Sage 11

> Uniwersalne instrukcje dla Claude Code, Codex i innych agentów pracujących nad stronami WWW oraz sklepami WooCommerce. Ten plik jest szablonem do użycia w **różnych projektach**: nie zakłada określonego motywu, klienta, palety, fontów, bloków, URL-i ani środowiska LocalWP.
>
> W Charsi centralny, wersjonowany standard `ohsofresh-sage11` jest głównym źródłem ogólnych reguł. Ten plik uzupełnia go o procedurę wykrywania konwencji konkretnego repozytorium i minimalne zasady na wypadek pracy poza Charsi. Nie kopiuj do briefów pełnych instrukcji standardu.

## 1. Zasady nadrzędne

1. **Najpierw sprawdź kod, potem go zmieniaj.** Faktyczny stan repozytorium jest źródłem prawdy dla nazw, ścieżek, klas, integracji, konwencji ACF, tokenów i sposobu budowania. Nie zakładaj ich obecności na podstawie tego szablonu.
2. **Zachowaj istniejącą architekturę.** Najpierw wykorzystaj komponenty, pola, View Composers, helpery, biblioteki i szablony już obecne w motywie. Nie powielaj rozwiązań ani nie instaluj nowych zależności bez uzasadnienia.
3. **Figma jest specyfikacją wizualną.** Odwzorowuj układ, proporcje, typografię, kadrowanie i zachowanie elementów możliwie dokładnie, przy użyciu design systemu projektu i standardowych wartości Tailwinda.
4. **Nie wychodź poza zakres zadania.** Nie wykonuj niepowiązanych refaktorów, zmian wersji zależności, masowego formatowania ani operacji destrukcyjnych.
5. **Nie udawaj walidacji.** Raportuj tylko faktycznie wykonane testy, build, import, render i Visual QA; jasno wskaż ograniczenia.
6. **Komunikacja po polsku.** Nazwy techniczne, kod i identyfikatory zgodne z konwencjami repozytorium (domyślnie po angielsku); treści stron zgodne z językiem projektu.

## 2. Centralny standard i hierarchia instrukcji

- **W Charsi:** odczytaj udostępniony centralny standard `ohsofresh-sage11` (moduły dotyczące m.in. Sage, ACF, stylowania, Figmy, importu, WooCommerce, funkcji customowych i Visual QA). Zasady oznaczone jako nienadpisywalne obowiązują niezależnie od projektu.
- **Instrukcje projektu:** istniejący `AGENTS.md` / `CLAUDE.md`, jeżeli zawierają dodatkowe lokalne reguły, stosuj tylko w zakresie niesprzecznym z regułami nienadpisywalnymi. Nie zmieniaj tych plików automatycznie. Ten szablon można dostosować, dopisując wyłącznie **potwierdzone** fakty danego motywu.
- **Brief zadania:** określa konkretny cel, frame'y, szablony, podstrony i ścieżki. Nie służy do obchodzenia zasad jakości ani bezpieczeństwa.
- **Poza Charsi:** jeśli skill `figma-block` lub inny zaufany mechanizm udostępnia centralny standard, załaduj go. Jeśli standardu brakuje, stosuj zasady samodzielne z tego pliku, zgłoś ograniczenie i **nie deklaruj pełnej zgodności z niezaładowanym standardem**.
- `CLAUDE.md` może odwoływać się do `AGENTS.md` przez `@AGENTS.md` lub dowiązanie. Nie zakładaj, że tak jest; zweryfikuj. Nie twórz drugiej, rozbieżnej kopii instrukcji.
- Jeśli instrukcje są sprzeczne, zgłoś konkretny konflikt i wybierz bezpieczny wariant. Nie zgaduj uprawnień do wyjątków.

## 3. Tryby pracy

**PIXEL PERFECT** — domyślny po wskazaniu frame'a Figmy lub prośbie o gotową implementację. Wymaga analizy projektu, implementacji, danych (gdy są w zakresie), aktualnego renderu i kontroli wizualnej, jeśli środowisko pozwala. Oznacza najwyższą realną zgodność **w granicach tokenów i skali Tailwinda**, nie bezwzględną zgodność co do 1 px.

**QUICK STRUCTURE** — tylko na wyraźną prośbę o szkielet/prototyp. Skup się na strukturze i funkcjonalności, bez dopisywania dekoracji; wszystkie twarde zakazy nadal obowiązują.

Nie potrzebujesz specjalnej komendy do utworzenia bloku. Nazwy pobieraj z polecenia lub ustalonej konwencji; pytaj tylko wtedy, gdy nazwa jest naprawdę niezbędna i nie wynika z kontekstu.

## 4. Obowiązkowe zasady stylowania

- **Zero arbitralnych wartości Tailwinda**, także w `class`, `@class`, `:class`, `@apply` i stringach PHP: bez `gap-[29px]`, `w-[437px]`, `text-[42px]`, `leading-[1.15]`, `bg-[#123456]`, `shadow-[...]`, arbitralnych selektorów typu `[&_ul]:...` itd.
- **Kolejność:** (1) istniejący komponent/utility motywu → (2) token design systemu → (3) najbliższa standardowa klasa Tailwinda → (4) lokalny CSS/SCSS, gdy potrzebny do złożonego selektora, dekoracji lub integracji i zgodny z projektem.
- Przykłady: `29px` odstępu → `gap-7` (28 px); `31px` → `gap-8` (32 px); `63px` → `pt-16` (64 px). Nie poprawiaj różnic 1–3 px klasami arbitralnymi.
- **Kolory i typografia z design systemu.** Przed użyciem sprawdź realną definicję fontów, wag, nagłówków, kontenerów, breakpointów, promieni i palety. Nie zakładaj, że istnieją klasy `text-h1`, `c-main`, `m-header`, `radius` czy token `primary` — użyj ich tylko, gdy faktycznie są zdefiniowane.
- Nie wpisuj kolorów HEX i inline `style="..."` w nowych widokach Blade, aby obchodzić design system. Zwykłe wartości CSS w SCSS nie są arbitralnymi klasami Tailwinda; preferuj jednak istniejące tokeny i ogranicz kod do potrzebnego zakresu.
- Nie zmieniaj globalnych tokenów ani współdzielonego komponentu dla jednej sekcji bez analizy wpływu na inne widoki. Brakujący token zgłoś jako propozycję; zmianę globalną wykonaj tylko w zakresie zadania.
- Nie dodawaj jednolitego `gap-6`, losowych marginesów, dodatkowych ozdobników i breakpointów „na zapas”. Odstępy wynikają z Figmy lub wykrytego wzorca.

## 5. Analiza Figmy przed kodowaniem

1. Odczytaj frame desktop i dostępne mobile/tablet za pomocą Figma MCP/Inspectora. Gdy nie masz dostępu do struktury, poinformuj o ograniczeniu i pracuj tylko na rzeczywiście dostępnych danych.
2. Zmapuj sekcje, warstwy, Auto Layout, grid, align, wymiary, odstępy, kontenery, komponenty, warianty, teksty, style, obrazy i stany interaktywne.
3. Porównaj design z istniejącymi komponentami motywu; wybierz ponowne użycie albo najmniejszą niezbędną nową implementację.
4. Ustal, co jest treścią edytowalną, globalną opcją, danymi CPT/Woo, a co strukturą layoutu. Nie twórz pola ACF dla każdej warstwy Figmy.
5. Zachowaj prawidłowe proporcje, kadrowanie, `object-fit` i `object-position`. Używaj oryginalnych assetów, jeśli są dostępne.
6. Dbaj o rzeczywiste fonty, szerokość i zawijanie nagłówków. Nie wstawiaj przypadkowych `<br>` w celu wymuszenia łamania wierszy.
7. Nie upraszczaj projektu tylko dlatego, że łatwiej go zakodować; nie dodawaj niewidocznych w projekcie funkcji lub dekoracji bez uzasadnienia.

## 6. Rozpoznanie konkretnego motywu — przed pierwszą implementacją

Sprawdź i zanotuj w kontekście pracy (bez dopisywania fikcyjnych faktów do pliku):

- lokalizację aktywnego motywu i wersje WordPress/Sage/Acorn/PHP/Node;
- strukturę `app/Blocks`, `app/Fields`, `app/Options`, `app/View/Composers`, helperów i providerów, **o ile istnieją**;
- strukturę Blade (`resources/views/blocks`, `components`, `partials`, `sections`, `layouts`) i faktyczne komponenty;
- `resources/css/app.css`, inne pliki CSS/SCSS, definicje `@theme`, zmienne i tokeny;
- `resources/js/app.js`, sposób inicjalizacji animacji oraz biblioteki używane rzeczywiście w froncie;
- konfigurację menu, headera, footera, danych globalnych i mediów;
- ACF Composer, Gutenberg, rejestrację bloków, podglądy, repeatery oraz sposób pobierania danych;
- WooCommerce, CPT, taksonomie, hooks/filters, istniejące override'y i rodzaj checkoutu (Classic / Blocks);
- aktywny menedżer pakietów na podstawie lockfile i konfiguracji; sposób builda, WP-CLI oraz politykę `public/build` w Git.

**Nie zakładaj**, że projekty mają identyczne nazwy bloków, palety, fonty, klasy `-smt`, helper `SectionClasses::fromMap()`, formaty opcji ACF, Swiper/GSAP lub konfigurację LocalWP. Jeżeli istnieją — używaj ich zgodnie z rzeczywistym kodem; jeśli nie — nie twórz pozornej kompatybilności.

## 7. Sage 11, Blade i ACF Composer

- Odwzoruj faktyczne lokalne konwencje nazewnictwa bloków, klas, slugów i plików. Nie narzucaj jednowyrazowych slugów wszystkim projektom, jeśli mają inny standard.
- Wykorzystaj istniejący mechanizm rejestracji bloków; nie rejestruj ich drugi raz. Sprawdź, czy projekt korzysta z `Log1x\AcfComposer\Block`, `fields()`, `with()` i podglądów edytora.
- Gdy projekt ma standard kompletnego bloku (PHP + Blade + SCSS + preview + opcjonalny JS), zachowaj go. Jeśli nie ma takiego standardu, utwórz wyłącznie elementy potrzebne do działającej implementacji, zgodnej z architekturą.
- Jeżeli w projekcie istnieją `SectionClasses::fromMap()`, `SectionBackgrounds::choices()`, wspólny select tła, `x-button`, klasy odstępów i preview ACF — **stosuj je** zgodnie z istniejącymi wzorcami. Nie kopiuj ich implementacji ani nie twórz konkurencyjnych helperów.
- Grupy ACF i repeatery odwzorowuj według lokalnych wzorców. Rozróżniaj pola treści, linki, obrazy, globalne opcje i dynamiczne dane CPT/Woo. Wykorzystuj poprawne `return_format`, jeśli wymaga tego kod.
- Zachowaj odpowiedni escaping (`{{ }}` dla tekstów; HTML z WYSIWYG tylko zgodnie z zaufanym, właściwie sanitizowanym źródłem), walidację i obsługę brakujących danych.
- Podgląd edytora nie powinien niepotrzebnie uruchamiać ciężkich sliderów, map, animacji i zapytań; jeśli motyw ma wzorzec `preview-<slug>.blade.php`, zastosuj go.
- Nie hardcoduj edytowalnych tekstów, URL-i ani identyfikatorów mediów. Nie dubluj zapytań i nie obchodź istniejących View Composerów.

## 8. Header, footer, CPT i WooCommerce

- **Header/footer:** realizuj według istniejących partiali, menu, walkerów i globalnych opcji. Korzystaj z osobnych frame'ów, jeżeli użytkownik je przypisał; obsłuż stany desktop/mobile i interakcje.
- **CPT:** archiwa, taksonomie i single muszą korzystać z dynamicznych danych WordPress. Jeden szablon może obsługiwać wiele wpisów lub terminów o wspólnym układzie. Nie koduj zawartości konkretnego przykładowego wpisu na sztywno.
- **WooCommerce:** rozpoznaj Classic Templates vs WooCommerce Blocks i istniejącą integrację motywu. Uwzględnij produkt prosty/wariantowy, sklep i kategorie, filtry, sortowanie, paginację, koszyk, checkout, thank-you, konto klienta i jego podwidoki w zakresie zadania.
- Preferuj istniejące hooks/filters i integracje; override szablonu stosuj, gdy jest potrzebny do designu i kompatybilny z wersją Woo. **Nie modyfikuj plików wtyczki ani logiki zamówień/płatności tylko dla wyglądu.**
- Przy funkcjach customowych (konfiguratory, integracje API, formularze) oddziel frontend od logiki biznesowej. Zabezpiecz dane wejściowe, nonce, uprawnienia, walidację serwerową, przypadki błędów oraz wpływ na koszyk/zamówienia.

## 9. WP-CLI, treści i media

- Gdy zadanie obejmuje gotową podstronę, po implementacji kodu uzupełnij wymagane treści i media przez istniejący importer/warstwę WP-CLI projektu, **o ile masz uprawnienia i aktywne środowisko**.
- W Charsi korzystaj z importera Charsi; nie uruchamiaj równolegle drugiego importera ze skilla. Poza Charsi możesz użyć istniejącego wrappera WP-CLI po uprzednim sprawdzeniu jego konfiguracji.
- Dopasuj slugi, hierarchię stron, bloki ACF i źródła dynamiczne. Nie dopisuj payloadów do bloków, które pobierają dane z opcji/CPT/Woo.
- Zdjęcia fotograficzne przygotowuj jako **JPG**; zachowaj SVG lub inny właściwy format dla grafiki wymagającej wektora/przezroczystości. Używaj biblioteki WordPress, altów i poprawnych rozmiarów obrazów; nie hardcoduj adresów attachmentów.
- Import powinien być **idempotentny**: przy ponownym uruchomieniu nie powielaj stron ani mediów i nie nadpisuj niepowiązanych ręcznych zmian. Nigdy nie wpisuj na sztywno lokalnego ID strony, socketu MySQL ani ścieżki użytkownika do kodu.
- Jeśli środowisko lub baza są niedostępne, opisz to w raporcie zamiast deklarować, że treści zostały zaimportowane.

## 10. JavaScript, animacje i responsywność

- Przed dodaniem JS sprawdź istniejący mechanizm modułów, ładowania warunkowego, sliderów, formularzy i animacji. Nie wprowadzaj Reacta czy kolejnej biblioteki, gdy istniejące rozwiązanie wystarcza.
- Stany hover, focus, mobile menu, rozwijane elementy, formularze, slidery i linki mają działać; projekt wizualny nie zwalnia z obsługi dostępności i klawiatury.
- Jeśli Figma ma frame mobile, implementuj jego układ oddzielnie. W przeciwnym razie użyj breakpointów motywu, sprawdzając desktop, tablet, mobile, overflow i kadrowanie obrazów.
- Animacje odtwarzaj tylko wtedy, gdy wynikają z projektu lub zadania. Preferuj obecne rozwiązania (np. atrybuty GSAP) **wyłącznie jeśli faktycznie istnieją**.

## 11. Build, lint i Visual QA

- **W Charsi:** używaj istniejącego pipeline'u: snapshot → analiza → kod → build/lint → render → Visual QA → naprawa. Nie uruchamiaj drugiego silnika `visual.mjs` ani konkurencyjnych importerów podczas zadania Charsi.
- **Poza Charsi:** korzystaj z komend i skilla wykrytych w repo. Uruchamiaj build i narzędzia tylko w dozwolonym zakresie, nie zakładaj z góry `yarn` ani portu Vite. W QUICK STRUCTURE nie uruchamiaj kosztownych procesów bez potrzeby.
- Lint obejmuje nowe i zmienione Blade/PHP/SCSS oraz komponenty/partiale/szablony w zakresie danego zadania. Nie naprawiaj dawnych naruszeń w niepowiązanych plikach; nowe naruszenia należy wyeliminować.
- Podczas Visual QA porównuj screenshot **aktualnego builda** ze źródłowym frame'em o odpowiedniej szerokości. Poprawiaj w kolejności: brakujące elementy i funkcje → struktura, proporcje → typografia i obrazy → odstępy → dekoracje. Nie podawaj nieuzasadnionych procentów zgodności.
- Liczba prób naprawy wynika z rzeczywistego pipeline'u; **nie narzucaj sztywnego limitu z innego narzędzia**.
- Przed commitem sprawdź, czy `public/build` jest ignorowane czy śledzone; postępuj zgodnie z polityką repo. Nigdy nie edytuj wygenerowanych assetów ręcznie. Nie commituj bez polecenia.
- Raport końcowy ma podawać zmienione pliki, wykonane komendy, wynik renderu/QA, rezultat importu oraz niedokończone kontrole i działania użytkownika.

## 12. Git, bezpieczeństwo i zakres zmian

- Nie wykonuj force-push, resetu historii, usuwania branchy, kasowania cudzych zmian, nadpisywania plików z sekretami ani zmian na produkcji bez wyraźnej zgody.
- Nie odczytuj i nie wypisuj haseł, kluczy prywatnych, tokenów, `.env` ani danych produkcyjnych do logów. Jeżeli znajdziesz podejrzane pliki, zgłoś ryzyko bez kopiowania zawartości.
- Nie zmieniaj WordPress core i kodu zewnętrznych wtyczek. Przed zmianą wspólnego CSS, JS, menu lub komponentu sprawdź użycia oraz potencjalne regresje.
- Nie dodawaj nowych plików, helperów i abstrakcji, jeśli można poprawnie rozszerzyć istniejący kod.

## 13. Definition of Done

Praca jest ukończona, gdy w zakresie danego zadania:

- implementacja zgadza się z rzeczywistą architekturą motywu i projektem Figmy;
- istnieją poprawne dane ACF/WP/CPT/Woo (jeśli zadanie tego wymaga);
- nie wprowadzono arbitralnych klas Tailwinda ani nowych błędów lintera;
- elementy interaktywne, responsive i podstawowa dostępność działają;
- wykonano dostępne kontrole składni, build, render i Visual QA odpowiednio do trybu;
- żadne istniejące funkcjonalności nie zostały świadomie pominięte lub nadpisane;
- w raporcie uczciwie wskazano rzeczywiście wykonane kontrole, pozostałe różnice oraz ograniczenia.

**Zasada końcowa:** poznaj standard i kod projektu, wykorzystaj istniejące rozwiązania, odwzoruj Figmę jak najwierniej i nie deklaruj wyników, których nie zweryfikowano.
