<?php

namespace Spatie\Holidays\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holiday;

class Mexico extends Country
{
    public function countryCode(): string
    {
        return 'mx';
    }

    protected function allHolidays(int $year): array
    {
        return array_merge([
            Holiday::national('Año Nuevo', "{$year}-01-01"),
            Holiday::national('Día Internacional de los Trabajadores', "{$year}-05-01"),
            Holiday::national('Día de Independencia', "{$year}-09-16"),
            Holiday::national('Navidad', "{$year}-12-25"),
        ], $this->variableHolidays($year));
    }

    /** @return array<Holiday> */
    protected function variableHolidays(int $year): array
    {
        $constitutionDay = new CarbonImmutable("first monday of february {$year}");

        $benitoJuarezBirth = new CarbonImmutable("third monday of March {$year}");

        $revolutionDay = new CarbonImmutable("third monday of november {$year}");

        $holidays = [
            Holiday::national('Día de la Constitución', $constitutionDay),
            Holiday::national('Natalicio de Benito Juárez', $benitoJuarezBirth),
            Holiday::national('Día de la Revolución', $revolutionDay),
        ];

        $executiveChange = $this->governmentChangeDate($year);

        if ($executiveChange) {
            $holidays[] = Holiday::national('Cambio de Gobierno', $executiveChange);
        }

        return $holidays;
    }

    protected function governmentChangeDate(int $year): ?CarbonImmutable
    {
        $baseYear = 1946;

        if (($year - $baseYear) % 6 !== 0) {
            return null;
        }

        // Ley Federal del Trabajo, art. 74 VII: 1 December until the reform
        // published in the DOF on 30 September 2024, 1 October since.
        return $year < 2024
            ? CarbonImmutable::create($year, 12, 1)
            : CarbonImmutable::create($year, 10, 1);
    }
}
