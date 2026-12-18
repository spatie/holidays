<?php

namespace Spatie\Holidays\Concerns;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

trait HasObservedHolidays
{
    protected function weekendToNextMonday(CarbonInterface $date): ?CarbonImmutable
    {
        if ($date->isWeekend()) {
            return $date->next('monday')->toImmutable();
        }

        return null;
    }

    protected function sundayToNextMonday(CarbonInterface $date): ?CarbonImmutable
    {
        if ($date->isSunday()) {
            return $date->next('monday')->toImmutable();
        }

        return null;
    }

    protected function observedChristmasDay(CarbonInterface $christmasDay): ?CarbonImmutable
    {
        return match ($christmasDay->dayOfWeek) {
            CarbonInterface::SATURDAY => $christmasDay->next('monday')->toImmutable(),
            CarbonInterface::SUNDAY => $christmasDay->next('tuesday')->toImmutable(),
            default => null,
        };
    }

    protected function observedBoxingDay(CarbonInterface $boxingDay): ?CarbonImmutable
    {
        return match ($boxingDay->dayOfWeek) {
            CarbonInterface::SATURDAY => $boxingDay->next('monday')->toImmutable(),
            CarbonInterface::SUNDAY => $boxingDay->next('tuesday')->toImmutable(),
            default => null,
        };
    }
}
