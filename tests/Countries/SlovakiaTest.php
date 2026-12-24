<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate slovak holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'sk')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('can calculate slovak holidays 2025', function () {
    CarbonImmutable::setTestNow('2025-01-01');

    $holidays = Holidays::for(country: 'sk')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('has no day off on may 8 and september 15 in 2026', function (int $year, bool $expected) {
    $holidays = Holidays::for(country: 'sk', year: $year);

    expect($holidays->isHoliday("{$year}-05-08"))->toBe($expected);
    expect($holidays->isHoliday("{$year}-09-15"))->toBe($expected);
})->with([
    [2025, true],
    [2026, false],
    [2027, true],
]);
