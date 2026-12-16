<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Countries\Canada;
use Spatie\Holidays\Exceptions\InvalidRegion;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\Holidays;

it('can calculate canadian holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ca')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('can calculate ontario holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(Canada::make('CA-ON'))->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

// Dates as published for 2026 by each province's or territory's employment standards office.
it('matches the official 2026 list of each province and territory', function (string $region, array $expected) {
    $holidays = Holidays::for('ca', year: 2026, region: $region)->get();

    expect(array_map(fn (Holiday $holiday) => $holiday->date->format('m-d'), $holidays))
        ->toBe($expected);
})->with([
    'Alberta' => ['CA-AB', ['01-01', '02-16', '04-03', '05-18', '07-01', '09-07', '10-12', '11-11', '12-25']],
    'British Columbia' => ['CA-BC', ['01-01', '02-16', '04-03', '05-18', '07-01', '08-03', '09-07', '09-30', '10-12', '11-11', '12-25']],
    'Manitoba' => ['CA-MB', ['01-01', '02-16', '04-03', '05-18', '07-01', '09-07', '09-30', '10-12', '12-25']],
    'New Brunswick' => ['CA-NB', ['01-01', '02-16', '04-03', '07-01', '08-03', '09-07', '11-11', '12-25']],
    'Newfoundland and Labrador' => ['CA-NL', ['01-01', '04-03', '07-01', '09-07', '11-11', '12-25']],
    'Nova Scotia' => ['CA-NS', ['01-01', '02-16', '04-03', '07-01', '09-07', '12-25']],
    'Northwest Territories' => ['CA-NT', ['01-01', '04-03', '05-18', '06-21', '07-01', '08-03', '09-07', '09-30', '10-12', '11-11', '12-25']],
    'Nunavut' => ['CA-NU', ['01-01', '04-03', '05-18', '07-01', '07-09', '08-03', '09-07', '09-30', '10-12', '11-11', '12-25']],
    'Ontario' => ['CA-ON', ['01-01', '02-16', '04-03', '05-18', '07-01', '09-07', '10-12', '12-25', '12-26']],
    'Prince Edward Island' => ['CA-PE', ['01-01', '02-16', '04-03', '07-01', '09-07', '09-30', '11-11', '12-25']],
    'Quebec' => ['CA-QC', ['01-01', '04-03', '05-18', '06-24', '07-01', '09-07', '10-12', '12-25']],
    'Saskatchewan' => ['CA-SK', ['01-01', '02-16', '04-03', '05-18', '07-01', '08-03', '09-07', '10-12', '11-11', '12-25']],
    'Yukon' => ['CA-YT', ['01-01', '04-03', '05-18', '06-21', '07-01', '08-17', '09-07', '09-30', '10-12', '11-11', '12-25']],
]);

it('marks province-specific holidays as regional', function () {
    $holidays = Holidays::for('ca', year: 2026, region: 'CA-ON')->get();

    $familyDay = array_values(array_filter($holidays, fn (Holiday $holiday) => $holiday->name === 'Family Day'))[0];
    $newYear = array_values(array_filter($holidays, fn (Holiday $holiday) => $holiday->name === "New Year's Day"))[0];

    expect($familyDay->region)->toBe('CA-ON')
        ->and($familyDay->type->value)->toBe('regional')
        ->and($newYear->region)->toBeNull();
});

it('observes british columbia family day on the second monday of february before 2019', function () {
    expect(findDate(Holidays::for('ca', year: 2018, region: 'CA-BC')->get(), 'Family Day'))
        ->toEqual(CarbonImmutable::create(2018, 2, 12))
        ->and(findDate(Holidays::for('ca', year: 2019, region: 'CA-BC')->get(), 'Family Day'))
        ->toEqual(CarbonImmutable::create(2019, 2, 18))
        ->and(findDate(Holidays::for('ca', year: 2012, region: 'CA-BC')->get(), 'Family Day'))
        ->toBeNull();
});

it('only includes provincial truth and reconciliation days from the year they were legislated', function () {
    expect(Holidays::for('ca', year: 2023, region: 'CA-MB')->isHoliday('2023-09-30'))->toBeFalse()
        ->and(Holidays::for('ca', year: 2024, region: 'CA-MB')->isHoliday('2024-09-30'))->toBeTrue()
        ->and(Holidays::for('ca', year: 2022, region: 'CA-BC')->isHoliday('2022-09-30'))->toBeFalse()
        ->and(Holidays::for('ca', year: 2023, region: 'CA-BC')->isHoliday('2023-09-30'))->toBeTrue();
});

it('only includes territorial holidays from the year they became general holidays', function () {
    expect(Holidays::for('ca', year: 2019, region: 'CA-NU')->isHoliday('2019-07-09'))->toBeFalse()
        ->and(Holidays::for('ca', year: 2020, region: 'CA-NU')->isHoliday('2020-07-09'))->toBeTrue()
        ->and(Holidays::for('ca', year: 2016, region: 'CA-YT')->isHoliday('2016-06-21'))->toBeFalse()
        ->and(Holidays::for('ca', year: 2017, region: 'CA-YT')->isHoliday('2017-06-21'))->toBeTrue()
        ->and(Holidays::for('ca', year: 2001, region: 'CA-NT')->isHoliday('2001-06-21'))->toBeFalse()
        ->and(Holidays::for('ca', year: 2002, region: 'CA-NT')->isHoliday('2002-06-21'))->toBeTrue();
});

it('moves canada day to july 2 when july 1 is a sunday in the regional calendars', function () {
    $quebec = Holidays::for('ca', year: 2018, region: 'CA-QC');

    expect($quebec->getName('2018-07-02'))->toBe('Canada Day')
        ->and($quebec->isHoliday('2018-07-01'))->toBeFalse()
        ->and(Holidays::for('ca', year: 2019, region: 'CA-QC')->getName('2019-07-01'))->toBe('Canada Day')
        ->and(Holidays::for('ca', year: 2018)->getName('2018-07-01'))->toBe('Canada Day');
});

it('calls july 1 memorial day in newfoundland and labrador', function () {
    $holidays = Holidays::for('ca', year: 2026, region: 'CA-NL')->get();

    expect(findDate($holidays, 'Memorial Day'))->toEqual(CarbonImmutable::create(2026, 7, 1))
        ->and(findDate($holidays, 'Canada Day'))->toBeNull();
});

it('throws for an unknown canadian region', function () {
    Holidays::for('ca', region: 'CA-XX');
})->throws(InvalidRegion::class);
