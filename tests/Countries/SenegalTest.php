<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Exceptions\InvalidYear;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\Holidays;
use Spatie\Holidays\HolidayType;

it('can calculate senegal holidays', function (int $year) {
    CarbonImmutable::setTestNow('2026-01-01');

    $holidays = Holidays::for(country: 'sn', year: $year)->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
})->with([2025, 2026, 2027]);

it('uses the islamic dates announced in senegal', function (int $year, array $expectedDates) {
    $holidays = Holidays::for(country: 'sn', year: $year)->get();

    foreach ($expectedDates as $name => $date) {
        expect(findDate($holidays, $name)?->format('Y-m-d'))->toBe($date);
    }
})->with([
    [2025, [
        'Korité' => '2025-03-31',
        'Tabaski' => '2025-06-07',
        'Tamxarit' => '2025-07-06',
        'Grand Magal de Touba' => '2025-08-13',
        'Maouloud' => '2025-09-05',
    ]],
    [2026, [
        'Korité' => '2026-03-21',
        'Tabaski' => '2026-05-28',
        'Tamxarit' => '2026-06-26',
        'Grand Magal de Touba' => '2026-08-02',
        'Maouloud' => '2026-08-26',
    ]],
]);

it('adds the monday after a tabaski on a sunday', function () {
    $observed = Holidays::for(country: 'sn', year: 2030)->get(HolidayType::Observed);

    expect(formatDates($observed))->toBe([
        ['name' => 'Lendemain de la Tabaski', 'date' => '2030-04-15'],
    ]);
});

it('does not add a monday after the other holidays on a sunday', function () {
    $senegal = Holidays::for(country: 'sn', year: 2026);

    expect($senegal->isHoliday('2026-08-02'))->toBeTrue()
        ->and($senegal->isHoliday('2026-08-03'))->toBeFalse()
        ->and($senegal->isHoliday('2026-11-01'))->toBeTrue()
        ->and($senegal->isHoliday('2026-11-02'))->toBeFalse();
});

it('includes both korité holidays when they fall in the same year', function () {
    $korite = array_filter(
        Holidays::for(country: 'sn', year: 2033)->get(),
        fn (Holiday $holiday): bool => $holiday->name === 'Korité',
    );

    expect(array_column(formatDates(array_values($korite)), 'date'))->toBe(['2033-01-03', '2033-12-23']);
});

it('only includes the special holiday of 19 january in 2026', function () {
    expect(Holidays::for(country: 'sn', year: 2026)->isHoliday('2026-01-19'))->toBeTrue()
        ->and(Holidays::for(country: 'sn', year: 2027)->isHoliday('2027-01-19'))->toBeFalse();
});

it('can translate senegal holidays to english', function () {
    $holidays = Holidays::for(country: 'sn', year: 2026, locale: 'en')->get();

    expect(findDate($holidays, 'Independence Day')?->format('Y-m-d'))->toBe('2026-04-04')
        ->and(findDate($holidays, 'Tabaski (Eid al-Adha)')?->format('Y-m-d'))->toBe('2026-05-28');
});

it('rejects years outside the supported range', function (int $year) {
    Holidays::for(country: 'sn', year: $year)->get();
})->with([2024, 2038])->throws(InvalidYear::class);
