<?php

namespace Spatie\Holidays\Countries;

use Spatie\Holidays\Holiday;

class Malta extends Country
{
    public function countryCode(): string
    {
        return 'mt';
    }

    protected function defaultLocale(): string
    {
        return 'mt';
    }

    protected function allHolidays(int $year): array
    {
        return array_merge([
            Holiday::national('L-Ewwel tas-Sena', "{$year}-01-01"),
            Holiday::national("Il-Festa tan-Nawfraġju ta' San Pawl", "{$year}-02-10"),
            Holiday::national("Il-Festa ta' San Ġużepp", "{$year}-03-19"),
            Holiday::national('Jum il-Ħelsien', "{$year}-03-31"),
            Holiday::national('Jum il-Ħaddiem', "{$year}-05-01"),
            Holiday::national('Sette Giugno', "{$year}-06-07"),
            Holiday::national("Il-Festa ta' San Pietru u San Pawl", "{$year}-06-29"),
            Holiday::national("Il-Festa ta' Santa Marija", "{$year}-08-15"),
            Holiday::national('Jum il-Vittorja', "{$year}-09-08"),
            Holiday::national('Jum l-Indipendenza', "{$year}-09-21"),
            Holiday::national('Il-Festa tal-Immakulata Kunċizzjoni', "{$year}-12-08"),
            Holiday::national('Jum ir-Repubblika', "{$year}-12-13"),
            Holiday::national('Il-Milied', "{$year}-12-25"),
        ], $this->variableHolidays($year));
    }

    /** @return array<Holiday> */
    protected function variableHolidays(int $year): array
    {
        return [
            Holiday::national('Il-Ġimgħa l-Kbira', $this->easter($year)->subDays(2)),
        ];
    }
}
