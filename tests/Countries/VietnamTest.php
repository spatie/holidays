<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate vietnamese holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'vn')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('adds the holidays of 27 July and 24 November from their first year', function (int $year, ?string $warInvalidsDay, ?string $cultureDay) {
    $holidays = Holidays::for(country: 'vn', year: $year, locale: 'en')->get();

    expect(findDate($holidays, 'National Gratitude Day - War Invalids and Martyrs Day')?->format('Y-m-d'))->toBe($warInvalidsDay)
        ->and(findDate($holidays, 'Vietnam Culture Day')?->format('Y-m-d'))->toBe($cultureDay);
})->with([
    [2025, null, null],
    [2026, null, '2026-11-24'],
    [2027, '2027-07-27', '2027-11-24'],
]);

it('can calculate the Lunar New Year holiday', function ($year, $expectedHoliday) {
    CarbonImmutable::setTestNow("{$year}-01-01");

    $holidays = Holidays::for(country: 'vn')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    $lunarNewYearHoliday = array_map(fn ($date) => $date['date'], formatDates($holidays));

    expect($lunarNewYearHoliday)->toContain(...$expectedHoliday);
})->with([
    [2023, ['2023-01-20', '2023-01-21', '2023-01-22', '2023-01-23', '2023-01-24', '2023-01-25', '2023-01-26']],
    [2022, ['2022-01-30', '2022-01-31', '2022-02-01', '2022-02-02', '2022-02-03', '2022-02-04', '2022-02-05']],
    [2021, ['2021-02-10', '2021-02-11', '2021-02-12', '2021-02-13', '2021-02-14', '2021-02-15', '2021-02-16']],
    [2020, ['2020-01-23', '2020-01-24', '2020-01-25', '2020-01-26', '2020-01-27', '2020-01-28', '2020-01-29']],
    [2019, ['2019-02-03', '2019-02-04', '2019-02-05', '2019-02-06', '2019-02-07', '2019-02-08', '2019-02-08']],
]);

it('can calculate the holiday of independence', function ($year, $expectedHoliday) {
    CarbonImmutable::setTestNow("{$year}-01-01");

    $holidays = Holidays::for(country: 'vn')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    $dates = array_map(fn ($date) => $date['date'], formatDates($holidays));

    expect($dates)->toContain(...$expectedHoliday);
})->with([
    [2023, ['2023-09-01', '2023-09-02']],
    [2022, ['2022-09-01', '2022-09-02']],
    [2021, ['2021-09-02', '2021-09-03']],
]);
