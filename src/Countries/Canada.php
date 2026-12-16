<?php

namespace Spatie\Holidays\Countries;

use Carbon\CarbonImmutable;
use Spatie\Holidays\Contracts\HasRegions;
use Spatie\Holidays\Exceptions\InvalidRegion;
use Spatie\Holidays\Holiday;

class Canada extends Country implements HasRegions
{
    protected function __construct(protected ?string $region = null)
    {
        if ($region !== null && ! in_array($region, static::regions())) {
            throw InvalidRegion::notFound($region);
        }
    }

    /** @return array<string> */
    public static function regions(): array
    {
        return [
            'CA-AB', 'CA-BC', 'CA-MB', 'CA-NB', 'CA-NL', 'CA-NS', 'CA-NT',
            'CA-NU', 'CA-ON', 'CA-PE', 'CA-QC', 'CA-SK', 'CA-YT',
        ];
    }

    public function region(): ?string
    {
        return $this->region;
    }

    public function countryCode(): string
    {
        return 'ca';
    }

    protected function allHolidays(int $year): array
    {
        if ($this->region !== null) {
            return $this->regionHolidays($year);
        }

        return array_merge([
            Holiday::national("New Year's Day", "{$year}-01-01"),
            Holiday::national('Canada Day', "{$year}-07-01"),
            Holiday::national('Civic Holiday', CarbonImmutable::parse("first monday of August {$year}")),
            Holiday::national('Labour Day', CarbonImmutable::parse("first monday of September {$year}")),
            Holiday::national('National Day for Truth and Reconciliation', "{$year}-09-30"),
            Holiday::national('Remembrance Day', "{$year}-11-11"),
            Holiday::national('Christmas Day', "{$year}-12-25"),
            Holiday::national('Boxing Day', "{$year}-12-26"),
        ], $this->variableHolidays($year));
    }

    /** @return array<Holiday> */
    protected function variableHolidays(int $year): array
    {
        $easter = $this->easter($year);

        return [
            Holiday::national('Victoria Day', $this->victoriaDay($year)),
            Holiday::national('Good Friday', $easter->subDays(2)),
            Holiday::national('Easter Monday', $easter->addDay()),
            Holiday::national('Thanksgiving', $this->thanksgiving($year)),
        ];
    }

