<?php

namespace Spatie\Holidays\Countries;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Spatie\Holidays\Holiday;

class DominicanRepublic extends Country
{
    public function countryCode(): string
    {
        return 'do';
    }

    /** @return array<Holiday> */
    protected function allHolidays(int $year): array
    {
        return array_merge([
            Holiday::national('Año Nuevo', "{$year}-01-01"),
            Holiday::national('Día de la Altagracia', "{$year}-01-21"),
            Holiday::national('Día de la Independencia', "{$year}-02-27"),
            Holiday::national('Día de las Mercedes', "{$year}-09-24"),
            Holiday::national('Navidad', "{$year}-12-25"),
        ], $this->variableHolidays($year));
    }

    /** @return array<Holiday> */
    protected function variableHolidays(int $year): array
    {
        $easter = $this->easter($year);

        return [
            Holiday::national('Día de los Santos Reyes', $this->movableHoliday("{$year}-01-06")),
            Holiday::national('Día de Duarte', $this->movableHoliday("{$year}-01-26")),
            Holiday::national('Viernes Santo', $easter->subDays(2)),
            Holiday::national('Día del Trabajo', $this->labourDay($year)),
            Holiday::national('Corpus Christi', $easter->addDays(60)),
            Holiday::national('Día de la Restauración', $this->restorationDay($year)),
            Holiday::national('Día de la Constitución', $this->movableHoliday("{$year}-11-06")),
        ];
    }

    /**
     * Since Law 139-97, a holiday on a Tuesday or Wednesday moves to the Monday before it,
     * and one on a Thursday or Friday to the Monday after it.
     */
    private function movableHoliday(string $date): CarbonImmutable
    {
        $date = CarbonImmutable::parse($date);

        if ($date->year < 1998) {
            return $date;
        }

        return match ($date->dayOfWeekIso) {
            CarbonInterface::TUESDAY, CarbonInterface::WEDNESDAY => $date->previous(CarbonInterface::MONDAY)->toImmutable(),
            CarbonInterface::THURSDAY, CarbonInterface::FRIDAY => $date->next(CarbonInterface::MONDAY)->toImmutable(),
            default => $date,
        };
    }

    /** The same law gives Monday off when 1 May is a Sunday. */
    private function labourDay(int $year): CarbonImmutable
    {
        $date = CarbonImmutable::parse("{$year}-05-01");

        if ($year >= 1998 && $date->isSunday()) {
            return $date->addDay();
        }

        return $this->movableHoliday("{$year}-05-01");
    }

    /** A new presidential term starts on 16 August every four years, and the holiday stays on that day then. */
    private function restorationDay(int $year): CarbonImmutable
    {
        if ($year % 4 === 0) {
            return CarbonImmutable::parse("{$year}-08-16");
        }

        return $this->movableHoliday("{$year}-08-16");
    }
}
