<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\Holidays;

it('can calculate united arab emirates holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ae')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('matches the announced holidays', function (int $year, array $expectedDates) {
    CarbonImmutable::setTestNow('2024-01-01 12:34:56');

    $holidays = Holidays::for(country: 'ae', year: $year)->get();

    $dates = array_map(fn (Holiday $holiday): string => $holiday->date->format('Y-m-d'), $holidays);

    expect($dates)->toBe($expectedDates);
})->with([
    [2022, [
        '2022-01-01', '2022-04-30', '2022-05-01', '2022-05-02', '2022-05-03', '2022-05-04', '2022-07-08', '2022-07-09', '2022-07-10', '2022-07-11', '2022-07-30', '2022-10-08', '2022-12-01', '2022-12-02', '2022-12-03',
    ]],
    [2023, [
        '2023-01-01', '2023-04-20', '2023-04-21', '2023-04-22', '2023-04-23', '2023-06-27', '2023-06-28', '2023-06-29', '2023-06-30', '2023-07-21', '2023-09-29', '2023-12-02', '2023-12-03', '2023-12-04',
    ]],
    [2024, [
        '2024-01-01', '2024-04-08', '2024-04-09', '2024-04-10', '2024-04-11', '2024-04-12', '2024-06-15', '2024-06-16', '2024-06-17', '2024-06-18', '2024-07-07', '2024-09-15', '2024-12-02', '2024-12-03',
    ]],
    [2025, [
        '2025-01-01', '2025-03-30', '2025-03-31', '2025-04-01', '2025-06-05', '2025-06-06', '2025-06-07', '2025-06-08', '2025-06-27', '2025-09-05', '2025-12-01', '2025-12-02',
    ]],
    [2026, [
        '2026-01-01', '2026-03-19', '2026-03-20', '2026-03-21', '2026-03-22', '2026-05-26', '2026-05-27', '2026-05-28', '2026-05-29', '2026-06-15', '2026-08-28', '2026-12-02', '2026-12-03',
    ]],
]);

it('can calculate every supported year', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    foreach (range(2022, 2037) as $year) {
        expect(Holidays::for(country: 'ae', year: $year)->get())->not()->toBeEmpty();
    }
});

it('includes both eid al-fitr holidays when they fall in the same year', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ae', year: 2033)->get();

    $eidAlFitr = array_filter($holidays, fn (Holiday $holiday): bool => str_starts_with($holiday->name, 'Eid al-Fitr'));

    expect($eidAlFitr)->toHaveCount(8);
});

it('can translate united arab emirates holidays to arabic', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ae', year: 2025, locale: 'ar')->get();

    expect(findDate($holidays, 'وقفة عرفة')?->format('Y-m-d'))->toBe('2025-06-05')
        ->and(findDate($holidays, 'اليوم الوطني')?->format('Y-m-d'))->toBe('2025-12-01');
});
