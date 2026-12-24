<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate philippine holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ph')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();

});

it('celebrates Bonifacio Day on November 30, and on November 27 in 2023', function (string $date) {
    $holidays = Holidays::for(country: 'ph', year: (int) substr($date, 0, 4));

    expect(findDate($holidays->get(), 'Bonifacio Day')?->format('Y-m-d'))->toBe($date)
        ->and($holidays->getName($date))->toBe('Bonifacio Day');
})->with(['2023-11-27', '2024-11-30', '2025-11-30', '2026-11-30', '2027-11-30']);
