# TodoApp - Symfony Todo z Kalendarzem

Aplikacja do zarządzania zadaniami z widokiem kalendarza, zbudowana w Symfony 7.1 + PostgreSQL + Docker.

## Funkcje

- **Dashboard** - przegląd zadań, statystyki, zaległe i nadchodzące
- **Lista zadań** - filtrowanie po statusie, priorytecie, wyszukiwanie
- **Kalendarz miesięczny** - wizualizacja zadań na kalendarzu
- **CRUD zadań** - dodawanie, edycja, usuwanie, toggle statusu
- **Priorytety** - niski / średni / wysoki z kolorowym oznaczeniem
- **Kategorie** - dowolne tagi (Praca, Uczelnia, Dom, itp.)
- **Dark mode** - nowoczesny ciemny motyw

## Uruchomienie

```bash
# 1. Sklonuj lub rozpakuj projekt
cd symfony-todo

# 2. Uruchom kontenery Docker
docker compose up -d --build

# 3. Wejdź do kontenera PHP i uruchom inicjalizację
docker compose exec php bash init.sh

# 4. Otwórz w przeglądarce
open http://localhost:8080
```

## Struktura

```
src/
├── Controller/TaskController.php   # Dashboard, CRUD, kalendarz
├── Entity/Task.php                 # Encja zadania
├── Form/TaskType.php               # Formularz zadania
├── Repository/TaskRepository.php   # Zapytania do bazy
└── Twig/CalendarExtension.php      # Helper do generowania kalendarza
templates/
└── task/
    ├── dashboard.html.twig         # Panel główny
    ├── list.html.twig              # Lista zadań z filtrami
    ├── calendar.html.twig          # Widok kalendarza
    └── form.html.twig              # Formularz dodawania/edycji
```

## Technologie

- Symfony 7.1
- Doctrine ORM + PostgreSQL 15
- Twig + Bootstrap 5 (dark theme)
- Docker + Docker Compose
