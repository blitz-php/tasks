<?php

declare(strict_types=1);

/**
 * This file is part of BlitzPHP Tasks.
 *
 * (c) 2025 Dimitri Sitchet Tomkeu <devcode.dst@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace BlitzPHP\Tasks;

use BlitzPHP\Utilities\DateTime\Date;

/**
 * Fournit les méthodes permettant d'attribuer des fréquences à des tâches individuelles.
 *
 * @credit <a href="https://tasks.codeigniter.com">CodeIgniter4 - CodeIgniter\Tasks\FrequenciesTrait</a>
 */
trait FrequenciesTrait
{
    /**
     * L'expression cron générée
     *
     * @var array<int|string, int|string>
     */
    protected array $expression = [
        'min'        => '*',
        'hour'       => '*',
        'dayOfMonth' => '*',
        'month'      => '*',
        'dayOfWeek'  => '*',
    ];

    /**
     * Si cette option est répertoriée, elle sera limitée à l'exécution dans ces environnements uniquement.
     *
     * @var list<string>
     */
    protected $allowedEnvironments;

    /**
     * Planifie la tâche via une chaîne d'expression crontab brute.
     */
    public function cron(string $expression): self
    {
        $this->expression = explode(' ', $expression);

        return $this;
    }

    /**
     * Renvoie l'expression générée.
     */
    public function getExpression(): string
    {
        return implode(' ', array_values($this->expression));
    }

    /**
     * S'exécute tous les jours à l'heure indiquée
     */
    public function at(string $time): self
    {
        return $this->daily($time);
    }

    /**
     * S'exécute tous les jours à minuit, sauf si une chaîne d'heure est transmise (comme 04:08pm)
     */
    public function daily(?string $time = null): self
    {
        $min = $hour = 0;

        if (! empty($time)) {
            [$min, $hour] = $this->parseTime($time);
        }

        $this->expression['min']  = $min;
        $this->expression['hour'] = $hour;

        return $this;
    }

    /**
     * S'exécute tous les jours à l'heure indiquée
     */
    public function dailyAt(string $time): self
    {
        return $this->daily($time);
    }

    /**
     * S'exécute tous les jours à minuit
     */
    public function midnight(): self
    {
        return $this->daily();
    }

    /**
     * S'exécute tous les jours à midi
     */
    public function noon(): self
    {
        return $this->daily('12:00');
    }

    /**
     * S'exécute deux fois par jour (par défaut à 01h00 et 13h00)
     */
    public function twiceDaily(int $first = 1, int $second = 13): self
    {
        return $this->twiceDailyAt($first, $second);
    }

    /**
     * S'exécute deux fois par jour à des heures et une minute précises
     */
    public function twiceDailyAt(int $first = 1, int $second = 13, int $offset = 0): self
    {
        $this->expression['min']  = $offset;
        $this->expression['hour'] = $first . ',' . $second;

        return $this;
    }

    /**
     * S'execute entre une temps de debut et de fin
     */
    public function between(string $startTime, string $endTime): self
    {
        [$minStart, $hourStart] = array_map('intval', $this->parseTime($startTime));
        [$minEnd, $hourEnd]     = array_map('intval', $this->parseTime($endTime));

        $this->betweenHours($hourStart, $hourEnd);
        $this->betweenMinutes($minStart, $minEnd);

        return $this;
    }

    /**
     * S'execute à une heure précise de la journée
     */
    public function time(string $time): self
    {
        [$min, $hour] = $this->parseTime($time);

        $this->expression['min']  = $min;
        $this->expression['hour'] = $hour;

        return $this;
    }

    /**
     * S'exécute au début de chaque heure à une minute précise.
     */
    public function hourly(?int $minute = null): self
    {
        return $this->everyHour(1, $minute ?? '00');
    }

    /**
     * S'exécute toutes les heures à une ou plusieurs minutes précises
     *
     * @param int|list<int|string>|string $offset
     */
    public function hourlyAt(array|int|string $offset): self
    {
        if (is_array($offset)) {
            $offset = implode(',', $offset);
        }

        return $this->everyHour(1, $offset);
    }

    /**
     * S'exécute toutes les heures ou toutes les x heures
     *
     * @param int|string|null $minute
     */
    public function everyHour(int $hour = 1, $minute = null): self
    {
        $this->expression['min']  = $minute ?? '0';
        $this->expression['hour'] = ($hour === 1) ? '*' : '*/' . $hour;

        return $this;
    }

