<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate hungarian holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'hu')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();

});

it('includes christmas eve as a hungarian holiday since 2026', function () {
    $holidays = formatDates(Holidays::for(country: 'hu', year: 2026)->get());

    expect($holidays)->toContain(['name' => 'Szenteste', 'date' => '2026-12-24']);
});

it('does not include christmas eve as a hungarian holiday before 2026', function () {
    $holidays = formatDates(Holidays::for(country: 'hu', year: 2025)->get());

    expect(array_column($holidays, 'date'))->not()->toContain('2025-12-24');
});
