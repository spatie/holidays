<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\Holidays;

it('can calculate dominican republic holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'do')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('moves the dominican holidays to a monday as law 139-97 says', function (int $year, array $expectedDates) {
    $holidays = Holidays::for(country: 'do', year: $year)->get();

    $dates = array_map(fn (Holiday $holiday): string => $holiday->date->format('Y-m-d'), $holidays);

    expect($dates)->toBe($expectedDates);
})->with([
    // 1 May is a Sunday, so Monday is off.
    [2022, [
        '2022-01-01', '2022-01-10', '2022-01-21', '2022-01-24', '2022-02-27', '2022-04-15', '2022-05-02',
        '2022-06-16', '2022-08-15', '2022-09-24', '2022-11-06', '2022-12-25',
    ]],
    // A presidential term starts on Friday 16 August, so that holiday doesn't move.
    [2024, [
        '2024-01-01', '2024-01-06', '2024-01-21', '2024-01-29', '2024-02-27', '2024-03-29', '2024-04-29',
        '2024-05-30', '2024-08-16', '2024-09-24', '2024-11-04', '2024-12-25',
    ]],
    [2026, [
        '2026-01-01', '2026-01-05', '2026-01-21', '2026-01-26', '2026-02-27', '2026-04-03', '2026-05-04',
        '2026-06-04', '2026-08-16', '2026-09-24', '2026-11-09', '2026-12-25',
    ]],
]);

it('does not move the dominican holidays before law 139-97', function () {
    $holidays = Holidays::for(country: 'do', year: 1996)->get();

    expect(findDate($holidays, 'Día de Duarte')?->format('Y-m-d'))->toBe('1996-01-26')
        ->and(findDate($holidays, 'Día del Trabajo')?->format('Y-m-d'))->toBe('1996-05-01')
        ->and(findDate($holidays, 'Día de la Constitución')?->format('Y-m-d'))->toBe('1996-11-06');
});