    /**
     * S'exécute toutes les 2 heures
     *
     * @param int|string|null $minute
     */
    public function everyTwoHours($minute = null): self
    {
        return $this->everyHour(2, $minute);
    }

    /**
     * S'exécute toutes les 3 heures
     *
     * @param int|string|null $minute
     */
    public function everyThreeHours($minute = null): self
    {
        return $this->everyHour(3, $minute);
    }

    /**
     * S'exécute toutes les 4 heures
     *
     * @param int|string|null $minute
     */
    public function everyFourHours($minute = null): self
    {
        return $this->everyHour(4, $minute);
    }

    /**
     * S'exécute toutes les 6 heures
     *
     * @param int|string|null $minute
     */
    public function everySixHours($minute = null): self
    {
        return $this->everyHour(6, $minute);
    }

    /**
     * S'exécute toutes les 8 heures
     */
    public function everyEightHours(int|string|null $minute = null): self
    {
        return $this->everyHour(8, $minute);
    }

    /**
     * S'exécute toutes les 12 heures
     */
    public function everyTwelveHours(int|string|null $minute = null): self
    {
        return $this->everyHour(12, $minute);
    }

    /**
     * S'execute toutes les heures paires
     */
    public function everyEvenHour(int|string|null $minute = null): self
    {
        return $this->everyHour(2, $minute);
    }

    /**
     * S'execute toutes les heures impaires
     *
     * @param int|string|null $minute
     */
    public function everyOddHour($minute = null): self
    {
        $this->expression['min']  = $minute ?? '0';
        $this->expression['hour'] = '1-23/2';

        return $this;
    }

    /**
     * S'execute dans une plage horaire spécifique
     */
    public function betweenHours(int $fromHour, int $toHour): self
    {
        $this->expression['hour'] = $fromHour . '-' . $toHour;

        return $this;
    }

    /**
     * Fonctionne à des heures spécifiques choisies
     *
     * @param int|list<int> $hours
     */
    public function hours($hours = []): self
    {
        if (! is_array($hours)) {
            $hours = [$hours];
        }

        $this->expression['hour'] = implode(',', $hours);

        return $this;
    }

    /**
     * Définissez le temps d'exécution sur toutes les minutes ou toutes les x minutes.
     *
     * @param int|string|null $minute Lorsqu'il est défini, spécifie que le travail sera exécuté toutes les $minute minutes
     */
    public function everyMinute($minute = null): self
    {
        $this->expression['min'] = null === $minute ? '*' : '*/' . $minute;

        return $this;
    }

    /**
     * S'execute toutes les 2 minutes
     */
    public function everyTwoMinutes(): self
    {
        return $this->everyMinute(2);
    }

    /**
     * S'execute toutes les 3 minutes
     */
    public function everyThreeMinutes(): self
    {
        return $this->everyMinute(3);
    }

    /**
     * S'execute toutes les 4 minutes
     */
    public function everyFourMinutes(): self
    {
        return $this->everyMinute(4);
    }

    /**
     * S'execute toutes les 5 minutes
     */
    public function everyFiveMinutes(): self
    {
        return $this->everyMinute(5);
    }

    /**
     * S'execute toutes les 10 minutes
     */
    public function everyTenMinutes(): self
    {
        return $this->everyMinute(10);
    }

    /**
     * S'execute toutes les 15 minutes
     */
    public function everyFifteenMinutes(): self
    {
        return $this->everyMinute(15);
    }

    /**
     * S'execute toutes les 20 minutes
     */
    public function everyTwentyMinutes(): self
    {
        return $this->everyMinute(20);
    }

    /**
     * S'execute toutes les 30 minutes
     */
    public function everyThirtyMinutes(): self
    {
        return $this->everyMinute(30);
    }

    /**
     * S'exécute toutes les minutes impaires
     */
    public function everyOddMinute(): self
    {
        $this->expression['min'] = '1-59/2';

        return $this;
    }

    /**
     * S'execute dans une plage de minutes spécifiée
     */
    public function betweenMinutes(int $fromMinute, int $toMinute): self
    {
        $this->expression['min'] = $fromMinute . '-' . $toMinute;

        return $this;
    }

