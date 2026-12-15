<?php

namespace Spatie\Holidays\Tests\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate andorra holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'ad')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});

it('celebrates the Immaculate Conception on December 8 instead of November 8', function (int $year) {
    $holidays = Holidays::for(country: 'ad', year: $year);

    expect(findDate($holidays->get(), 'Immaculada Concepció')?->format('Y-m-d'))->toBe("{$year}-12-08")
        ->and($holidays->getName("{$year}-12-08"))->toBe('Immaculada Concepció')
        ->and($holidays->isHoliday("{$year}-12-08"))->toBeTrue()
        ->and($holidays->getName("{$year}-11-08"))->toBeNull()
        ->and($holidays->isHoliday("{$year}-11-08"))->toBeFalse();
})->with([2024, 2025, 2026]);
