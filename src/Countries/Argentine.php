<?php

namespace Spatie\Holidays\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holiday;

class Argentine extends Country
{
    public function countryCode(): string
    {
        return 'ar';
    }

    protected function allHolidays(int $year): array
    {
        return array_merge([
            Holiday::national('Día de Año Nuevo', "{$year}-01-01"),
            Holiday::national('Día Nacional de la Memoria por la Verdad y la Justicia', "{$year}-03-24"),
            Holiday::national('Día del Veterano y de los Caídos en la Guerra de Malvinas', "{$year}-04-02"),
            Holiday::national('Día del Trabajador', "{$year}-05-01"),
            Holiday::national('Revolución de Mayo', "{$year}-05-25"),
            Holiday::national('Paso a la Inmortalidad del General Manuel Belgrano', "{$year}-06-20"),
            Holiday::national('Día de la Independencia', "{$year}-07-09"),
            Holiday::national('Día de la Inmaculada Concepción de María', "{$year}-12-08"),
            Holiday::national('Navidad', "{$year}-12-25"),
        ], $this->variableHolidays($year));
    }

    /** @return array<Holiday> */
    protected function variableHolidays(int $year): array
    {
        $easter = $this->easter($year);

        return [
            Holiday::national('Carnaval', $easter->subDays(48)),
            Holiday::national('Carnaval Día 2', $easter->subDays(47)),
            Holiday::national('Viernes Santo', $easter->subDays(2)),
            Holiday::national('Paso a la Inmortalidad del General Martín Miguel de Güemes', $this->guemesDay($year)),
            Holiday::national('Paso a la Inmortalidad del General José de San Martín', $this->movableHoliday("{$year}-08-17")),
            Holiday::national('Día del Respeto a la Diversidad Cultural', $year === 2025
                ? '2025-10-10' // Moved from Sunday by the government
                : $this->movableHoliday("{$year}-10-12")),
            Holiday::national('Día de la Soberanía Nacional', $this->movableHoliday("{$year}-11-20")),
        ];
    }

    /**
     * Law 27399, article 6: a movable holiday on a Tuesday or Wednesday goes to the Monday before,
     * one on a Thursday or Friday to the Monday after.
     *
     * @see https://www.argentina.gob.ar/normativa/nacional/ley-27399-281835/texto
     */
    protected function movableHoliday(string $date): CarbonImmutable
    {
        $holiday = $this->createDate('Y-m-d', $date);

        return match ($holiday->dayOfWeekIso) {
            2, 3 => $holiday->previous('Monday')->toImmutable(),
            4, 5 => $holiday->next('Monday')->toImmutable(),
            default => $holiday,
        };
    }

    /** On a Friday it is not moved: the next Monday is 20 June, already a holiday. */
    protected function guemesDay(int $year): CarbonImmutable
    {
        $holiday = $this->createDate('Y-m-d', "{$year}-06-17");

        return $holiday->isFriday() ? $holiday : $this->movableHoliday("{$year}-06-17");
    }
}
