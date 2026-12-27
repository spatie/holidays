<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate bangladesh holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'bd')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('can calculate bangladesh holidays in English', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'bd', locale: 'en')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('can calculate bangladesh holidays in Bangla', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'bd', locale: 'bn')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('reflects 2024 and 2025 national holiday changes in Bangladesh', function () {
    $holidays2023 = array_column(formatDates(Holidays::for(country: 'bd', year: 2023)->get()), 'date', 'name');
    expect($holidays2023)
        ->toHaveKey('Birthday of Sheikh Mujibur Rahman', '2023-03-17')
        ->toHaveKey('National Mourning Day', '2023-08-15')
        ->not()->toHaveKey('July Mass Uprising Day');

    $holidays2024 = array_column(formatDates(Holidays::for(country: 'bd', year: 2024)->get()), 'date', 'name');
    expect($holidays2024)
        ->toHaveKey('Birthday of Sheikh Mujibur Rahman', '2024-03-17')
        ->not()->toHaveKey('National Mourning Day')
        ->not()->toHaveKey('July Mass Uprising Day');

    $holidays2025 = array_column(formatDates(Holidays::for(country: 'bd', year: 2025)->get()), 'date', 'name');
    expect($holidays2025)
        ->not()->toHaveKey('Birthday of Sheikh Mujibur Rahman')
        ->not()->toHaveKey('National Mourning Day')
        ->toHaveKey('July Mass Uprising Day', '2025-08-05');

    $holidays2026 = array_column(formatDates(Holidays::for(country: 'bd', year: 2026)->get()), 'date', 'name');
    expect($holidays2026)
        ->not()->toHaveKey('Birthday of Sheikh Mujibur Rahman')
        ->not()->toHaveKey('National Mourning Day')
        ->toHaveKey('July Mass Uprising Day', '2026-08-05');
});
