<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Countries\Country;
use Spatie\Holidays\Countries\Greece;
use Spatie\Holidays\Holidays;

afterEach(function () {
    CarbonImmutable::setTestNow();
});

it('can calculate hellenic holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'gr', year: 2024)->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('resolves ISO and EU codes to the same Greek holidays', function (string $code, int $year) {
    $country = Country::findOrFail($code);

    expect($country)->toBeInstanceOf(Greece::class)
        ->and($country->countryCode())->toBe('gr')
        ->and(Holidays::has($code))->toBeTrue()
        ->and(Holidays::for($code, $year)->get())->toEqual(Holidays::for(Greece::make(), $year)->get());
})->with(['gr', 'el', 'GR', 'EL'])->with([2024, 2025]);

it('moves Labour Day out of the Easter week at any time of day', function (string $now, int $year, string $date) {
    CarbonImmutable::setTestNow($now);

    $holidays = Holidays::for(country: 'gr', year: $year)->get();

    expect(findDate($holidays, 'Πρωτομαγιά')?->format('Y-m-d'))->toBe($date);
})->with([
    'midnight' => '2024-01-01 00:00:00',
    'afternoon' => '2024-01-01 14:30:00',
])->with([
    [2021, '2021-05-04'],
    [2024, '2024-05-07'],
    [2025, '2025-05-01'],
    [2027, '2027-05-04'],
]);
