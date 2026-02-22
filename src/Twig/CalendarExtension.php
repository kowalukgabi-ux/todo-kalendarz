<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class CalendarExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('calendar_weeks', [$this, 'getCalendarWeeks']),
            new TwigFunction('month_name_pl', [$this, 'getMonthNamePl']),
        ];
    }

    /**
     * Generate calendar weeks array for a given month/year
     */
    public function getCalendarWeeks(int $year, int $month): array
    {
        $firstDay = new \DateTime("$year-$month-01");
        $lastDay = (clone $firstDay)->modify('last day of this month');
        $daysInMonth = (int) $lastDay->format('d');

        // Monday = 1, Sunday = 7 (ISO)
        $startDayOfWeek = (int) $firstDay->format('N');

        $weeks = [];
        $currentWeek = [];

        // Fill empty days before month starts
        for ($i = 1; $i < $startDayOfWeek; $i++) {
            $currentWeek[] = null;
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentWeek[] = $day;

            if (count($currentWeek) === 7) {
                $weeks[] = $currentWeek;
                $currentWeek = [];
            }
        }

        // Fill remaining days
        if (!empty($currentWeek)) {
            while (count($currentWeek) < 7) {
                $currentWeek[] = null;
            }
            $weeks[] = $currentWeek;
        }

        return $weeks;
    }

    public function getMonthNamePl(int $month): string
    {
        $months = [
            1 => 'Styczeń', 2 => 'Luty', 3 => 'Marzec',
            4 => 'Kwiecień', 5 => 'Maj', 6 => 'Czerwiec',
            7 => 'Lipiec', 8 => 'Sierpień', 9 => 'Wrzesień',
            10 => 'Październik', 11 => 'Listopad', 12 => 'Grudzień',
        ];

        return $months[$month] ?? '';
    }
}
