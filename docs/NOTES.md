## Pierwsze wnioski i spostrzeżenia, problemy
 - Brak harmonii w projekcie, porozrzucane pliki, brak ładu i składu.
 - Poważne luki na poziomie bezpieczeństwa, brak odpornosci na ataki SQJ injection.
 - Brak testów, a przy dobrym pokryciu projektu wyszłyby pewnie szybko niektóre niedociągnięcia
 - Nie hejtuję ogólnie, na pewno ktoś zrobił to najlepiej jak umiał wykorzystując swoją wiedzę
 - Stara wersja PHP, trzeba podbijac dependencies
 - Można by w sumie dodać pobieranie certyfikatów https i pracować na projekcie po https w kontenerze

## Kontemplacja
Faza która powinna zając najwięcej czasu. Nie wiemy w którą stronę pójdzie projekt. 
Moim zdaniem możnaby zastosować strukturę modularną oraz zastosować w przyszłości wzorzec CQRS.


Mówię to z doswiadczenia przy pisaniu poteżnego projektu który miał sie zamknąc w 4 miesiącach pracy,
a zakończył po 4 latach. Dużo rzeczy bym tam pozmieniał. I własnie gdyby tam była zachowana modularnośc, 
to projekt w rozwoju i utrzymaniu byłby dużo prostrzy.


## Co bym zrobił, ale nie teraz bo nie mam czasu :D
- Uprawnienia, moduł który zarzadzałby uprawnieniami w systemie.
- Role w systemie, być może przyda sie do oceniania, moderowania zdjęć.
- Uprawnienie przy kazdym route od razu, niech się buduje ich baza
- Multilanguage - zarówno na poziomie samych tłumaczeń jak i przechowywania róznych rzeczy np. opisu zdjec w różnych jezykach.
- indeksy do kluczowych kolumn w tabelach po których wyszukujemy
- przebudować wyszukiwarkę, była zrobiona na teraz na już
- miniaturki do zdjęć - rozbudowa api phoenix
- tokeny autoryzacyjne - w ogole sie nie zmieniaja, nie odswiezaja, nie wygasaja, do zmiany
- napisac wlasne wyjątki
- na testy na razie nie mam przestrzeni, ale testy sa moim zdaniem bardzo wazne, szczegolnie przy projekcie ktory zaczyna mocno rosnac
- algorytm dodawania lajkow - można tez jeszcze nad nim popracowac, dodać przede wszystkim transakcje!
- większy podział na komponenty w TWIG - lepiej się nimi zarządza
- w tej chwili nie ma tez jakegokolwiek cachowania

## AI
Zadanie 2 oraz 3 napisało AI. Jak widzę tego typu zadania oraz mam kolejny raz pisać wyszukiwarkę po raz 100, to mnie się cierpliwość kończy
dlatego zleciłem je AI. Testy również napisalo AI -  inne rodzaje również bym mu zlecił, ale nie jestem w to zbyt mocny.
