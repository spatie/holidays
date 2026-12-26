# Calculate public holidays for a country

[![Latest Version on Packagist](https://img.shields.io/packagist/v/spatie/holidays.svg?style=flat-square)](https://packagist.org/packages/spatie/holidays)
[![Tests](https://github.com/spatie/holidays/actions/workflows/run-tests.yml/badge.svg)](https://github.com/spatie/holidays/actions/workflows/run-tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/spatie/holidays.svg?style=flat-square)](https://packagist.org/packages/spatie/holidays)

This package can calculate public holidays for a country.

```php
use Spatie\Holidays\Holidays;

$holidays = Holidays::for('be')->get();

$holidays[0]->name; // 'Nieuwjaar'
$holidays[0]->date; // CarbonImmutable('2024-01-01')
$holidays[0]->type; // HolidayType::National
```

## Support us

[<img src="https://spatie.be/github-ad-image/holidays.jpg" width="419px" />](https://spatie.be/github-ad-click/holidays)

We invest a lot of resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require spatie/holidays
```

This package requires PHP 8.4+.

Korean holidays (`kr`) require ICU 53 or newer for the Korean lunar calendar. You can check your ICU version with `php -r 'echo INTL_ICU_VERSION;'`.

## Supported countries

We support the countries listed in [this directory](https://github.com/spatie/holidays/tree/main/src/Countries). If you want to add a country, please create a pull request. See [Adding a new country](#adding-a-new-country) for a guide.

China (`cn`) supports 2024–2027 and returns every day of the [holiday periods announced by the State Council](https://english.www.gov.cn/policies/latestreleases/202611/06/content_WS6aed74dcc6d00ca5f9a0e22e.html) under the name of its holiday, so a period includes the weekends and adjusted days off inside it. The 2024 New Year period began on 30 December 2023, and only 1 January is returned for it. The weekend days that the yearly notice turns into working days to make up for a period are not listed and are not flagged in any way. Names are in Chinese; pass the `en` locale for English. If the gov.cn pages do not open from abroad, they open through a VPN with a mainland China IP address.

Saudi Arabia (`sa`) supports 2020–2037 and returns the statutory private-sector holidays under [Article 24 of the Saudi Labor Law's implementing regulations](https://www.hrsd.gov.sa/en/knowledge-centre/articles/322). Eid dates follow the Umm al-Qura calendar. Eid al-Fitr leave begins the day after 29 Ramadan, which may be before 1 Shawwal. Public-sector and banking holiday periods, and employer-specific compensatory days off, are not included.

Taiwan (`tw`) follows the [DGPA government-office calendar](https://data.gov.tw/dataset/14718) for 2020–2027, including compensatory and adjusted days off as `HolidayType::Observed`. Ordinary weekends and make-up working Saturdays are not listed. Holidays sharing a date are returned separately. This is not a private-sector employment calendar; for example, Labor Day was already a workers' holiday before it became a government-office holiday in 2026.

Outside 2020–2027, Taiwan retains its legacy calculation for compatibility. It returns only New Year's Day, Peace Memorial Day, Children's Day, National Day, the first three days of Lunar New Year, Dragon Boat Festival and Mid-Autumn Festival. It omits Lunar New Year's Eve, Tomb Sweeping Day, compensatory days and the holidays introduced by the [2025 reform](https://law.moj.gov.tw/LawClass/LawAll.aspx?pcode=D0020095). Those years are not complete official calendars.

Thailand (`th`) supports 2022–2027 and returns the [holidays of financial institutions announced by the Bank of Thailand](https://www.bot.or.th/en/financial-institutions-holiday.html), including the special holidays that the Cabinet adds to a year. A holiday on a weekend keeps its date, and its substitution day is added as `HolidayType::Observed`. A weekend holiday that got no substitution day is not listed, because no announcement names it. Holidays for one area only, the Eid and Chinese New Year holidays of the southern provinces, and government-office holidays that banks do not observe are not included. Names are in Thai, following the official text of the announcements; pass the `en` locale for English.

The United Arab Emirates (`ae`) supports 2022–2037. Years 2022–2026 follow the dates the government announced for the private sector, including moved and added days off. Later years are estimates: Islamic dates follow the Umm al-Qura calendar, actual dates depend on moon sighting, and the Cabinet may move holidays other than the two Eids. Extra days granted to government employees only are not included.

## Usage

You can get all holidays for a country by using the `get` method. It returns an array of `Holiday` objects.

```php
use Spatie\Holidays\Holidays;

$holidays = Holidays::for('be')->get();

foreach ($holidays as $holiday) {
    $holiday->name; // 'Nieuwjaar'
    $holiday->date; // CarbonImmutable instance
    $holiday->type; // HolidayType::National
}
```

You can pass a country instance or an [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements) code:

```php
use Spatie\Holidays\Countries\Belgium;

$holidays = Holidays::for(Belgium::make())->get();
$holidays = Holidays::for('be')->get();
```

For Greece, use the ISO code `gr`. The EU abbreviation `el` remains supported as an alias, and both codes are case-insensitive. `Greece::countryCode()` now returns `gr` instead of `el`; update any code that relies on the previous return value.

The `Holiday` object implements `JsonSerializable`:

```php
json_encode($holidays[0]);
// {"name":"Nieuwjaar","date":"2024-01-01","type":"national","region":null}
```

### Getting holidays for a specific year

```php
$holidays = Holidays::for(country: 'be', year: 2024)->get();
```

### Getting holidays between two dates

The `getInRange` method returns all holidays between two dates (inclusive). Dates are swappable — the lower date is always used as the start.

```php
$holidays = Holidays::for('be')->getInRange('2024-01-01', '2024-12-31');
```

You can also use shorthand formats:

```php
$holidays = Holidays::for('be')->getInRange('2024', '2025');     // full years
$holidays = Holidays::for('be')->getInRange('2024-06', '2025-05'); // year-month
```

### Getting holidays in a specific language

```php
$holidays = Holidays::for(country: 'be', locale: 'fr')->get();
```

If no translation file exists for the given locale, the original holiday names are returned.

### Regional holidays

Some countries have region-specific holidays. You can pass a region code to the `for` method:

```php
$holidays = Holidays::for('de', year: 2024, region: 'DE-BW')->get();
```

Or use the country class directly:

```php
use Spatie\Holidays\Countries\Germany;

$holidays = Holidays::for(Germany::make('DE-BW'), year: 2024)->get();
```

To discover which regions a country supports:

```php
use Spatie\Holidays\Countries\Germany;

Germany::regions(); // ['DE-BW', 'DE-BY', 'DE-BE', ...]
```

Portugal uses municipal holidays. Its regions are the municipalities, identified by `PT-` followed by their DICO code (distrito + concelho) as published by the INE:

```php
$holidays = Holidays::for('pt', year: 2024, region: 'PT-1106')->get(); // Lisboa
```

All 308 municipalities are supported. These are municipal DICO codes, not ISO 3166-2 district codes. Without a region, only national holidays are returned. Holidays applying to the whole autonomous region of Madeira or the Azores are not currently included.

Canada uses ISO 3166-2 codes for its provinces and territories (`CA-ON`, `CA-QC`, `CA-BC`, ...). With a region, you get that province's or territory's statutory holidays as listed in its employment standards legislation. Without a region, you get the Canada-wide list:

```php
$holidays = Holidays::for('ca', year: 2024, region: 'CA-ON')->get();
```

Countries that support regions: Australia, Bosnia and Herzegovina, Brazil, Canada, France, Germany, Malaysia, Portugal, Spain, Switzerland.

### Determining if a date is a holiday

```php
Holidays::for('be')->isHoliday('2024-01-01'); // true
```

### Determining if today is a holiday

```php
Holidays::for('be')->isTodayHoliday(); // true or false
```

### Getting upcoming holidays

```php
$holidays = Holidays::for('be')->getUpcoming(3);

// Returns the next 3 upcoming holidays
foreach ($holidays as $holiday) {
    echo $holiday->date; // CarbonImmutable
    echo $holiday->name;
}
```

### Getting long weekends

```php
$longWeekends = Holidays::for('de', 2024)->getLongWeekends();

// With custom minimum days (default: 4)
$longWeekends = Holidays::for('de', 2024)->getLongWeekends(3);

foreach ($longWeekends as $weekend) {
    echo $weekend->startDate; // First day of the long weekend
    echo $weekend->endDate;   // Last day of the long weekend
    echo $weekend->dayCount;  // Number of days
    echo $weekend->holidays;  // Array of Holiday objects
}
```

### Getting the name of a holiday

```php
Holidays::for('be')->getName('2024-01-01'); // 'Nieuwjaar'
```

### Determining whether a country is supported

```php
Holidays::has('be'); // true
Holidays::has('unknown'); // false
```

## Adding a new country

This is a community driven package. If you find any errors, please create a pull request with the fix, or at least open an issue.

### Basic country

Create a new class in `src/Countries` that extends `Country`. At minimum, you need to implement `countryCode()` and `allHolidays()`:

```php
use Spatie\Holidays\Countries\Country;
use Spatie\Holidays\Holiday;
use Spatie\Holidays\HolidayType;

class MyCountry extends Country
{
    public function countryCode(): string
    {
        return 'xx'; // ISO 3166-1 alpha-2 code
    }

    protected function allHolidays(int $year): array
    {
        return [
            Holiday::national("New Year's Day", "{$year}-01-01"),
            Holiday::national('Christmas', "{$year}-12-25"),
        ];
    }
}
```

The `Holiday::national()` helper accepts both strings and `CarbonImmutable` instances. For Easter-based holidays, use the `easter()` or `orthodoxEaster()` helpers:

```php
protected function allHolidays(int $year): array
{
    $easter = $this->easter($year);

    return [
        Holiday::national('Good Friday', $easter->subDays(2)),
        Holiday::national('Easter Monday', $easter->addDay()),
    ];
}
```

For relative dates, use `CarbonImmutable::parse()`:

```php
Holiday::national('Labor Day', CarbonImmutable::parse("first monday of September {$year}"));
```

If your country defines holidays in a non-English language, override `defaultLocale()`:

```php
protected function defaultLocale(): string
{
    return 'de';
}
```

### Register your country

In `src/CountryRegistry.php`, add your ISO country code and country class to the `MAP` constant.

### Regional holidays

If your country has region-specific holidays, implement the `HasRegions` interface:

```php
use Spatie\Holidays\Contracts\HasRegions;
use Spatie\Holidays\Exceptions\InvalidRegion;

class MyCountry extends Country implements HasRegions
{
    protected function __construct(protected ?string $region = null)
    {
        if ($region !== null && ! in_array($region, static::regions())) {
            throw InvalidRegion::notFound($region);
        }
    }

    public static function regions(): array
    {
        return ['XX-A', 'XX-B', 'XX-C'];
    }

    public function region(): ?string
    {
        return $this->region;
    }

    protected function allHolidays(int $year): array
    {
        return array_merge(
            $this->nationalHolidays($year),
            $this->regionHolidays($year),
        );
    }

    protected function regionHolidays(int $year): array
    {
        return match ($this->region) {
            'XX-A' => ['Regional Day' => CarbonImmutable::createFromDate($year, 6, 1)],
            default => [],
        };
    }
}
```

### Observed holidays

If your country moves holidays that fall on a weekend to the next weekday, use the `HasObservedHolidays` trait:

```php
use Spatie\Holidays\Concerns\HasObservedHolidays;
use Spatie\Holidays\Holiday;

class MyCountry extends Country
{
    use HasObservedHolidays;

    protected function allHolidays(int $year): array
    {
        $holidays = [
            Holiday::national("New Year's Day", "{$year}-01-01"),
        ];

        // Example: if New Year's Day falls on a weekend, add an observed day
        $newYear = $this->sundayToNextMonday($holidays[0]->date);
        if ($newYear !== null) {
            $holidays[] = Holiday::observed("New Year's Day (Observed)", $newYear);
        }

        return $holidays;
    }
}
```

The trait provides these methods (each returns `null` if no shift applies):

- `weekendToNextMonday(CarbonInterface $date)` — shifts Saturday/Sunday to Monday
- `sundayToNextMonday(CarbonInterface $date)` — shifts Sunday to Monday
- `observedChristmasDay(CarbonInterface $date)` — Saturday to Monday, Sunday to Tuesday
- `observedBoxingDay(CarbonInterface $date)` — Saturday to Monday, Sunday to Tuesday

### Holiday types

The `Holiday` class supports different holiday types:

```php
use Spatie\Holidays\Holiday;
use Spatie\Holidays\HolidayType;

Holiday::national('New Year', "{$year}-01-01");              // Default type
Holiday::regional('Regional Day', "{$year}-06-01", 'XX-RE'); // With region
Holiday::religious('Easter', $easterDate);                   // Religious holidays
Holiday::observed('Observed Day', $observedDate);             // Observed holidays
Holiday::banked('Bank Holiday', "{$year}-12-25");           // Bank holidays
```

Available types in `HolidayType` enum: `National`, `Regional`, `Religious`, `Observed`, `Banked`.

### Calendar systems

For countries that use Islamic, Chinese, Indian, or Nepali calendar dates, use the corresponding calendar trait. These traits rely on precomputed lookup tables defined as `protected const` arrays on your country class:

```php
use Spatie\Holidays\Calendars\IslamicCalendar;
use Spatie\Holidays\Contracts\Islamic;

class MyCountry extends Country implements Islamic
{
    use IslamicCalendar;

    protected const eidAlFitr = [
        2024 => '04-10',
        2025 => '03-30',
        // ...
    ];

    protected const eidAlAdha = [
        2024 => '06-16',
        2025 => '06-06',
        // ...
    ];
}
```

Countries with lookup tables must declare their supported year range:

```php
protected function supportedYearRange(): array
{
    return [2024, 2037]; // [min, max] based on your lookup data
}
```

For multi-day holidays (like Eid), use `convertPeriods()` to expand a `CarbonPeriod` into individual named days:

```php
$this->convertPeriods('Eid al-Fitr', $year, $this->eidAlFitr($year)[0], includeEve: true);
```

Available calendar traits: `IslamicCalendar`, `ChineseCalendar`, `IndianCalendar`, `NepaliCalendar`.

### Translations

To add translations for a country, create a JSON file at `lang/{countryCode}/{locale}/holidays.json`:

```json
{
    "New Year's Day": "Jour de l'An",
    "Christmas": "Noël"
}
```

The keys must match the holiday names returned by `allHolidays()`.

### Testing

1. Create a test file in `tests/Countries/`:

```php
use Carbon\CarbonImmutable;
use Spatie\Holidays\Holidays;

it('can calculate my country holidays', function () {
    CarbonImmutable::setTestNow('2024-01-01');

    $holidays = Holidays::for(country: 'xx')->get();

    expect($holidays)
        ->toBeArray()
        ->not()->toBeEmpty();

    expect(formatDates($holidays))->toMatchSnapshot();
});
```

2. Run `vendor/bin/pest --update-snapshots` to generate the snapshot.
3. Verify the generated snapshot in `tests/.pest/snapshots/` is correct.

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Upgrading

Please see [UPGRADING](UPGRADING.md) for how to upgrade to a new major version.

## Contributing

Please see [CONTRIBUTING](https://github.com/spatie/.github/blob/main/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Niels Vanpachtenbeke](https://github.com/Nielsvanpach)
- [Freek Van der Herten](https://github.com/freekmurze)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
