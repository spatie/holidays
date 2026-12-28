<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate argentinians holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ar')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty()
        ->and(formatDates($holidays))->toMatchSnapshot();
});

it('follows the official calendar for the holidays that change date', function (int $year, array $dates) {
    $holidays = array_column(formatDates(Holidays::for(country: 'ar', year: $year)->get()), 'date', 'name');

    expect([
        $holidays['Carnaval'] ?? null,
        $holidays['Carnaval Día 2'] ?? null,
        $holidays['Paso a la Inmortalidad del General Martín Miguel de Güemes'] ?? null,
        $holidays['Paso a la Inmortalidad del General José de San Martín'] ?? null,
        $holidays['Día del Respeto a la Diversidad Cultural'] ?? null,
        $holidays['Día de la Soberanía Nacional'] ?? null,
    ])->toBe($dates);
})->with([
    [2021, ['2021-02-15', '2021-02-16', '2021-06-21', '2021-08-16', '2021-10-11', '2021-11-20']],
    [2022, ['2022-02-28', '2022-03-01', '2022-06-17', '2022-08-15', '2022-10-10', '2022-11-20']],
    [2023, ['2023-02-20', '2023-02-21', '2023-06-17', '2023-08-21', '2023-10-16', '2023-11-20']],
    [2024, ['2024-02-12', '2024-02-13', '2024-06-17', '2024-08-17', '2024-10-12', '2024-11-18']],
    [2025, ['2025-03-03', '2025-03-04', '2025-06-16', '2025-08-17', '2025-10-10', '2025-11-24']],
]);
