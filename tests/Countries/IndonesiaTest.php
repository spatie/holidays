<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate Indonesia holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'id')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('can calculate Tahun Baru Imlek in years ICU gets wrong', function (int $year, string $expectedDate) {
    $holidays = Holidays::for(country: 'id', year: $year)->get();

    expect(findDate($holidays, 'Tahun Baru Imlek')?->format('Y-m-d'))->toBe($expectedDate);
})->with([
    [2027, '2027-02-06'],
    [2030, '2030-02-03'],
]);
