<?php

namespace Spatie\Holidays\Calendars;

use Carbon\CarbonImmutable;
use DateTimeZone;
use IntlDateFormatter;
use Spatie\Holidays\Countries\Country;

/** @mixin Country */
trait ChineseCalendar
{
    protected string $chineseCalendarTimezone = 'Asia/Shanghai';

    private ?IntlDateFormatter $formatter = null;

    public function setChineseCalendarTimezone(string $chineseCalendarTimezone): static
    {
        if ($this->chineseCalendarTimezone !== $chineseCalendarTimezone) {
            $this->chineseCalendarTimezone = $chineseCalendarTimezone;
            $this->formatter = null;
        }

        return $this;
    }

    protected function chineseToGregorianDate(string $input, int $year): CarbonImmutable
    {
        return (new CarbonImmutable)
            ->setTimestamp((int) $this->getFormatter()->parse("{$year}-{$input}"))
            ->setTimezone(new DateTimeZone($this->chineseCalendarTimezone));
    }

    protected function chineseNewYear(int $year): CarbonImmutable
    {
        $date = $this->chineseNewYearDates()[$year] ?? null;

        if ($date === null) {
            return $this->chineseToGregorianDate('01-01', $year);
        }

        return new CarbonImmutable("{$year}-{$date}", $this->chineseCalendarTimezone);
    }

    /**
     * Chinese New Year in the years ICU gets wrong. The new moon is then less than eight
     * minutes away from midnight in China, and ICU's calculation isn't that exact.
     *
     * @see https://www.hko.gov.hk/en/gts/time/conversion.htm
     *
     * @return array<int, string>
     */
    protected function chineseNewYearDates(): array
    {
        return [
            2027 => '02-06',
            2030 => '02-03',
        ];
    }

    protected function getFormatter(): IntlDateFormatter
    {
        return $this->formatter ??= new IntlDateFormatter(
            'zh-CN@calendar=chinese',
            IntlDateFormatter::SHORT,
            IntlDateFormatter::NONE,
            $this->chineseCalendarTimezone,
            IntlDateFormatter::TRADITIONAL
        );
    }
}
