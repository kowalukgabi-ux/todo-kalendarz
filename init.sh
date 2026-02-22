#!/bin/bash
set -e

echo "🚀 Initializing TodoApp..."

# Wait for database
echo "⏳ Waiting for database..."
until pg_isready -h database -U app -d todo_db 2>/dev/null; do
    sleep 1
done

echo "📦 Running migrations..."
php bin/console doctrine:migrations:migrate --no-interaction

echo "🌱 Seeding sample data..."
php bin/console dbal:run-sql "
INSERT INTO tasks (title, description, due_date, priority, status, category, created_at, updated_at) VALUES
('Zrobić zakupy', 'Mleko, chleb, masło, jajka', CURRENT_DATE + INTERVAL '1 day', 'medium', 'todo', 'Dom', NOW(), NOW()),
('Przygotować prezentację', 'Prezentacja o Symfony dla zespołu', CURRENT_DATE + INTERVAL '3 days', 'high', 'in_progress', 'Praca', NOW(), NOW()),
('Przeczytać dokumentację Doctrine', NULL, CURRENT_DATE + INTERVAL '5 days', 'low', 'todo', 'Nauka', NOW(), NOW()),
('Spotkanie z klientem', 'Omówienie wymagań projektu', CURRENT_DATE, 'high', 'todo', 'Praca', NOW(), NOW()),
('Trening na siłowni', 'Dzień nóg', CURRENT_DATE, 'medium', 'done', 'Sport', NOW(), NOW()),
('Oddać raport', 'Raport kwartalny Q1', CURRENT_DATE - INTERVAL '2 days', 'high', 'todo', 'Praca', NOW(), NOW()),
('Umówić się do dentysty', NULL, CURRENT_DATE + INTERVAL '7 days', 'low', 'todo', 'Zdrowie', NOW(), NOW()),
('Code review PR #42', 'Przejrzeć pull request Kuby', CURRENT_DATE + INTERVAL '1 day', 'medium', 'todo', 'Praca', NOW(), NOW()),
('Naprawić bug #128', 'Błąd w kalkulacji dat', CURRENT_DATE + INTERVAL '2 days', 'high', 'in_progress', 'Praca', NOW(), NOW()),
('Oglądnąć tutorial Docker', 'Docker Compose multi-stage', CURRENT_DATE + INTERVAL '10 days', 'low', 'todo', 'Nauka', NOW(), NOW())
" 2>/dev/null || echo "  (sample data may already exist)"

echo "✅ TodoApp ready! Visit http://localhost:8080"