    /**
     * S'execute sur un nombre de minutes spécifique choisi
     *
     * @param int|list<int> $minutes
     */
    public function minutes($minutes = []): self
    {
        if (! is_array($minutes)) {
            $minutes = [$minutes];
        }

        $this->expression['min'] = implode(',', $minutes);

        return $this;
    }

    /**
     * S'exécute tous les jours ou tous les x jours à minuit, sauf si l'heure est transmise.
     */
    public function everyDay(int $day = 1, ?string $time = null): self
    {
        $this->daily($time);
        $this->expression['dayOfMonth'] = ($day <= 1) ? '*' : '*/' . $day;

        return $this;
    }

    /**
     * S'exécute tous les 2 jours
     */
    public function everyTwoDays(?string $time = null): self
    {
        return $this->everyDay(2, $time);
    }

    /**
     * S'exécute tous les 3 jours
     */
    public function everyThreeDays(?string $time = null): self
    {
        return $this->everyDay(3, $time);
    }

    /**
     * S'exécute tous les 4 jours
     */
    public function everyFourDays(?string $time = null): self
    {
        return $this->everyDay(4, $time);
    }

    /**
     * S'exécute tous les 5 jours
     */
    public function everyFiveDays(?string $time = null): self
    {
        return $this->everyDay(5, $time);
    }

    /**
     * S'exécute tous les 10 jours
     */
    public function everyTenDays(?string $time = null): self
    {
        return $this->everyDay(10, $time);
    }

    /**
     * S'exécute tous les 15 jours
     */
    public function everyFifteenDays(?string $time = null): self
    {
        return $this->everyDay(15, $time);
    }

    /**
     * S'exécute tous les jours impairs du mois
     */
    public function everyOddDay(?string $time = null): self
    {
        $this->daily($time);
        $this->expression['dayOfMonth'] = '1-31/2';

        return $this;
    }

    /**
     * S'execute dans une plage de jours de la semaine spécifiée
     */
    public function betweenDays(int $fromDay, int $toDay): self
    {
        $this->expression['dayOfWeek'] = $fromDay . '-' . $toDay;

        return $this;
    }

    /**
     * S'execute à des jours précis
     *
     * @param int|list<int> $days [0 : Dimanche - 6 : Samedi]
     */
    public function days($days): self
    {
        if (! is_array($days)) {
            $days = [$days];
        }

        $this->expression['dayOfWeek'] = implode(',', $days);

        return $this;
    }

    /**
     * S'execute tous les dimanches à minuit, sauf si l'heure est transmise.
     */
    public function sundays(?string $time = null): self
    {
        return $this->setDayOfWeek(Scheduler::SUNDAY, $time);
    }

    /**
     * S'execute tous les lundi à minuit, sauf si l'heure est transmise.
     */
    public function mondays(?string $time = null): self
    {
        return $this->setDayOfWeek(Scheduler::MONDAY, $time);
    }

    /**
     * S'execute tous les mardi à minuit, sauf si l'heure est transmise.
     */
    public function tuesdays(?string $time = null): self
    {
        return $this->setDayOfWeek(Scheduler::TUESDAY, $time);
    }

    /**
     * S'execute tous les mercredi à minuit, sauf si l'heure est transmise.
     */
    public function wednesdays(?string $time = null): self
    {
        return $this->setDayOfWeek(Scheduler::WEDNESDAY, $time);
    }

    /**
     * S'execute tous les jeudi à minuit, sauf si l'heure est transmise.
     */
    public function thursdays(?string $time = null): self
    {
        return $this->setDayOfWeek(Scheduler::THURSDAY, $time);
    }

    /**
     * S'execute tous les vendredi à minuit, sauf si l'heure est transmise.
     */
    public function fridays(?string $time = null): self
    {
        return $this->setDayOfWeek(Scheduler::FRIDAY, $time);
    }

    /**
     * S'execute tous les samedi à minuit, sauf si l'heure est transmise.
     */
    public function saturdays(?string $time = null): self
    {
        return $this->setDayOfWeek(Scheduler::SATURDAY, $time);
    }

    /**
     * S'exécute chaque semaine le dimanche à minuit, sauf si l'heure est transmise.
     */
    public function weekly(?string $time = null): self
    {
        return $this->weeklyOn(Scheduler::SUNDAY, $time);
    }

