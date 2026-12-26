<?php

namespace Spatie\Holidays\Countries;

use Spatie\Holidays\Calendars\IslamicCalendar;
use Spatie\Holidays\Contracts\Islamic;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\HolidayType;

class UnitedArabEmirates extends Country implements Islamic
{
    use IslamicCalendar;

    /**
     * First day off, not 1 Shawwal: the holiday includes 30 Ramadan when the month has 30 days, and
     * up to 2024 it started on 29 Ramadan. 2022-2026 are the announced dates, later years are
     * Umm al-Qura estimates.
     * https://u.ae/en/information-and-services/public-holidays-and-religious-affairs/public-holidays
     */
    protected function eidAlFitrDates(): array
    {
        return [
            2022 => '04-30',
            2023 => '04-20',
            2024 => '04-08',
            2025 => '03-30',
            2026 => '03-19',
            2027 => '03-09',
            2028 => '02-26',
            2029 => '02-14',
            2030 => '02-03',
            2031 => '01-24',
            2032 => '01-14',
            2033 => ['01-02', '12-22'],
            2034 => '12-11',
            2035 => '11-30',
            2036 => '11-19',
            2037 => '11-08',
        ];
    }

    /** @return array<int, string> */
    protected function arafatDates(): array
    {
        return [
            2022 => '07-08',
            2023 => '06-27',
            2024 => '06-15',
            2025 => '06-05',
            2026 => '05-26',
            2027 => '05-15',
            2028 => '05-04',
            2029 => '04-23',
            2030 => '04-12',
            2031 => '04-01',
            2032 => '03-21',
            2033 => '03-11',
            2034 => '02-28',
            2035 => '02-18',
            2036 => '02-07',
            2037 => '01-26',
        ];
    }

    protected function eidAlAdhaDates(): array
    {
        return [
            2022 => '07-09',
            2023 => '06-28',
            2024 => '06-16',
            2025 => '06-06',
            2026 => '05-27',
            2027 => '05-16',
            2028 => '05-05',
            2029 => '04-24',
            2030 => '04-13',
            2031 => '04-02',
            2032 => '03-22',
            2033 => '03-12',
            2034 => '03-01',
            2035 => '02-19',
            2036 => '02-08',
            2037 => '01-27',
        ];
    }

    /**
     * The Cabinet may move this holiday, as it did in 2023.
     *
     * @return array<int, string>
     */
    protected function islamicNewYearDates(): array
    {
        return [
            2022 => '07-30',
            2023 => '07-21',
            2024 => '07-07',
            2025 => '06-27',
            2026 => '06-15',
            2027 => '06-06',
            2028 => '05-25',
            2029 => '05-14',
            2030 => '05-04',
            2031 => '04-23',
            2032 => '04-11',
            2033 => '04-01',
            2034 => '03-22',
            2035 => '03-11',
            2036 => '02-29',
            2037 => '02-17',
        ];
    }

    /**
     * The Cabinet may move this holiday, as it did in 2026.
     *
     * @return array<int, string>
     */
    protected function prophetMuhammadBirthdayDates(): array
    {
        return [
            2022 => '10-08',
            2023 => '09-29',
            2024 => '09-15',
            2025 => '09-05',
            2026 => '08-28',
            2027 => '08-14',
            2028 => '08-03',
            2029 => '07-24',
            2030 => '07-13',
            2031 => '07-02',
            2032 => '06-20',
            2033 => '06-10',
            2034 => '05-30',
            2035 => '05-20',
            2036 => '05-09',
            2037 => '04-28',
        ];
    }

    public function countryCode(): string
    {
        return 'ae';
    }

    protected function supportedYearRange(): array
    {
        return [2022, 2037];
    }

    protected function allHolidays(int $year): array
    {
        return array_merge([
            Holiday::national("New Year's Day", "{$year}-01-01"),
        ], $this->nationalDayHolidays($year), $this->islamicHolidays($year));
    }

    /** @return array<Holiday> */
    public function islamicHolidays(int $year): array
    {
        $holidays = [
            Holiday::religious('Arafat Day', $this->arafat($year)),
            Holiday::religious('Islamic New Year', $this->islamicNewYear($year)),
            Holiday::religious('Birthday of the Prophet Muhammad', $this->prophetMuhammadBirthday($year)),
        ];

        foreach ($this->eidAlFitr($year, $this->eidAlFitrLength($year)) as $period) {
            $holidays = array_merge($holidays, $this->convertPeriods('Eid al-Fitr', $year, $period, type: HolidayType::Religious));
        }

        foreach ($this->eidAlAdha($year, 3) as $period) {
            $holidays = array_merge($holidays, $this->convertPeriods('Eid al-Adha', $year, $period, type: HolidayType::Religious));
        }

        return $holidays;
    }

    private function eidAlFitrLength(int $year): int
    {
        return match ($year) {
            2022, 2024 => 5,
            2025, 2027, 2028, 2029, 2031, 2032, 2036 => 3,
            default => 4,
        };
    }

    /** @return array<Holiday> */
    private function nationalDayHolidays(int $year): array
    {
        // In 2025 the holiday was moved to 1 and 2 December.
        [$first, $second] = $year === 2025 ? ['12-01', '12-02'] : ['12-02', '12-03'];

        $holidays = [
            Holiday::national('National Day', "{$year}-{$first}"),
            Holiday::national('National Day 2', "{$year}-{$second}"),
        ];

        if ($year === 2022) {
            $holidays[] = Holiday::national('Commemoration Day', '2022-12-01');
        }

        if ($year === 2023) {
            $holidays[] = Holiday::national('National Day Holiday', '2023-12-04');
        }

        return $holidays;
    }
}
