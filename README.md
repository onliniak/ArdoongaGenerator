# Ardoonga Generator

To co wygląda jak totalny bałagan jest w rzeczywistości
moim najbardziej udanym generatorem.
Chciałem zrozumieć jak działa najbardziej zaawansowana
technologia naszych czasów czyli HTTP Serwer w Crystal Langu.

Konkretniej chciałem zrobić coś takiego:
- Czytam nazwę komponentu i szukam pliku o tej samej nazwie.
- Każdy plik automatycznie rozumie jak dodać coś wewnątrz
wielkiego stringa, tak by przetworzony wielki string mógł
zostać użyty w szablonach opartych o XML/HTML albo nawiasy
(jak @Composable w Kotlin Compose) bez powodowania błędów w kodzie.
- Każdy plik może być dodatkowo modyfikowany kolejnymi
szablonami (chwilowo jedynie coś jak CSS, prace wciąż trwają)
- Pliki przetwarzające mogą być generowane z CLI
- Szablony muszą być proste w modyfikacji dla początkujących
    - Ta jasne, kiedyś próbowałem zrobić język szablonów
    oparty dosłownie o foldery i pliki tekstowe
    - Mówimy tu o początkowości jak Mustache, ASCII Doc
    i tego typu projekty.
- Potem chcę zrobić najbardziej logic-less rzecz w dziejach
czyli dodać dosłownie 4 szablony, by rządzić całym projektem:
    - Przetwórz funkcję WebAssembly Core 2.0 i zwróć jej wynik
    - Przetwórz szader WGSL Computation (eksperymentalne)
    - Dodaj przełącznik (jak w RPG Makerze XP)
    - Dodaj zmienną (jak w tym samym programie)
    - No i zrób coś z przełącznikami i zmiennymi.
- Zgodnie z planem użytkownik tworzy sobie listę
co ma się konkretnie pojawić na ekranie
    - Potem pobiera z internetu paczkę z szablonami
    - Dodaje paczkę z logiką biznesową (czy jak się na to mówi)
    - I ma działającą aplikację internetową, mobilną albo inną
- A jak się uda to chcę dodać szablon koordynujący graczy online
przez HTTP POST/GET albo WebSockets. Potem moderzy dodają kolejne
protokoły na mojej podstawce (jeden chcę zrobić własny).

W tej chwili działa to tak:
- composer require nette/neon
- W /neon są 3 komponenty do wygenerowania
- Kod skopiuj ręcznie i wklej do katalogu /vendor/ardoonga
- Rozpocznij nowy projekt Compose w Android Studio
- Ręcznie skopiuj i wklej listę importów.
- Ręcznie skopiuj i wklej wielki string z CLI
w ten domyślny komponent z tekstem.
- Sprawdź czy zgłasza błędy.

Prace wciąż trwają, bardziej chciałem sobie zapisać obecny stan
przed pójściem dalej.