    /**
     * S'exécute chaque semaine à un ou plusieurs jours de la semaine et une heure donnés.
     *
     * @param int|list<int> $dayOfWeek [0 : Dimanche - 6 : Samedi]
     */
    public function weeklyOn(array|int $dayOfWeek = Scheduler::SUNDAY, ?string $time = null): self
    {
        $this->daily($time);

        return $this->days($dayOfWeek);
    }

    /**
     * S'exécute deux fois par semaine (par défaut le lundi et le jeudi)
     */
    public function twiceWeekly(int $first = Scheduler::MONDAY, int $second = Scheduler::THURSDAY, ?string $time = null): self
    {
        return $this->weeklyOn([$first, $second], $time);
    }

    /**
     * Devrait être exécuté le premier jour de chaque mois.
     */
    public function monthly(?string $time = null): self
    {
        return $this->monthlyOn(1, $time);
    }

    /**
     * S'execute mensuellement à un jour et une heure donnés.
     *
     * @param int<1, 31> $dayOfMonth
     */
    public function monthlyOn(int $dayOfMonth = 1, ?string $time = null): self
    {
        $min = $hour = 0;

        if (! empty($time)) {
            [$min, $hour] = $this->parseTime($time);
        }

        $this->expression['min']        = $min;
        $this->expression['hour']       = $hour;
        $this->expression['dayOfMonth'] = $dayOfMonth;

        return $this;
    }

    /**
     * S'exécute deux fois par mois (par défaut le 1er et le 16)
     *
     * @param int<1, 31> $first
     * @param int<1, 31> $second
     */
    public function twiceMonthly(int $first = 1, int $second = 16, ?string $time = null): self
    {
        $this->daily($time);

        return $this->daysOfMonth([$first, $second]);
    }

    /**
     * S'execute sur une plage de jours du mois spécifiée
     *
     * @param int<1, 31> $fromDay
     * @param int<1, 31> $toDay
     */
    public function betweenDaysOfMonth(int $fromDay, int $toDay): self
    {
        $this->expression['dayOfMonth'] = $fromDay . '-' . $toDay;

        return $this;
    }

    /**
     * S'execute à des jours précis du mois
     *
     * @param int|list<int> $days [1-31]
     */
    public function daysOfMonth($days): self
    {
        if (! is_array($days)) {
            $days = [$days];
        }

        $this->expression['dayOfMonth'] = implode(',', $days);

        return $this;
    }

    /**
     * S'execute le dernier jours du mois
     */
    public function lastDayOfMonth(?string $time = null): self
    {
        $this->daily($time);

        return $this->daysOfMonth((int) Date::now()->endOfMonth()->getDay());
    }

    /**
     * Définissez le temps d'exécution sur tous les mois ou tous les x mois.
     *
     * @param int|string|null $month Lorsqu'il est défini, spécifie que le travail sera exécuté tous les $month mois
     */
    public function everyMonth($month = null): self
    {
        $this->expression['month'] = null === $month ? '*' : '*/' . $month;

        return $this;
    }

    /**
     * S'exécute tous les 2 mois
     */
    public function everyTwoMonths(): self
    {
        return $this->everyMonth(2);
    }

    /**
     * S'exécute tous les 3 mois
     */
    public function everyThreeMonths(): self
    {
        return $this->everyMonth(3);
    }

    /**
     * S'exécute tous les 4 mois
     */
    public function everyFourMonths(): self
    {
        return $this->everyMonth(4);
    }

    /**
     * S'exécute tous les 6 mois
     */
    public function everySixMonths(): self
    {
        return $this->everyMonth(6);
    }

    /**
     * S'execute sur une plage de mois spécifique
     *
     * @param int $from Mois [1-12]
     * @param int $to   Mois [1-12]
     */
    public function betweenMonths(int $from, int $to): self
    {
        $this->expression['month'] = $from . '-' . $to;

        return $this;
    }

    /**
     * S'execute a des mois specifiques
     *
     * @param int|list<int> $months [1-12]
     */
    public function months(array|int $months = []): self
    {
        if (! is_array($months)) {
            $months = [$months];
        }

        $this->expression['month'] = implode(',', $months);

        return $this;
    }

    /**
     * S'exécute tous les deux mois le 1er, sauf si l'heure est transmise.
     */
    public function bimonthly(?string $time = null): self
    {
        return $this->bimonthlyOn(1, $time);
    }

