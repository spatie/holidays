<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate finnish holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'fi')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();

});

it('can get finnish holidays in swedish', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'fi', locale: 'sv')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();

});

it('calculates All Saints\' Day', function (int $year, string $date) {
    expect(Holidays::for(country: 'fi', year: $year)->getName($date))->toBe('Pyhäinpäivä');
})->with([
    [2026, '2026-10-31'],
    [2025, '2025-11-01'],
    [2027, '2027-11-06'],
]);
