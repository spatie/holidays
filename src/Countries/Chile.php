<?php

namespace Spatie\Holidays\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holiday;

/** Follows the laws in force since 2007. Election and census days are not included. */
class Chile extends Country
{
    public function countryCode(): string
    {
        return 'cl';
    }

    protected function allHolidays(int $year): array
    {
        return array_merge([
            Holiday::national('Año Nuevo', "{$year}-01-01"),
            Holiday::national('Día del Trabajador', "{$year}-05-01"),
            Holiday::national('Día de las Glorias Navales', "{$year}-05-21"),
            Holiday::national('Asunción de la Virgen', "{$year}-08-15"),
            Holiday::national('Independencia Nacional', "{$year}-09-18"),
            Holiday::national('Día de las Glorias del Ejército', "{$year}-09-19"),
            Holiday::national('Día de Todos los Santos', "{$year}-11-01"),
            Holiday::national('Inmaculada Concepción', "{$year}-12-08"),
            Holiday::national('Navidad', "{$year}-12-25"),
        ], $this->variableHolidays($year), $this->additionalHolidays($year));
    }

    /** @return array<Holiday> */
    protected function variableHolidays(int $year): array
    {
        $easter = $this->easter($year);

        $holidays = [
            Holiday::national('Viernes Santo', $easter->subDays(2)),
            Holiday::national('Sábado Santo', $easter->subDay()),
            Holiday::national('San Pedro y San Pablo', $this->mondayHoliday("{$year}-06-29")),
            Holiday::national('Encuentro de Dos Mundos', $this->mondayHoliday("{$year}-10-12")),
        ];

        // Ley 20.148
        if ($year >= 2007) {
            $holidays[] = Holiday::national('Día de la Virgen del Carmen', "{$year}-07-16");
        }

        // Ley 20.299
        if ($year >= 2008) {
            $holidays[] = Holiday::national('Día de las Iglesias Evangélicas', $this->evangelicalChurchesDay($year));
        }

        // Ley 21.357
        if ($year >= 2021) {
            $holidays[] = Holiday::national('Día Nacional de los Pueblos Indígenas', $this->indigenousPeoplesDay($year));
        }

        return $holidays;
    }

    /**
     * Days added next to New Year's Day and to 18 and 19 September.
     *
     * @return array<Holiday>
     */
    protected function additionalHolidays(int $year): array
    {
        $holidays = [];

        // Ley 20.983
        if ($year >= 2017 && CarbonImmutable::parse("{$year}-01-01")->isSunday()) {
            $holidays[] = Holiday::national('Feriado añadido de Año Nuevo', "{$year}-01-02");
        }

        $independenceDay = CarbonImmutable::parse("{$year}-09-18");

        $addedDays = match (true) {
            // Ley 20.450, for the bicentennial only
            $year === 2010 => ['2010-09-17', '2010-09-20'],
            // Ley 21.482, for 2022 only
            $year === 2022 => ['2022-09-16'],
            // Ley 20.215
            $year >= 2007 && $independenceDay->isTuesday() => ["{$year}-09-17"],
            $year >= 2007 && $independenceDay->isWednesday() => ["{$year}-09-20"],
            // Ley 20.983
            $year >= 2017 && $independenceDay->isSaturday() => ["{$year}-09-17"],
            default => [],
        };

        foreach ($addedDays as $addedDay) {
            $holidays[] = Holiday::national('Feriado añadido de Fiestas Patrias', $addedDay);
        }

        return $holidays;
    }

    /** Ley 19.668: Tuesday to Thursday moves to the Monday before, Friday to the Monday after. */
    protected function mondayHoliday(string $date): CarbonImmutable
    {
        $holiday = CarbonImmutable::parse($date);

        if ($holiday->year < 2000) {
            return $holiday;
        }

        return match ($holiday->dayOfWeekIso) {
            2, 3, 4 => $holiday->subDays($holiday->dayOfWeekIso - 1),
            5 => $holiday->addDays(3),
            default => $holiday,
        };
    }

    /** Ley 20.299: Tuesday moves to the Friday before, Wednesday to the Friday after. */
    protected function evangelicalChurchesDay(int $year): CarbonImmutable
    {
        $holiday = CarbonImmutable::parse("{$year}-10-31");

        return match ($holiday->dayOfWeekIso) {
            2 => $holiday->subDays(4),
            3 => $holiday->addDays(2),
            default => $holiday,
        };
    }

    /**
     * Day of the winter solstice in Chile (UTC-4), estimated for 2022–2099.
     * The law set 21 June for 2021, its first year.
     */
    protected function indigenousPeoplesDay(int $year): CarbonImmutable
    {
        $day = $year === 2021
            ? 21
            : (int) floor(21.02 + 0.242194 * ($year - 1980) - floor(($year - 1980) / 4));

        return CarbonImmutable::parse("{$year}-06-{$day}");
    }
}