    /**
     * The statutory (general, public or paid) holidays of each province and
     * territory, as listed by its employment standards legislation. Days every
     * jurisdiction observes are national; the others are regional.
     *
     * @return array<Holiday>
     */
    protected function regionHolidays(int $year): array
    {
        /** @var string $region */
        $region = $this->region;

        $regional = fn (string $name, CarbonImmutable|string $date): Holiday => Holiday::regional($name, $date, $region);

        $holidays = [
            Holiday::national("New Year's Day", "{$year}-01-01"),
            Holiday::national('Good Friday', $this->easter($year)->subDays(2)),
            // The federal Holidays Act moves Canada Day to July 2 when July 1 is a Sunday.
            // Newfoundland and Labrador observes July 1 as Memorial Day.
            Holiday::national($region === 'CA-NL' ? 'Memorial Day' : 'Canada Day', $this->canadaDay($year)),
            Holiday::national('Labour Day', CarbonImmutable::parse("first monday of September {$year}")),
            Holiday::national('Christmas Day', "{$year}-12-25"),
        ];

        $thirdMondayOfFebruary = CarbonImmutable::parse("third monday of February {$year}");
        $firstMondayOfAugust = CarbonImmutable::parse("first monday of August {$year}");
        $victoriaDay = $regional('Victoria Day', $this->victoriaDay($year));
        $thanksgiving = $regional('Thanksgiving', $this->thanksgiving($year));
        $remembranceDay = $regional('Remembrance Day', "{$year}-11-11");
        $truthAndReconciliation = fn (int $since): array => $year >= $since
            ? [$regional('National Day for Truth and Reconciliation', "{$year}-09-30")]
            : [];

        $regionHolidays = match ($region) {
            // https://www.alberta.ca/general-holidays-pay
            'CA-AB' => [
                ...($year >= 1990 ? [$regional('Family Day', $thirdMondayOfFebruary)] : []),
                $victoriaDay,
                $thanksgiving,
                $remembranceDay,
            ],
            // https://www2.gov.bc.ca/gov/content/employment-business/employment-standards-advice/employment-standards/statutory-holidays
            'CA-BC' => [
                ...match (true) {
                    $year >= 2019 => [$regional('Family Day', $thirdMondayOfFebruary)],
                    $year >= 2013 => [$regional('Family Day', CarbonImmutable::parse("second monday of February {$year}"))],
                    default => [],
                },
                $victoriaDay,
                $regional('B.C. Day', $firstMondayOfAugust),
                ...$truthAndReconciliation(2023),
                $thanksgiving,
                $remembranceDay,
            ],
            // https://www.gov.mb.ca/labour/standards/doc,gen-holidays-after-april-30-07,factsheet.html
            'CA-MB' => [
                ...($year >= 2008 ? [$regional('Louis Riel Day', $thirdMondayOfFebruary)] : []),
                $victoriaDay,
                ...($year >= 2024 ? [$regional('Orange Shirt Day', "{$year}-09-30")] : []),
                $thanksgiving,
            ],
            // https://www.gnb.ca/en/topic/jobs-workplaces/labour-market-workforce/employment-standards/holiday-vacation.html
            'CA-NB' => [
                ...($year >= 2018 ? [$regional('Family Day', $thirdMondayOfFebruary)] : []),
                $regional('New Brunswick Day', $firstMondayOfAugust),
                $remembranceDay,
            ],
            // https://www.gov.nl.ca/gs/files/Your-Rights-At-Work.pdf
            'CA-NL' => [
                $remembranceDay,
            ],
            // https://novascotia.ca/lae/employmentrights/holidaypay.asp
            // Remembrance Day falls under the separate Remembrance Day Act and is not a paid holiday.
            'CA-NS' => [
                ...($year >= 2015 ? [$regional('Nova Scotia Heritage Day', $thirdMondayOfFebruary)] : []),
            ],
            // https://www.ece.gov.nt.ca/en/services/employment-standards/frequently-asked-questions
            'CA-NT' => [
                $victoriaDay,
                ...($year >= 2002 ? [$regional('National Indigenous Peoples Day', "{$year}-06-21")] : []),
                $regional('Civic Holiday', $firstMondayOfAugust),
                ...$truthAndReconciliation(2022),
                $thanksgiving,
                $remembranceDay,
            ],
            // https://www.gov.nu.ca/en/employment-training-and-career-development/labour-and-employment-standards-nunavut
            'CA-NU' => [
                $victoriaDay,
                ...($year >= 2020 ? [$regional('Nunavut Day', "{$year}-07-09")] : []),
                $regional('Civic Holiday', $firstMondayOfAugust),
                ...$truthAndReconciliation(2022),
                $thanksgiving,
                $remembranceDay,
            ],
            // https://www.ontario.ca/document/your-guide-employment-standards-act-0/public-holidays
            'CA-ON' => [
                ...($year >= 2008 ? [$regional('Family Day', $thirdMondayOfFebruary)] : []),
                $victoriaDay,
                $thanksgiving,
                $regional('Boxing Day', "{$year}-12-26"),
            ],
            // https://www.princeedwardisland.ca/en/information/workforce-and-advanced-learning/paid-holidays
            'CA-PE' => [
                ...match (true) {
                    $year >= 2010 => [$regional('Islander Day', $thirdMondayOfFebruary)],
                    $year === 2009 => [$regional('Islander Day', CarbonImmutable::parse("second monday of February {$year}"))],
                    default => [],
                },
                ...$truthAndReconciliation(2022),
                $remembranceDay,
            ],
            // https://www.cnesst.gouv.qc.ca/en/working-conditions/leave/statutory-holidays/statutory-holidays
            // Employers may give Easter Monday instead of Good Friday.
            'CA-QC' => [
                $regional("National Patriots' Day", $this->victoriaDay($year)),
                $regional('Quebec National Holiday', "{$year}-06-24"),
                $thanksgiving,
            ],
            // https://www.saskatchewan.ca/business/employment-standards/public-statutory-holidays/list-of-saskatchewan-public-holidays
            'CA-SK' => [
                ...($year >= 2007 ? [$regional('Family Day', $thirdMondayOfFebruary)] : []),
                $victoriaDay,
                $regional('Saskatchewan Day', $firstMondayOfAugust),
                $thanksgiving,
                $remembranceDay,
            ],
            // https://yukon.ca/en/find-yukon-statutory-holiday
            'CA-YT' => [
                $victoriaDay,
                ...($year >= 2017 ? [$regional('National Indigenous Peoples Day', "{$year}-06-21")] : []),
                $regional('Discovery Day', CarbonImmutable::parse("third monday of August {$year}")),
                ...$truthAndReconciliation(2023),
                $thanksgiving,
                $remembranceDay,
            ],
            default => [],
        };

        return array_merge($holidays, $regionHolidays);
    }

    protected function canadaDay(int $year): CarbonImmutable
    {
        $julyFirst = $this->createDate('Y-m-d', "{$year}-07-01")->startOfDay();

        return $julyFirst->isSunday() ? $julyFirst->addDay() : $julyFirst;
    }

    // The Monday preceding May 25
    protected function victoriaDay(int $year): CarbonImmutable
    {
        return CarbonImmutable::createFromDate($year, 5, 25)->previous('Monday')->toImmutable();
    }

    protected function thanksgiving(int $year): CarbonImmutable
    {
        return CarbonImmutable::parse("second monday of October {$year}");
    }
}
