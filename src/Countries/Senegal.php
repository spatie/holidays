<?php

namespace Spatie\Holidays\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Calendars\IslamicCalendar;
use Spatie\Holidays\Contracts\Islamic;
use Spatie\Holidays\Holiday;

/**
 * Laws 74-52, 83-54 and 2013-06.
 *
 * The Islamic dates of 2025 and 2026 follow the announcements made in Senegal.
 * Later years are estimates from the tabular Islamic calendar.
 */
class Senegal extends Country implements Islamic
{
    use IslamicCalendar;

    /** @return array<int, string|array<string>> */
    protected function eidAlFitrDates(): array
    {
        return [
            2025 => '03-31',
            2026 => '03-21',
            2027 => '03-10',
            2028 => '02-27',
            2029 => '02-15',
            2030 => '02-05',
            2031 => '01-25',
            2032 => '01-14',
            2033 => ['01-03', '12-23'],
            2034 => '12-12',
            2035 => '12-02',
            2036 => '11-20',
            2037 => '11-10',
        ];
    }

    /** @return array<int, string|array<string>> */
    protected function eidAlAdhaDates(): array
    {
        return [
            2025 => '06-07',
            2026 => '05-28',
            2027 => '05-17',
            2028 => '05-05',
            2029 => '04-24',
            2030 => '04-14',
            2031 => '04-03',
            2032 => '03-22',
            2033 => '03-12',
            2034 => '03-01',
            2035 => '02-18',
            2036 => '02-08',
            2037 => '01-27',
        ];
    }

    /** @return array<int, string> */
    protected function ashuraDates(): array
    {
        return [
            2025 => '07-06',
            2026 => '06-26',
            2027 => '06-15',
            2028 => '06-03',
            2029 => '05-24',
            2030 => '05-13',
            2031 => '05-02',
            2032 => '04-21',
            2033 => '04-10',
            2034 => '03-30',
            2035 => '03-20',
            2036 => '03-08',
            2037 => '02-26',
        ];
    }

    /** @return array<int, string> */
    protected function prophetMuhammadBirthdayDates(): array
    {
        return [
            2025 => '09-05',
            2026 => '08-26',
            2027 => '08-15',
            2028 => '08-03',
            2029 => '07-24',
            2030 => '07-13',
            2031 => '07-02',
            2032 => '06-21',
            2033 => '06-10',
            2034 => '05-30',
            2035 => '05-20',
            2036 => '05-08',
            2037 => '04-28',
        ];
    }

    /** @return array<int, string> */
    protected function grandMagalDates(): array
    {
        return [
            2025 => '08-13',
            2026 => '08-02',
            2027 => '07-23',
            2028 => '07-11',
            2029 => '07-01',
            2030 => '06-20',
            2031 => '06-09',
            2032 => '05-29',
            2033 => '05-18',
            2034 => '05-07',
            2035 => '04-27',
            2036 => '04-15',
            2037 => '04-05',
        ];
    }

    public function countryCode(): string
    {
        return 'sn';
    }

    protected function supportedYearRange(): array
    {
        return [2025, 2037];
    }

    protected function allHolidays(int $year): array
    {
        $easter = $this->easter($year);

        $holidays = [
            Holiday::national("Jour de l'an", "{$year}-01-01"),
            Holiday::national("Fête de l'Indépendance", "{$year}-04-04"),
            Holiday::national('Lundi de Pâques', $easter->addDay()),
            Holiday::national('Fête du Travail', "{$year}-05-01"),
            Holiday::national('Ascension', $easter->addDays(39)),
            Holiday::national('Lundi de Pentecôte', $easter->addDays(50)),
            Holiday::national('Assomption', "{$year}-08-15"),
            Holiday::national('Toussaint', "{$year}-11-01"),
            Holiday::national('Noël', "{$year}-12-25"),
        ];

        // Declared by decree 2026-26 after Senegal won the Africa Cup of Nations.
        if ($year === 2026) {
            $holidays[] = Holiday::national('Jour férié exceptionnel', '2026-01-19');
        }

        return array_merge($holidays, $this->islamicHolidays($year));
    }

    /** @return array<Holiday> */
    public function islamicHolidays(int $year): array
    {
        $holidays = [
            Holiday::national('Tamxarit', $this->getSingleDayHoliday($this->ashuraDates(), $year)),
            Holiday::national('Grand Magal de Touba', $this->getSingleDayHoliday($this->grandMagalDates(), $year)),
            // The day after the night of the Gamou.
            Holiday::national('Maouloud', $this->prophetMuhammadBirthday($year)),
        ];

        foreach ($this->eidAlFitr($year, 1) as $period) {
            $holidays = array_merge($holidays, $this->withFollowingMonday('Korité', $period->getStartDate()->toImmutable()));
        }

        foreach ($this->eidAlAdha($year, 1) as $period) {
            $holidays = array_merge($holidays, $this->withFollowingMonday('Tabaski', $period->getStartDate()->toImmutable()));
        }

        return $holidays;
    }

    /**
     * Law 74-52, article 2: when Korité or Tabaski falls on a Sunday, the following Monday is a holiday.
     *
     * @return array<Holiday>
     */
    protected function withFollowingMonday(string $name, CarbonImmutable $date): array
    {
        $holidays = [Holiday::national($name, $date)];

        if ($date->isSunday()) {
            $holidays[] = Holiday::observed("Lendemain de la {$name}", $date->addDay());
        }

        return $holidays;
    }
}
