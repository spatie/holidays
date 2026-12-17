<?php

use Carbon\CarbonImmutable;
use Spatie\Holidays\Contracts\HasRegions;
use Spatie\Holidays\Countries\Belgium;
use Spatie\Holidays\Countries\Germany;
use Spatie\Holidays\Countries\Netherlands;
use Spatie\Holidays\Exceptions\InvalidCountry;
use Spatie\Holidays\Exceptions\InvalidRegion;
use Spatie\Holidays\Exceptions\InvalidYear;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\Holidays;

it('can get all holidays of the current year', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(Belgium::make())->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect($holidays[0])->toBeInstanceOf(Holiday::class);
    expect($holidays[0]->name)->toBe('Nieuwjaar');
    expect($holidays[0]->date->format('Y-m-d'))->toBe('2024-01-01');
});

it('can get holidays of other years', function (string $year) {
    $holidays = Holidays::for(Belgium::make(), year: $year)->get();

    expect($holidays[0]->name)->toBe('Nieuwjaar');
    expect($holidays[0]->date->format('Y-m-d'))->toBe("{$year}-01-01");
})->with(
    ['2023'],
    ['2024'],
    ['2025'],
);

it('can get all holidays of another year and a specific country', function () {
    $holidays = Holidays::for(Netherlands::make(), year: 2020)->get();

    expect($holidays)->toContainElement(function (Holiday $holiday) {
        return $holiday->name === 'Bevrijdingsdag'
            && $holiday->date->format('Y-m-d') === '2020-05-05';
    });
});

it('cannot get all holidays of an unknown country code', function () {
    Holidays::for(country: 'unknown');
})->throws(InvalidCountry::class);

it('cannot get holidays for years before supported range', function () {
    Holidays::for(country: 'tr', year: 1969)->get();
})->throws(InvalidYear::class, 'Only years between 1970 and 2037 are supported for tr.');

it('cannot get holidays for years after supported range', function () {
    Holidays::for(country: 'tr', year: 2038)->get();
})->throws(InvalidYear::class, 'Only years between 1970 and 2037 are supported for tr.');

it('can get holidays for any year when country has no year limit', function () {
    $holidays = Holidays::for(country: 'be', year: 2050)->get();

    expect($holidays)->toBeArray()->not()->toBeEmpty();
});

it('can see if a date is a holiday', function () {
    $result = Holidays::for(Belgium::make())->isHoliday('2024-01-01');
    expect($result)->toBeTrue();

    $result = Holidays::for(Belgium::make())->isHoliday('2024-01-02');
    expect($result)->toBeFalse();
});

it('can see if a date is a holiday when passing Carbon', function () {
    $result = Holidays::for(Belgium::make())->isHoliday(CarbonImmutable::parse('2024-01-01'));
    expect($result)->toBeTrue();

    $result = Holidays::for(Belgium::make())->isHoliday(CarbonImmutable::parse('2024-01-02'));
    expect($result)->toBeFalse();
});

it('can see if a name is a holiday', function () {
    $result = Holidays::for('be')->isHoliday('2024-01-01');
    expect($result)->toBeTrue();

    $result = Holidays::for('be')->isHoliday('2024-01-02');
    expect($result)->toBeFalse();
});

it('can get the holiday name of a date', function () {
    $result = Holidays::for('be')->getName(CarbonImmutable::parse('2024-01-01'));
    expect($result)->toBe('Nieuwjaar');

    $result = Holidays::for('be')->getName(CarbonImmutable::parse('2024-01-02'));
    expect($result)->toBeNull();
});

it('finds a holiday observed in the year before', function () {
    // 1 January 2022 is a Saturday, so the United States observe New Year's Day on Friday 31 December 2021.
    $holidays = Holidays::for('us');

    expect($holidays->isHoliday('2021-12-31'))->toBeTrue()
        ->and($holidays->getName('2021-12-31'))->toBe("New Year's Day")
        ->and(array_map(
            fn (Holiday $holiday): string => $holiday->date->format('Y-m-d'),
            $holidays->getInRange('2021-12-01', '2021-12-31'),
        ))->toBe(['2021-12-24', '2021-12-31']);
});

it('looks up the last date of a country with a year limit', function () {
    // Singapore's holidays are known up to 2027, so 2028 can't be calculated.
    expect(Holidays::for('sg')->isHoliday('2027-12-25'))->toBeTrue()
        ->and(Holidays::for('sg')->getName('2027-12-31'))->toBeNull()
        ->and(Holidays::for('sg')->getInRange('2027-12-01', '2027-12-31'))->toHaveCount(1);
});

it('can get all holidays between two dates', function (string|CarbonImmutable $from, string|CarbonImmutable $to, int $expectedCount, string $firstName, string $lastName) {
    $holidays = Holidays::for('be')->getInRange($from, $to);

    expect($holidays)->toBeArray();
    expect($holidays)->toHaveCount($expectedCount);
    expect($holidays[0])->toBeInstanceOf(Holiday::class);
    expect($holidays[0]->name)->toBe($firstName);
    expect(end($holidays)->name)->toBe($lastName);
})->with([
    ['2020', '2024', 50, 'Nieuwjaar', 'Kerstmis'],
    ['2024', '2020', 50, 'Nieuwjaar', 'Kerstmis'],
    ['2024-12', '2024-01', 10, 'Nieuwjaar', 'Kerstmis'],
    ['2024-12-01', '2024-01', 9, 'Nieuwjaar', 'Wapenstilstand'],
    ['2024-12-01', '2024', 1, 'Kerstmis', 'Kerstmis'],
    ['2024-06', '2025-05', 9, 'Nationale Feestdag', 'OLH Hemelvaart'],
    ['2023-06-01', '2024-05-30', 10, 'Nationale Feestdag', 'Pinkstermaandag'],
    ['2024-05-30', '2023-06-01', 10, 'Nationale Feestdag', 'Pinkstermaandag'],
    [CarbonImmutable::parse('2023-06-01'), CarbonImmutable::parse('2024-05-30'), 10, 'Nationale Feestdag', 'Pinkstermaandag'],
    [CarbonImmutable::parse('2023-06-01'), '2024-05', 10, 'Nationale Feestdag', 'Pinkstermaandag'],
]);