    /**
     * S'exécute tous les deux mois à un jour et une heure donnés.
     *
     * @param int<1, 31> $dayOfMonth
     */
    public function bimonthlyOn(int $dayOfMonth = 1, ?string $time = null): self
    {
        $this->monthlyOn($dayOfMonth, $time);

        return $this->everyMonth(2);
    }

    /**
     * Devrait s'executer le premier jour de chaque trimestre,
     * exp. Jan 1, Apr 1, July 1, Oct 1
     */
    public function quarterly(?string $time = null): self
    {
        return $this->quarterlyOn(1, $time);
    }

    /**
     * S'execute tous les trimestres à un jour et une heure donnés.
     */
    public function quarterlyOn(int $dayOfQuarter = 1, ?string $time = null): self
    {
        $min = $hour = 0;

        if (! empty($time)) {
            [$min, $hour] = $this->parseTime($time);
        }

        $this->expression['min']        = $min;
        $this->expression['hour']       = $hour;
        $this->expression['dayOfMonth'] = $dayOfQuarter;

        $this->everyMonth(3);

        return $this;
    }

    /**
     * S'exécute deux fois par an (par défaut le 1er janvier et le 1er juillet)
     *
     * @param int<1, 12> $first
     * @param int<1, 12> $second
     */
    public function twiceYearly(int $first = 1, int $second = 7, ?string $time = null): self
    {
        $this->monthlyOn(1, $time);

        return $this->months([$first, $second]);
    }

    /**
     * S'exécute deux fois par an (le 1er janvier et le 1er juillet)
     */
    public function semiAnnually(?string $time = null): self
    {
        return $this->twiceYearly(1, 7, $time);
    }

    /**
     * Devrait s'executer le premier jour de l'annee.
     */
    public function yearly(?string $time = null): self
    {
        return $this->yearlyOn(1, 1, $time);
    }

    /**
     * Alias de yearly().
     */
    public function annually(?string $time = null): self
    {
        return $this->yearly($time);
    }

    /**
     * S'execute chaque année à un mois, un jour et une heure donnés.
     *
     * @param int<1, 31> $dayOfMonth
     */
    public function yearlyOn(int $month = 1, int $dayOfMonth = 1, ?string $time = null): self
    {
        $min = $hour = 0;

        if (! empty($time)) {
            [$min, $hour] = $this->parseTime($time);
        }

        $this->expression['min']        = $min;
        $this->expression['hour']       = $hour;
        $this->expression['dayOfMonth'] = $dayOfMonth;
        $this->expression['month']      = $month;

        return $this;
    }

    /**
     * S'exécute le dernier jour de l'année (31 décembre)
     */
    public function lastDayOfYear(?string $time = null): self
    {
        return $this->yearlyOn(12, 31, $time);
    }

    /**
     * S'execute en semainde (du lundi au vendredi).
     */
    public function weekdays(?string $time = null): self
    {
        $min = $hour = 0;

        if (! empty($time)) {
            [$min, $hour] = $this->parseTime($time);
        }

        $this->expression['min']       = $min;
        $this->expression['hour']      = $hour;
        $this->expression['dayOfWeek'] = '1-5';

        return $this;
    }

    /**
     * S'execute les weekends (samedi et dimanche)
     */
    public function weekends(?string $time = null): self
    {
        $min = $hour = 0;

        if (! empty($time)) {
            [$min, $hour] = $this->parseTime($time);
        }

        $this->expression['min']       = $min;
        $this->expression['hour']      = $hour;
        $this->expression['dayOfWeek'] = '6-7';

        return $this;
    }

    /**
     * Fonction interne utilisée par les fonctions mondays(), etc.
     */
    protected function setDayOfWeek(int $day, ?string $time = null): self
    {
        $min = $hour = '*';

        if (! empty($time)) {
            [$min, $hour] = $this->parseTime($time);
        }

        $this->expression['min']       = $min;
        $this->expression['hour']      = $hour;
        $this->expression['dayOfWeek'] = $day;

        return $this;
    }

    /**
     * Analyse une chaîne de temps (comme 04:08pm) en minutes et en heures
     *
     * @return list<string>
     */
    protected function parseTime(string $time): array
    {
        $time = strtotime($time);

        return [
            date('i', $time), // mins
            date('G', $time),
        ];
    }
}