it('can get the country is supported', function () {
    $result = Holidays::has(country: 'be');
    expect($result)->toBeTrue();

    $result = Holidays::has(country: 'unknown');
    expect($result)->toBeFalse();
});

it('can get translated holiday names', function () {
    $result = Holidays::for(country: 'be', year: 2020, locale: 'fr')->get();

    expect($result)->toBeArray();
    expect($result[0]->name)->toBe('Jour de l\'An');
});

it('default when the locale file is missing', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'be', locale: 'en')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect($holidays[0]->name)->toBe('Nieuwjaar');
    expect($holidays[0]->date->format('Y-m-d'))->toBe('2024-01-01');
});

it('can pass a region through Holidays::for()', function () {
    $holidays = Holidays::for('de', year: 2024, region: 'DE-BW')->get();

    expect($holidays)->toBeArray()->not()->toBeEmpty();

    $names = array_map(fn (Holiday $h) => $h->name, $holidays);
    expect($names)->toContain('Heilige Drei Könige');
});

it('throws for invalid region through Holidays::for()', function () {
    Holidays::for('de', year: 2024, region: 'INVALID');
})->throws(InvalidRegion::class);

it('can discover regions from a country that implements HasRegions', function () {
    $regions = Germany::regions();

    expect($regions)
        ->toBeArray()
        ->toContain('DE-BW')
        ->toContain('DE-BY')
        ->toContain('DE-BE');
});

it('can check if a country implements HasRegions', function () {
    expect(Germany::make())->toBeInstanceOf(HasRegions::class);
    expect(Belgium::make())->not->toBeInstanceOf(HasRegions::class);
});

it('can json serialize holidays', function () {
    $holidays = Holidays::for(Belgium::make(), year: 2024)->get();

    $json = json_encode($holidays[0]);

    expect($json)->toBeString();

    $decoded = json_decode($json, true);

    expect($decoded)->toBe([
        'name' => 'Nieuwjaar',
        'date' => '2024-01-01',
        'type' => 'national',
        'region' => null,
    ]);
});

it('can check if today is a holiday', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $result = Holidays::for('be')->isTodayHoliday();
    expect($result)->toBeTrue();

    CarbonImmutable::setTestNow('2024-01-02');

    $result = Holidays::for('be')->isTodayHoliday();
    expect($result)->toBeFalse();
});

it('can get upcoming holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for('be', 2024)->getUpcoming(3);

    expect($holidays)->toHaveCount(3);
    expect($holidays[0]->name)->toBe('Nieuwjaar');
    expect($holidays[1]->name)->toBe('Paasmaandag');
    expect($holidays[2]->name)->toBe('Dag van de Arbeid');
});

it('can get upcoming holidays across years', function () {
    CarbonImmutable::setTestNow('2024-12-25');

    $holidays = Holidays::for('be', 2024)->getUpcoming(3);

    expect($holidays)->toHaveCount(3);
    expect($holidays[0]->name)->toBe('Kerstmis');
    expect($holidays[1]->date->year)->toBe(2025);
    expect($holidays[1]->name)->toBe('Nieuwjaar');
});

it('can get long weekends', function () {
    $longWeekends = Holidays::for('de', 2024)->getLongWeekends();

    expect($longWeekends)->toHaveCount(1);
    expect($longWeekends[0]->startDate->format('Y-m-d'))->toBe('2024-03-29');
    expect($longWeekends[0]->endDate->format('Y-m-d'))->toBe('2024-04-01');
    expect($longWeekends[0]->dayCount)->toBe(4);
    expect($longWeekends[0]->holidays)->toHaveCount(2);
});

it('can get long weekends with custom minimum days', function () {
    $longWeekends = Holidays::for('be', 2024)->getLongWeekends(10);

    expect($longWeekends)->toHaveCount(1);
    expect($longWeekends[0]->startDate->format('Y-m-d'))->toBe('2024-11-01');
    expect($longWeekends[0]->endDate->format('Y-m-d'))->toBe('2024-11-11');
});

it('returns empty array when no long weekends exist', function () {
    $longWeekends = Holidays::for('be', 2024)->getLongWeekends();

    expect($longWeekends)->toBeEmpty();
});

it('can json serialize long weekends', function () {
    $longWeekends = Holidays::for('de', 2024)->getLongWeekends();

    $json = json_encode($longWeekends[0]);

    expect($json)->toBeString();

    $decoded = json_decode($json, true);

    expect($decoded['startDate'])->toBe('2024-03-29');
    expect($decoded['endDate'])->toBe('2024-04-01');
    expect($decoded['dayCount'])->toBe(4);
    expect($decoded['holidays'])->toHaveCount(2);
});
