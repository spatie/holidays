# Changelog

All notable changes to `holidays` will be documented in this file.

## 2.10.3 - 2026-12-24

### Fixed

- Move the UK spring bank holiday from 30 May to 2 June in 2022 for England, Wales, Scotland and Northern Ireland. Keep the Platinum Jubilee holiday on 3 June. Thanks to @tathankochi in #375.
- Correct Bonifacio Day in the Philippines to 30 November, preserving the move to 27 November in 2023. Thanks to @princewagan in #376.

Verified against [GOV.UK's bank holiday calendar](https://www.gov.uk/bank-holidays.json), [Proclamation 90](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/2/96092), and the official Philippine calendars for [2024](https://pco.gov.ph/news_releases/regular-holidays-special-non-working-days-for-2024-bared), [2025](https://www.officialgazette.gov.ph/nationwide-holidays/2025), [2026](https://www.officialgazette.gov.ph/nationwide-holidays/2026) and [2027](https://pco.gov.ph/news_releases/pbbm-declares-2027-regular-and-special-holidays).

This patch is built on tag 2.10.2 and contains only #375, #376, their regression tests, and changelog updates. Unrelated runtime changes on main, including Greece's country-code change, are excluded. Other historical Philippine holiday moves remain outside this fix.

**Full changelog:** https://github.com/spatie/holidays/compare/2.10.2...2.10.3

## 2.10.2 - 2026-12-18

### Fixed

- Calculate Christmas and Boxing Day substitute holidays, and January 2 substitute holidays in Scotland and New Zealand, independently of Carbon's locale. English results and existing holiday rules remain unchanged. Thanks to @manch1915 in #374.

This patch is built on tag 2.10.1 and contains only #374 and its regression tests. Unrelated changes on main, including Greece's country-code change, are excluded.

**Full changelog:** https://github.com/spatie/holidays/compare/2.10.1...2.10.2

## 2.10.1 - 2026-12-17

### Fixed

- Include complete months and years when shorthand date ranges are reversed. Exact-date and Carbon inputs remain supported. Thanks to @manch1915 in #373.
- Find holidays observed in a neighbouring year through `isHoliday()`, `getName()` and `getInRange()`, including US New Year's Day observed on December 31 and a second Islamic holiday occurrence in one Gregorian year. Keep current-year name precedence and skip unsupported neighbouring years without accepting unsupported requested years. Thanks to @codemaster844 in #372.
- Skip the Easter holidays when moving Bulgarian weekend holidays to substitute weekdays. Preserve the existing protected method signature for country subclasses. Thanks to @codemaster844 in #371.

This patch is built on tag 2.10.0 and contains only these three fixes, their regression tests, and changelog updates. Unrelated runtime changes on main, including Greece's country-code change, are excluded.

**Full changelog:** https://github.com/spatie/holidays/compare/2.10.0...2.10.1

## 2.10.0 - 2026-12-16

### Added

- Add China (`cn`) holidays for 2024–2027 from State Council announcements, including the announced multi-day breaks. Make-up working weekends are not holidays. Thanks to @dbsparkle in #358.
- Add Thailand (`th`) holidays for 2022–2027 using the Bank of Thailand financial-institution calendar, with Thai names, English translations, special holidays and announced substitution days. This is not the government-office calendar. Thanks to @dbsparkle in #357.
- Add all 13 Canadian provinces and territories using `CA-*` region codes. Regional queries return their statutory holiday lists; queries without a region keep the existing Canada-wide behavior. Includes Sunday Canada Day and holiday-introduction boundaries. Thanks to @jaspertey in #364.
- Add Korea's substitute holidays, including the 2014, 2021 and 2023 rule changes, and Labour Day and Constitution Day under the 2026 rules. Thanks to @wonjangcloud9 in #360.

### Fixed

- Calculate Western and Orthodox Easter at midnight instead of inheriting the current time. This fixes Greece's Labour Day adjustment when it falls during Easter week. Thanks to @codemaster844 in #368, with exact-date regression tests in #370.
- Stop Mexico's date-only holidays from shifting to the previous day through timezone conversion. Use December 1 for presidential transitions through 2018 and October 1 from 2024. Thanks to @codemaster844 in #369.

### Compatibility and release scope

This minor release is built on tag 2.9.6, with the reviewed changes cherry-picked onto `release/2.10.0`. It retains all earlier reviewed changes from #350–#367 that were already present in 2.9.6, and adds the remaining PRs above plus the PHP 8.6 CI matrix from #353. Greece's country-code change in #343 is excluded: `Greece::countryCode()` still returns `el`, and `el` remains its lookup code.

China and Thailand reject years outside their documented ranges. Their tables need new official announcements before those ranges can grow. Regional-only Thai bank holidays are not included. Greek Labour Day adjustments for future years remain subject to ministerial decisions.

Thanks also to @MohannadElemary (#350), @egbavou (#351), @YazidKHALDI (#352), @bardrop (#362, #365), @manch1915 (#366) and @freekmurze (#353, #363, #367, #370), and to @dbsparkle and @wonjangcloud9 for their earlier fixes retained in this release.

**Full changelog:** https://github.com/spatie/holidays/compare/2.9.6...2.10.0

## 2.9.6 - 2026-12-15

### Fixes

- Correct Finland's All Saints' Day when October 31 falls on a Saturday, including 2026. The holiday is the Saturday between October 31 and November 6, as specified by the [University of Helsinki Almanac Office](https://almanakka.helsinki.fi/en/flag-days-and-holidays). Regression tests cover October 31, November 1 and November 6 through the holiday list, name lookup and holiday lookup, and reject an adjacent Saturday. (#366)

This patch is based on 2.9.5 and contains only the Finland fix and its tests. Other unreleased changes on main, including Greece's country-code change from `el` to `gr`, are not included.

**Full diff:** https://github.com/spatie/holidays/compare/2.9.5...2.9.6

## 2.9.5 - 2026-12-15

### Fixes

- Correct Andorra's Immaculate Conception holiday from November 8 to December 8, matching the [Andorran government's official calendar](https://www.govern.ad/ca/w/s-aprova-el-calendari-laboral-per-al-2026). Includes regression coverage for 2024, 2025 and 2026 through the holiday list, name lookup and holiday lookup. (#365, #367)

This patch is based on 2.9.4 and contains only the Andorra fix and its tests. Other unreleased changes on main, including Greece's country-code change from `el` to `gr`, are not included.

**Full diff:** https://github.com/spatie/holidays/compare/2.9.4...2.9.5

## 2.9.4 - 2026-11-30

### Fixes

- Use ICU's Korean lunar calendar for Korean holidays, correcting Seollal, Buddha's Birthday and Chuseok when their dates differ from the Chinese calendar. Includes regression tests and a README note that Korean holidays require ICU 53 or newer. (#361)
- Correct Orthodox Easter dates before 1900 and after 2099 by accounting for the changing Julian-to-Gregorian calendar offset. Includes century-boundary regression tests. (#362, #363)

This patch is based on 2.9.3 and contains only these fixes and their tests and documentation. Other unreleased changes on main, including the Greece country-code change from `el` to `gr`, are not included.

**Full diff:** https://github.com/spatie/holidays/compare/2.9.3...2.9.4

## 2.9.3 - 2026-11-18

### Fixed

- Correct Korea Christmas (크리스마스) from December 15 to December 25, as specified in Article 2(10) of the [official Korean holiday regulations](https://www.law.go.kr/LSW//lsLinkCommonInfo.do?lsJoLnkSeq=1033028575).
- Add public-API regression coverage for 2023, 2024 and 2026, including rejection of the incorrect December 15 date.

Thanks to @wonjangcloud9 in https://github.com/spatie/holidays/pull/359.

This non-breaking patch builds on 2.9.2 and includes only the Korea Christmas correction and its tests. Unrelated unreleased changes on main are excluded. Release-tree validation: 807 tests / 3,507 assertions, strict Composer validation, PHPStan, Pint, and all tag CI checks passed.

**Full changelog:** https://github.com/spatie/holidays/compare/2.9.2...2.9.3

## 2.9.2 - 2026-11-13

### Taiwan holiday corrections

- Use the official DGPA government-office calendar for 2020–2027, including compensatory and adjusted days off. Make-up working Saturdays and ordinary weekends are not holidays.
- Correct Lunar New Year 2027, add missing festival days and the 2025–2026 holiday changes, and retain separate holidays when dates overlap.
- Classify the day before Lunar New Year’s Eve as an adjusted day off in 2023–2025 and a national holiday from 2026. Add English translations.
- Document that years outside 2020–2027 retain the incomplete legacy calculation for compatibility. This is a government-office calendar, not a private-sector employment calendar.

Thanks to @dbsparkle for #355.

This patch builds on 2.9.1 and retains its Japan corrections. Unrelated unreleased changes on main are not included.

**Full changelog:** https://github.com/spatie/holidays/compare/2.9.1...2.9.2

## 2.9.1 - 2026-11-13

### Fixed

- Correct Japan's equinoxes, the Emperor's Birthday transition, Mountain Day's introduction, the 2019 accession holidays, and the Olympic-year dates in 2020 and 2021.
- Include substitute holidays and days between national holidays as observed holidays.
- Preserve Japan's existing `variableHolidays()` extension hook for subclasses.

The calendar matches all 372 holiday dates published by the Cabinet Office for 2007–2027. Earlier years are not reproduced exactly. Future equinox dates are estimates until officially announced.

Thanks to @dbsparkle in https://github.com/spatie/holidays/pull/356.

This patch release is based on 2.9.0 and includes only the Japan corrections. Unrelated unreleased changes on main are excluded. Release-tree validation: 778 tests / 3,190 assertions, Composer validation, PHPStan, Pint, and tag CI.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.9.0...2.9.1

## 2.9.0 - 2026-11-13

### Added

- Add Singapore (`sg`) public holidays for 2020 through 2027 using dates published by the Ministry of Manpower.
- Include observed holidays following Sunday public holidays, retaining the original dates and skipping dates that are already public holidays.
- Cover all supported years, Sunday collisions, Saturday holidays and unsupported-year boundaries.

Polling Day and one-off declarations are not included. Years outside 2020–2027 throw `InvalidYear`; future years require updated published dates.

Thanks to @dbsparkle in https://github.com/spatie/holidays/pull/354.

This backward-compatible minor release is based on 2.8.2 and includes only the Singapore addition. It excludes the unrelated, unreleased Greece country-code changes on main. Release-tree validation: 744 tests / 3,133 assertions, strict Composer validation, PHPStan and Pint. Tag CI passed before publication.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.8.2...2.9.0

## 2.8.2 - 2026-11-04

### Fixed

- Correct Moroccan Mawlid dates to September 28–29 in 2023 and August 25–26 in 2026, following Ministry of Habous moon-sighting announcements.
- Correct Moroccan Islamic New Year 2024 to July 7.
- Keep Eid al-Fitr 2023 on April 22–23; April 21 was not the announced Moroccan date.

### Added

- Add Moroccan Unity Day (Aid Al Wahda) on October 31 from 2026, with Arabic and French translations. The Royal Office announced it on November 4, 2025, and the implementing holiday decrees followed in 2026; it is not backdated to October 2025.
- Add source-derived date, second-day name, type-filter, translation and year-boundary regression coverage.

Existing public holiday names, National classification/filtering, translation values, protected variableHolidays() hook and year/calculation behavior are preserved. No breaking API changes. Dates outside the verified corrections retain the existing calculation and should not be treated as newly verified official Moroccan announcements.

Sources: [Royal Office](https://maroc.ma/en/news/his-majesty-king-proclaims-october-31-unity-day-statement-royal-office), [implementing decrees](https://www.cg.gov.ma/fr/node/12714), [Mawlid 2023 primary announcement](https://www.habous.gov.ma/%D9%85%D8%B1%D8%A7%D9%82%D8%A8%D8%A9-%D8%A7%D9%84%D8%A3%D9%87%D9%84%D8%A9-4/18850-%D9%81%D8%A7%D8%AA%D8%AD-%D8%B1%D8%A8%D9%8A%D8%B9-%D8%A7%D9%84%D8%A3%D9%88%D9%84-1445%D9%87%D9%80-%D8%A7%D9%84%D8%A3%D8%AD%D8%AF-17-%D8%B3%D8%A8%D8%AA%D9%85%D8%A8%D8%B1-2023-%D9%88%D8%B9%D9%8A%D8%AF-%D8%A7%D9%84%D9%85%D9%88%D9%84%D8%AF-%D8%A7%D9%84%D9%86%D8%A8%D9%88%D9%8A-%D8%A7%D9%84%D8%AE%D9%85%D9%8A%D8%B3-28-%D8%B3%D8%A8%D8%AA%D9%85%D8%A8%D8%B1.html), [New Year 2024 ministry announcement via MAP](https://fr.le360.ma/societe/le-1er-moharram-1446-correspondra-au-dimanche-7-juillet-2024_EISFYPSRSVHEXPTDUM5NJWICF4/), [Mawlid 2026 ministry announcement via Le Matin](https://lematin.ma/nation/aid-al-mawlid-annabaoui-celebre-au-maroc-le-mardi-25-aout/360884), [Fitr 2023 ministry announcement via Le Matin](https://lematin.ma/express/2023/id-al-fitr-celebre-samedi-22-avril-maroc/389065.html).

Thanks to @YazidKHALDI in https://github.com/spatie/holidays/pull/352.

This isolated patch release is based on 2.8.1 and excludes the unrelated unreleased Greece country-code changes on main. It preserves the existing Spatie-hosted README image. Local release-tree validation: 730 tests / 3,112 assertions, PHPStan, Pint, strict Composer validation, platform checks and security audit. All tag CI checks passed before publication.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.8.1...2.8.2

## 2.8.1 - 2026-10-26

### Fixed

- Correct Benin traditional-religions festival dates: 10 January from 1998 through 2024, then the second Friday of January and the preceding Thursday from 2025.
- Correct Ascension to Easter plus 39 days and keep Easter-based dates independent of the current time and timezone.
- Remove the duplicated festival entry and incorrectly added extra Ramadan and Tabaski days.
- Preserve existing holiday names, including their historical spelling and day labels, and retain the protected getIslamicHolidays() signature and prepareHolidays() extension hook for subclasses.
- Add public name-compatibility and custom multi-day/year-boundary regression coverage.

Thanks to @egbavou in https://github.com/spatie/holidays/pull/351.

No breaking API changes. Holiday-date corrections intentionally change previously incorrect calendar results. Existing Islamic date tables are unchanged; discrepancies with local announcements remain outside this fix.

This release is based on 2.8.0 and excludes the unrelated, unreleased Greece country-code change on main.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.8.0...2.8.1

## 2.8.0 - 2026-10-26

### Added

- Support Spain regional holidays for 2027 across all 19 supported regions, following the official BOE calendar. Thanks to @MohannadElemary in https://github.com/spatie/holidays/pull/350.
- Cover substitute holidays and Sunday exclusions with regression tests.

No breaking changes. This release is based on 2.7.2 and intentionally excludes the unrelated, unreleased Greece country-code change on main. Island-specific and municipal holidays remain outside the regional API scope.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.7.2...2.8.0

## 2.7.2 - 2026-10-19

### Fixed

- Fix Matariki dates shifting with the current time of day, and ensure the holiday is included in single-day date ranges. Thanks to @FoxbyteMB for #345.
- Add regression coverage across morning/evening times and UTC, Auckland, and Los Angeles timezones, with isolated test state.

### Development

- Require Pest 5.3.3 while retaining PHP 8.4 and 8.5 test coverage.

No breaking changes. This bugfix release intentionally excludes the unrelated Greece country-code change currently on main.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.7.1...2.7.2

## 2.7.1 - 2026-10-19

### Fixed

- Date the coronation bank holiday on 8 May 2023 and preserve the Early May bank holiday on 1 May for Wales, England, and Northern Ireland. Thanks to @SashaMIT for #344.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.7.0...2.7.1

## 2.7.0 - 2026-10-19

### Added

- Add Portuguese municipal holidays for all 308 municipalities using `PT-<DICO>` region codes. National-only queries remain unchanged. Thanks to @rfcmarques for #349.
- Document the municipal scope and distinguish DICO codes from ISO district codes; autonomous-region-wide holidays are not included.

### Fixed

- Avoid a duplicate municipal holiday for Vizela and apply Ponte de Lima's March 4 holiday only from 2025, preserving its earlier September date.

### Testing and tooling

- Verify all municipality codes and add cross-year movable-date coverage, including council-confirmed Povoação and Lajes das Flores dates.
- Use stable development dependencies and check PHP 8.4/8.5 with lowest/current dependencies, PHPStan, Pint, and strict Composer validation.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.6.0...2.7.0

## 2.6.0 - 2026-10-19

### Added

- Add Saudi Arabia (`sa`) public holidays for 2020–2037 using the Umm al-Qura calendar, including Founding Day from 2022, National Day, Eid al-Fitr, Arafat Day, and Eid al-Adha. Both Eid al-Fitr periods in 2033 are supported. Arabic translations are included. Thanks to @123mousab for #347.
- Document the statutory private-sector scope, excluding public-sector and banking schedules and employer-specific compensatory leave.

### Testing and tooling

- Strengthen Saudi holiday regression coverage outside midnight and verify the exact dates of both 2033 Eid al-Fitr periods.
- Require Pest 5.3 and explicitly configure Calendar and Composer 2 in the PHP 8.4/8.5 lowest/current dependency matrix.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.5.2...2.6.0

## 2.5.2 - 2026-10-19

### Fixed

- Include the final day of multi-day holidays regardless of the time of day, including Turkey’s Eid holidays. Periods now consistently start at midnight. Fixes #342 via #348. Thanks to @MohannadElemary.

### Testing and tooling

- Strengthen public-API regression coverage for single-day periods, month/year boundaries, midnight and late-day execution, and holidays sharing a date.
- Ensure frozen clocks are cleared even when assertions fail.
- Refresh the PHPUnit schema and add CI formatting and Composer validation checks. PHP 8.4/8.5 and Pest 5 remain supported.

**Full Changelog**: https://github.com/spatie/holidays/compare/2.5.1...2.5.2

## 2.5.1 - 2026-09-08

### What's Changed

* Fix Turkey Eid al-Adha 1971 date by @freekmurze in https://github.com/spatie/holidays/pull/341

**Full Changelog**: https://github.com/spatie/holidays/compare/2.5.0...2.5.1

## 2.5.0 - 2026-08-17

### What's Changed

* Update pestphp/pest requirement from ^4.0 to ^5.0 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/338
* Add Hong Kong Public Holidays by @littpi in https://github.com/spatie/holidays/pull/339

### New Contributors

* @littpi made their first contribution in https://github.com/spatie/holidays/pull/339

**Full Changelog**: https://github.com/spatie/holidays/compare/2.4.0...2.5.0

## 2.4.0 - 2026-07-28

### What's Changed

* Bump actions/checkout from 6 to 7 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/333
* Add Bulgarian public holidays by @piruzmand in https://github.com/spatie/holidays/pull/336
* update new holidays in Nicaragua by @calonzolg in https://github.com/spatie/holidays/pull/337

### New Contributors

* @piruzmand made their first contribution in https://github.com/spatie/holidays/pull/336

**Full Changelog**: https://github.com/spatie/holidays/compare/2.3.0...2.4.0

## 2.3.0 - 2026-06-08

### What's Changed

* Add new Colombian national holiday from year 2026 by @luisprmat in https://github.com/spatie/holidays/pull/332

### New Contributors

* @luisprmat made their first contribution in https://github.com/spatie/holidays/pull/332

**Full Changelog**: https://github.com/spatie/holidays/compare/2.2.0...2.3.0

## 2.2.0 - 2026-05-24

### What's Changed

* Adds Brazilian regions by @leobeal in https://github.com/spatie/holidays/pull/331

### New Contributors

* @leobeal made their first contribution in https://github.com/spatie/holidays/pull/331

**Full Changelog**: https://github.com/spatie/holidays/compare/2.1.0...2.2.0

## 2.1.0 - 2026-05-19

### What's Changed

* Bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/329
* Ethiopian holidays with locale. by @alazark94 in https://github.com/spatie/holidays/pull/330

### New Contributors

* @alazark94 made their first contribution in https://github.com/spatie/holidays/pull/330

**Full Changelog**: https://github.com/spatie/holidays/compare/2.0.3...2.1.0

## 2.0.3 - 2026-04-15

### What's Changed

* fix: add Easter Sunday and use official Epiphany name for Croatia by @vblazenka in https://github.com/spatie/holidays/pull/328

### New Contributors

* @vblazenka made their first contribution in https://github.com/spatie/holidays/pull/328

**Full Changelog**: https://github.com/spatie/holidays/compare/2.0.2...2.0.3

## 2.0.2 - 2026-04-14

### What's Changed

* Fix: Add Carnival Tuesday as public holiday for Venezuela by @MathewsJose in https://github.com/spatie/holidays/pull/313
* fix: observe US federal holidays on nearest weekday when falling on weekend by @dev-kraken in https://github.com/spatie/holidays/pull/325

### New Contributors

* @MathewsJose made their first contribution in https://github.com/spatie/holidays/pull/313
* @dev-kraken made their first contribution in https://github.com/spatie/holidays/pull/325

**Full Changelog**: https://github.com/spatie/holidays/compare/2.0.1...2.0.2

## 2.0.1 - 2026-04-13

### What's Changed

* Add Saint Francis holiday to Italy by @Lukasss93 in https://github.com/spatie/holidays/pull/327

### New Contributors

* @Lukasss93 made their first contribution in https://github.com/spatie/holidays/pull/327

**Full Changelog**: https://github.com/spatie/holidays/compare/2.0.0...2.0.1

## 2.0.0 - 2026-04-13

Upgrade guide: https://github.com/spatie/holidays/blob/main/UPGRADING.md#from-v1-to-v2

### What's Changed

* Fix existing country holiday bugs by @Nielsvanpach in https://github.com/spatie/holidays/pull/310
* V2: Introduce Holiday value object and HolidayType enum by @Nielsvanpach in https://github.com/spatie/holidays/pull/311
* V2: Replace glob-based country discovery with static CountryRegistry by @Nielsvanpach in https://github.com/spatie/holidays/pull/312
* V2: Remove country/year override parameters from Holidays API by @Nielsvanpach in https://github.com/spatie/holidays/pull/314
* V2: Require CarbonImmutable by @Nielsvanpach in https://github.com/spatie/holidays/pull/315
* V2: Standardize regional holidays with HasRegions interface by @Nielsvanpach in https://github.com/spatie/holidays/pull/316
* V2: Calendar architecture cleanup by @Nielsvanpach in https://github.com/spatie/holidays/pull/317
* V2: Translation system refactor by @Nielsvanpach in https://github.com/spatie/holidays/pull/318
* V2: Observable trait cleanup by @Nielsvanpach in https://github.com/spatie/holidays/pull/319
* V2: Per-country year ranges by @Nielsvanpach in https://github.com/spatie/holidays/pull/320
* V2: Add support for regional, observed, banked and religious holidays by @Nielsvanpach in https://github.com/spatie/holidays/pull/321
* V2: Improve Islamic calendar contracts by @Nielsvanpach in https://github.com/spatie/holidays/pull/322
* V2: Extend API functionalities by @Nielsvanpach in https://github.com/spatie/holidays/pull/323
* Fix: remove 'Deň boja za slobodu a demokraciu' Slovakia holiday for 2025+ and add test case by @damianchojnacki in https://github.com/spatie/holidays/pull/324
* Bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/326
* V2: Architectural rewrite by @Nielsvanpach in https://github.com/spatie/holidays/pull/309

### New Contributors

* @damianchojnacki made their first contribution in https://github.com/spatie/holidays/pull/324

**Full Changelog**: https://github.com/spatie/holidays/compare/1.24.0...2.0.0

## 1.24.0 - 2026-01-22

### What's Changed

* Bump actions/checkout from 5 to 6 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/299
* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/304
* Add Iceland holidays by @mikktol in https://github.com/spatie/holidays/pull/306
* add 75th anniversary of the uprising in the GDR in 2028 for Berlin by @arnebr in https://github.com/spatie/holidays/pull/302
* Remove duplicate snapshot by @xHeaven in https://github.com/spatie/holidays/pull/301
* Fix duplicate entry for Arafat Day 2 in holidays.json by @JakubNovak123 in https://github.com/spatie/holidays/pull/303

### New Contributors

* @mikktol made their first contribution in https://github.com/spatie/holidays/pull/306
* @JakubNovak123 made their first contribution in https://github.com/spatie/holidays/pull/303

**Full Changelog**: https://github.com/spatie/holidays/compare/1.23.0...1.24.0

## 1.23.0 - 2025-11-06

### What's Changed

* update holidays in Ghana by @petersowah in https://github.com/spatie/holidays/pull/285

**Full Changelog**: https://github.com/spatie/holidays/compare/1.22.1...1.23.0

## 1.22.1 - 2025-11-04

### What's Changed

* refactor(isHoliday): simplify date comparison logic and improve efficiency  by @Ayoub-Mabrouk in https://github.com/spatie/holidays/pull/268
* perf: implement lazy-initialized Chinese calendar formatter by @Ayoub-Mabrouk in https://github.com/spatie/holidays/pull/266

**Full Changelog**: https://github.com/spatie/holidays/compare/1.22.0...1.22.1

## 1.22.0 - 2025-10-31

### What's Changed

* Added Symfony 8 support to all symfony/* packages. by @thecaliskan in https://github.com/spatie/holidays/pull/298
* feat: add honduras by @Camilosh24 in https://github.com/spatie/holidays/pull/296
* Fix locale in getInRange method  by @kitro in https://github.com/spatie/holidays/pull/297

### New Contributors

* @Camilosh24 made their first contribution in https://github.com/spatie/holidays/pull/296

**Full Changelog**: https://github.com/spatie/holidays/compare/1.21.0...1.22.0

## 1.21.0 - 2025-10-28

### What's Changed

* ci: add tests for PHP 8.5 by @Chris53897 in https://github.com/spatie/holidays/pull/292
* Spain holidays in 2026 by @NasimAwabdy in https://github.com/spatie/holidays/pull/295
* feat: add Labour Day to region 'ch-tg' for Switzerland by @Kenny1291 in https://github.com/spatie/holidays/pull/294

### New Contributors

* @NasimAwabdy made their first contribution in https://github.com/spatie/holidays/pull/295

**Full Changelog**: https://github.com/spatie/holidays/compare/1.20.0...1.21.0

## 1.20.0 - 2025-10-14

### What's Changed

* add Tag der Befreiung in 2025 for Berlin by @hebbet in https://github.com/spatie/holidays/pull/291

### New Contributors

* @hebbet made their first contribution in https://github.com/spatie/holidays/pull/291

**Full Changelog**: https://github.com/spatie/holidays/compare/1.19.0...1.20.0

## 1.19.0 - 2025-10-14

### What's Changed

* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/290
* fix: updated InvalidYear exception by @fabkho in https://github.com/spatie/holidays/pull/280

### New Contributors

* @fabkho made their first contribution in https://github.com/spatie/holidays/pull/280

**Full Changelog**: https://github.com/spatie/holidays/compare/1.18.0...1.19.0

## 1.18.0 - 2025-09-22

### What's Changed

* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/274
* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/281
* Bump actions/checkout from 4 to 5 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/283
* ci: add tests for PHP 8.4 by @Chris53897 in https://github.com/spatie/holidays/pull/287
* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot\[bot\] in https://github.com/spatie/holidays/pull/278
* Add 2 missing Slovenian holidays by @aljazromih in https://github.com/spatie/holidays/pull/276
* Add English translation for Dutch holidays by @ericwoude in https://github.com/spatie/holidays/pull/277
* fix: invalid historical date for `Slovakia` country by @patressz in https://github.com/spatie/holidays/pull/284
* Review italian holidays translations by @danielebarbaro in https://github.com/spatie/holidays/pull/282
* Synced Islamic Dates for Turkey by @thecaliskan in https://github.com/spatie/holidays/pull/286
* Add new country `Georgia` by @lukakilai in https://github.com/spatie/holidays/pull/288

### New Contributors

* @aljazromih made their first contribution in https://github.com/spatie/holidays/pull/276
* @ericwoude made their first contribution in https://github.com/spatie/holidays/pull/277
* @danielebarbaro made their first contribution in https://github.com/spatie/holidays/pull/282
* @lukakilai made their first contribution in https://github.com/spatie/holidays/pull/288

**Full Changelog**: https://github.com/spatie/holidays/compare/1.17.3...1.18.0

## 1.17.3 - 2025-05-05

### What's Changed

* feat: add Christmas Eve from year 2025 for Poland by @Kenny1291 in https://github.com/spatie/holidays/pull/271

**Full Changelog**: https://github.com/spatie/holidays/compare/1.17.2...1.17.3

## 1.17.2 - 2025-05-05

### What's Changed

* refactor: simplify null coalescing and optional chaining in getOverlapping by @Ayoub-Mabrouk in https://github.com/spatie/holidays/pull/265
* fix: remove non-variable holiday "Cambio de Gobierno" from Mexico by @Kenny1291 in https://github.com/spatie/holidays/pull/270

### New Contributors

* @Ayoub-Mabrouk made their first contribution in https://github.com/spatie/holidays/pull/265

**Full Changelog**: https://github.com/spatie/holidays/compare/1.17.1...1.17.2

## 1.17.1 - 2025-04-23

### What's Changed

* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/spatie/holidays/pull/259
* Bump aglipanci/laravel-pint-action from 2.4 to 2.5 by @dependabot in https://github.com/spatie/holidays/pull/260
* Tweak Netherlands holidays by @mbardelmeijer in https://github.com/spatie/holidays/pull/263

### New Contributors

* @mbardelmeijer made their first contribution in https://github.com/spatie/holidays/pull/263

**Full Changelog**: https://github.com/spatie/holidays/compare/1.17.0...1.17.1

## 1.17.0 - 2024-12-30

### What's Changed

* Fix: some of the dates for Argentina where incorrectly formated by @Akrista in https://github.com/spatie/holidays/pull/255
* Regenerate pest snapshot for Argentina /  Generate pest snapshot for Indonesia test by @Akrista in https://github.com/spatie/holidays/pull/256
* Spain regional holidays 2025 by @prodelpe in https://github.com/spatie/holidays/pull/258

### New Contributors

* @Akrista made their first contribution in https://github.com/spatie/holidays/pull/255
* @prodelpe made their first contribution in https://github.com/spatie/holidays/pull/258

**Full Changelog**: https://github.com/spatie/holidays/compare/1.16.0...1.17.0

## 1.16.0 - 2024-12-18

### What's Changed

* Add new country `Paraguay` by @hschimpf in https://github.com/spatie/holidays/pull/254

### New Contributors

* @hschimpf made their first contribution in https://github.com/spatie/holidays/pull/254

**Full Changelog**: https://github.com/spatie/holidays/compare/1.15.0...1.16.0

## 1.15.0 - 2024-10-19

### What's Changed

* feat: add calendar for Nepal by @maskeynihal in https://github.com/spatie/holidays/pull/247

### New Contributors

* @maskeynihal made their first contribution in https://github.com/spatie/holidays/pull/247

**Full Changelog**: https://github.com/spatie/holidays/compare/1.14.1...1.15.0

## 1.14.1 - 2024-10-10

### What's Changed

* Update laravel/prompts requirement from ^0.2.0 to ^0.3.0 by @dependabot in https://github.com/spatie/holidays/pull/244
* update(holiday): Utamaduni day renamed to Mazingira day by @vamuigua in https://github.com/spatie/holidays/pull/245

### New Contributors

* @vamuigua made their first contribution in https://github.com/spatie/holidays/pull/245

**Full Changelog**: https://github.com/spatie/holidays/compare/1.14.0...1.14.1

## 1.14.0 - 2024-10-01

### What's Changed

* Update laravel/prompts requirement from ^0.1.15 to ^0.2.0 by @dependabot in https://github.com/spatie/holidays/pull/238
* Add Malaysia holiday by @pisyek in https://github.com/spatie/holidays/pull/17

### New Contributors

* @pisyek made their first contribution in https://github.com/spatie/holidays/pull/17

**Full Changelog**: https://github.com/spatie/holidays/compare/1.13.1...1.14.0

## 1.13.1 - 2024-09-06

### What's Changed

* Bump dependabot/fetch-metadata from 2.1.0 to 2.2.0 by @dependabot in https://github.com/spatie/holidays/pull/233
* Wrong date fixed by @juref-specto in https://github.com/spatie/holidays/pull/235
* feat: improve PHPDoc for get() by @Chris53897 in https://github.com/spatie/holidays/pull/232

### New Contributors

* @juref-specto made their first contribution in https://github.com/spatie/holidays/pull/235

**Full Changelog**: https://github.com/spatie/holidays/compare/1.13.0...1.13.1

## 1.13.0 - 2024-06-24

### What's Changed

* Add getInRange function by @inDeev in https://github.com/spatie/holidays/pull/150
* docs: fix code examples in README.md by @Chris53897 in https://github.com/spatie/holidays/pull/231

### New Contributors

* @Chris53897 made their first contribution in https://github.com/spatie/holidays/pull/231

**Full Changelog**: https://github.com/spatie/holidays/compare/1.12.0...1.13.0

## 1.12.0 - 2024-06-15

### What's Changed

* Add Maldivian holidays by @ahmedmansoor in https://github.com/spatie/holidays/pull/229
* Add fr lang for Morocco holidays by @kitro in https://github.com/spatie/holidays/pull/230
* Add New Zealand Holidays by @jpgnz in https://github.com/spatie/holidays/pull/207

### New Contributors

* @ahmedmansoor made their first contribution in https://github.com/spatie/holidays/pull/229
* @kitro made their first contribution in https://github.com/spatie/holidays/pull/230
* @jpgnz made their first contribution in https://github.com/spatie/holidays/pull/207

**Full Changelog**: https://github.com/spatie/holidays/compare/1.11.0...1.12.0

## 1.11.0 - 2024-06-13

### What's Changed

* Add holidays for korea by @jws1837 in https://github.com/spatie/holidays/pull/222
* Update Sweden.php to always use leading zero in day by @adevade in https://github.com/spatie/holidays/pull/224
* Bump dependabot/fetch-metadata from 2.0.0 to 2.1.0 by @dependabot in https://github.com/spatie/holidays/pull/225
* Add greece holidays by @lowv-developer in https://github.com/spatie/holidays/pull/226
* Update README.md to remove named parameter from make by @arnebr in https://github.com/spatie/holidays/pull/227
* Add Holidays - Pakistan by @muhammad-nauman in https://github.com/spatie/holidays/pull/19
* Update Slovakia.php by @hamrak in https://github.com/spatie/holidays/pull/228
* Add Moroccan Holidays by @YazidKHALDI in https://github.com/spatie/holidays/pull/56
* Add Benin Holidays by @Massoud114 in https://github.com/spatie/holidays/pull/145
* Add indian holidays by @webmavensteam in https://github.com/spatie/holidays/pull/220

### New Contributors

* @jws1837 made their first contribution in https://github.com/spatie/holidays/pull/222
* @muhammad-nauman made their first contribution in https://github.com/spatie/holidays/pull/19
* @hamrak made their first contribution in https://github.com/spatie/holidays/pull/228
* @YazidKHALDI made their first contribution in https://github.com/spatie/holidays/pull/56
* @Massoud114 made their first contribution in https://github.com/spatie/holidays/pull/145
* @webmavensteam made their first contribution in https://github.com/spatie/holidays/pull/220

**Full Changelog**: https://github.com/spatie/holidays/compare/1.10.0...1.11.0

## 1.10.0 - 2024-04-29

### What's Changed

* add Tunisia Holidays by @mr-wolf-gb in https://github.com/spatie/holidays/pull/109
* Add holidays for Ecuador by @insoutt in https://github.com/spatie/holidays/pull/218
* Bump aglipanci/laravel-pint-action from 2.3.1 to 2.4 by @dependabot in https://github.com/spatie/holidays/pull/221
* feat: remove canceled day of the rest from `Slovakia` country by @patressz in https://github.com/spatie/holidays/pull/223

### New Contributors

* @mr-wolf-gb made their first contribution in https://github.com/spatie/holidays/pull/109
* @insoutt made their first contribution in https://github.com/spatie/holidays/pull/218

**Full Changelog**: https://github.com/spatie/holidays/compare/1.9.1...1.10.0

## 1.9.1 - 2024-04-02

### What's Changed

* Bump dependabot/fetch-metadata from 1.6.0 to 2.0.0 by @dependabot in https://github.com/spatie/holidays/pull/215
* Fix the Holidays in French speaking Switzerland by @OlinB in https://github.com/spatie/holidays/pull/217

### New Contributors

* @dependabot made their first contribution in https://github.com/spatie/holidays/pull/215
* @OlinB made their first contribution in https://github.com/spatie/holidays/pull/217

**Full Changelog**: https://github.com/spatie/holidays/compare/1.9.0...1.9.1

## 1.9.0 - 2024-03-22

### What's Changed

* Implement Islamic calendar by @Nielsvanpach in https://github.com/spatie/holidays/pull/214
* Add holidays for Bosnia And Herzegovina by @DesaBL in https://github.com/spatie/holidays/pull/203

### New Contributors

* @DesaBL made their first contribution in https://github.com/spatie/holidays/pull/203

**Full Changelog**: https://github.com/spatie/holidays/compare/1.8.0...1.9.0

## 1.8.0 - 2024-03-08

### What's Changed

* Adding holidays for Bahrain by @bo3bdo in https://github.com/spatie/holidays/pull/206
* Add default locale by @Nielsvanpach in https://github.com/spatie/holidays/pull/208
* Fix: Canada Victoria Day correction in test and calculation by @mercury64 in https://github.com/spatie/holidays/pull/211

### New Contributors

* @bo3bdo made their first contribution in https://github.com/spatie/holidays/pull/206
* @mercury64 made their first contribution in https://github.com/spatie/holidays/pull/211

**Full Changelog**: https://github.com/spatie/holidays/compare/1.7.0...1.8.0

## 1.7.0 - 2024-02-08

### What's Changed

* Add Uzbekistan Holidays by @shoxrux1996 in https://github.com/spatie/holidays/pull/81
* Add Azerbaijan holidays by @kenanaga in https://github.com/spatie/holidays/pull/166
* Enhanced holiday dates in Ghana by @Ikpeba4ll in https://github.com/spatie/holidays/pull/80
* Adding holidays for syria by @abdulrhmanak213 in https://github.com/spatie/holidays/pull/201

### New Contributors

* @shoxrux1996 made their first contribution in https://github.com/spatie/holidays/pull/81
* @kenanaga made their first contribution in https://github.com/spatie/holidays/pull/166
* @Ikpeba4ll made their first contribution in https://github.com/spatie/holidays/pull/80
* @abdulrhmanak213 made their first contribution in https://github.com/spatie/holidays/pull/201

**Full Changelog**: https://github.com/spatie/holidays/compare/1.6.1...1.7.0

## 1.6.1 - 2024-02-07

### What's Changed

* Fixes for Egyptian holidays by @wessama in https://github.com/spatie/holidays/pull/155

### New Contributors

* @wessama made their first contribution in https://github.com/spatie/holidays/pull/155

**Full Changelog**: https://github.com/spatie/holidays/compare/1.6.0...1.6.1

## 1.6.0 - 2024-02-07

### What's Changed

* Add holidays for Argentine by @damian-developer in https://github.com/spatie/holidays/pull/200
* Add Spanish Holidays by @jaltez in https://github.com/spatie/holidays/pull/34
* Add support for Carbon v3 by @Nielsvanpach in https://github.com/spatie/holidays/pull/204

### New Contributors

* @damian-developer made their first contribution in https://github.com/spatie/holidays/pull/200
* @jaltez made their first contribution in https://github.com/spatie/holidays/pull/34

**Full Changelog**: https://github.com/spatie/holidays/compare/1.5.1...1.6.0

## 1.5.1 - 2024-02-01

Fix translations for Albania & Iran

**Full Changelog**: https://github.com/spatie/holidays/compare/1.5.0...1.5.1

## 1.5.0 - 2024-02-01

### What's Changed

* Fix Danish Easter dates offset by @danielboendergaard in https://github.com/spatie/holidays/pull/197
* Albanian National Holidays by @MirilTerolli in https://github.com/spatie/holidays/pull/157
* Add holidays for Jamaica by @oraneedwards in https://github.com/spatie/holidays/pull/185
* Add public holidays for Ghana by @petersowah in https://github.com/spatie/holidays/pull/175
* Support for Slovenian language second PR after rebase problem by @juref in https://github.com/spatie/holidays/pull/139
* Add Moldavian Holidays by @vkosachev in https://github.com/spatie/holidays/pull/95
* Add `Egypt` Holidays by @michaelnabil230 in https://github.com/spatie/holidays/pull/35
* add myanmar holidays by @yethusoe91 in https://github.com/spatie/holidays/pull/29
* Added support for holidays in Nigeria by @cybernerdie in https://github.com/spatie/holidays/pull/10
* Add support for Swedish holidays by @adevade in https://github.com/spatie/holidays/pull/199
* Add National and Revolutionary Iran Holidays by @alisalehi1380 in https://github.com/spatie/holidays/pull/146

### New Contributors

* @danielboendergaard made their first contribution in https://github.com/spatie/holidays/pull/197
* @MirilTerolli made their first contribution in https://github.com/spatie/holidays/pull/157
* @oraneedwards made their first contribution in https://github.com/spatie/holidays/pull/185
* @petersowah made their first contribution in https://github.com/spatie/holidays/pull/175
* @juref made their first contribution in https://github.com/spatie/holidays/pull/139
* @vkosachev made their first contribution in https://github.com/spatie/holidays/pull/95
* @michaelnabil230 made their first contribution in https://github.com/spatie/holidays/pull/35
* @yethusoe91 made their first contribution in https://github.com/spatie/holidays/pull/29
* @adevade made their first contribution in https://github.com/spatie/holidays/pull/199
* @alisalehi1380 made their first contribution in https://github.com/spatie/holidays/pull/146

**Full Changelog**: https://github.com/spatie/holidays/compare/1.4.0...1.5.0

## 1.4.0 - 2024-01-30

### What's Changed

* Add Montenegro holidays by @Rkishahaha in https://github.com/spatie/holidays/pull/171
* Add Angola Holidays  by @monteirofutila in https://github.com/spatie/holidays/pull/89
* add wales, england, scotland and northern ireland by @SimonBarrettACT in https://github.com/spatie/holidays/pull/162
* Add Chile Holidays by @AndresReyesDev in https://github.com/spatie/holidays/pull/88
* Added Kenyan holidays by @PhilN8 in https://github.com/spatie/holidays/pull/69
* Add vietnamese holidays by @kevinb1989 in https://github.com/spatie/holidays/pull/115
* Germany: Adding local for EN, FR, NL by @arnebr in https://github.com/spatie/holidays/pull/183
* Support for Taiwan holidays by @takeshiyu in https://github.com/spatie/holidays/pull/124
* Fixing README.md to update region parameter in country constructor to a working example by @arnebr in https://github.com/spatie/holidays/pull/184
* Draft: Add Support for Switzerland by @Martin-Welte in https://github.com/spatie/holidays/pull/49
* Add Tanzania national holiday by @alphaolomi in https://github.com/spatie/holidays/pull/98
* Switzerland: add missing holidays to "ch-ur" region by @Kenny1291 in https://github.com/spatie/holidays/pull/191
* Germany: Setting some historical holidays by @arnebr in https://github.com/spatie/holidays/pull/188
* feat: Add Bangla language support for Bangladeshi holidays by @jfBiswajit in https://github.com/spatie/holidays/pull/182
* add indonesia holiday by @ddouble-d in https://github.com/spatie/holidays/pull/66

### New Contributors

* @Rkishahaha made their first contribution in https://github.com/spatie/holidays/pull/171
* @monteirofutila made their first contribution in https://github.com/spatie/holidays/pull/89
* @SimonBarrettACT made their first contribution in https://github.com/spatie/holidays/pull/162
* @AndresReyesDev made their first contribution in https://github.com/spatie/holidays/pull/88
* @PhilN8 made their first contribution in https://github.com/spatie/holidays/pull/69
* @kevinb1989 made their first contribution in https://github.com/spatie/holidays/pull/115
* @takeshiyu made their first contribution in https://github.com/spatie/holidays/pull/124
* @alphaolomi made their first contribution in https://github.com/spatie/holidays/pull/98
* @Kenny1291 made their first contribution in https://github.com/spatie/holidays/pull/191
* @jfBiswajit made their first contribution in https://github.com/spatie/holidays/pull/182
* @ddouble-d made their first contribution in https://github.com/spatie/holidays/pull/66

**Full Changelog**: https://github.com/spatie/holidays/compare/1.3.0...1.4.0

## 1.3.0 - 2024-01-25

### What's Changed

* Add Ukrainian holidays by @kapi14 in https://github.com/spatie/holidays/pull/112
* Added Turkey holidays by @thecaliskan in https://github.com/spatie/holidays/pull/70
* Added has helper by @thecaliskan in https://github.com/spatie/holidays/pull/170
* Add Slovakia holidays by @patressz in https://github.com/spatie/holidays/pull/102
* Add support for multi languages  by @Nielsvanpach in https://github.com/spatie/holidays/pull/177
* Add latvian holidays by @IvarsSaudinis in https://github.com/spatie/holidays/pull/169
* Added Colombia Holidays by @alvleont in https://github.com/spatie/holidays/pull/55
* Add Finnish Holidays by @ConnySjoblom in https://github.com/spatie/holidays/pull/85
* Add Japan support by @mkokio in https://github.com/spatie/holidays/pull/160
* Add United States Holidays by @arcdigital in https://github.com/spatie/holidays/pull/26
* Add Serbian holidays by @knubbe82 in https://github.com/spatie/holidays/pull/107
* Add El Salvador Holidays by @vlltr in https://github.com/spatie/holidays/pull/93
* Belarus Holidays by @Jampire in https://github.com/spatie/holidays/pull/156
* Adding German holidays by @arnebr in https://github.com/spatie/holidays/pull/8
* Add Australian Holidays by @patrickomeara in https://github.com/spatie/holidays/pull/43
* Update Australia.php by @OnyileFelix1 in https://github.com/spatie/holidays/pull/178
* Bug fix: calculating orthodox easter by @Nielsvanpach in https://github.com/spatie/holidays/pull/180

### New Contributors

* @kapi14 made their first contribution in https://github.com/spatie/holidays/pull/112
* @patressz made their first contribution in https://github.com/spatie/holidays/pull/102
* @IvarsSaudinis made their first contribution in https://github.com/spatie/holidays/pull/169
* @alvleont made their first contribution in https://github.com/spatie/holidays/pull/55
* @ConnySjoblom made their first contribution in https://github.com/spatie/holidays/pull/85
* @mkokio made their first contribution in https://github.com/spatie/holidays/pull/160
* @arcdigital made their first contribution in https://github.com/spatie/holidays/pull/26
* @knubbe82 made their first contribution in https://github.com/spatie/holidays/pull/107
* @vlltr made their first contribution in https://github.com/spatie/holidays/pull/93
* @Jampire made their first contribution in https://github.com/spatie/holidays/pull/156
* @arnebr made their first contribution in https://github.com/spatie/holidays/pull/8
* @patrickomeara made their first contribution in https://github.com/spatie/holidays/pull/43
* @OnyileFelix1 made their first contribution in https://github.com/spatie/holidays/pull/178

**Full Changelog**: https://github.com/spatie/holidays/compare/1.2.0...1.3.0

## 1.2.0 - 2024-01-23

### What's Changed

* Added Dominican Republic holidays by @KiritoXD01 in https://github.com/spatie/holidays/pull/57
* Added pint package by @thecaliskan in https://github.com/spatie/holidays/pull/149
* Polish holidays by @srsbiz in https://github.com/spatie/holidays/pull/154
* Add Support for Liechtenstein by @Martin-Welte in https://github.com/spatie/holidays/pull/33
* test: update liechtenstein snapshot by @Martin-Welte in https://github.com/spatie/holidays/pull/164
* Added Haiti holidays by @ivanmercedes in https://github.com/spatie/holidays/pull/148
* Add Romanian Holidays by @florinp in https://github.com/spatie/holidays/pull/27
* Add Guatemala holidays by @ejchiroy in https://github.com/spatie/holidays/pull/106
* Add holidays for Luxembourg by @UrbinCedric in https://github.com/spatie/holidays/pull/165
* Add holidays for South Africa by @pierredup in https://github.com/spatie/holidays/pull/30
* Add Peru holidays by @dlopez525 in https://github.com/spatie/holidays/pull/54
* Update Dutch holidays by @ndijkstra in https://github.com/spatie/holidays/pull/67
* Added historical data for Czechia by @inDeev in https://github.com/spatie/holidays/pull/159
* Add Greece holidays by @lowv-developer in https://github.com/spatie/holidays/pull/114
* Add 🇽🇰Kosovo🇽🇰 Holidays by @AvdylKrasniqi in https://github.com/spatie/holidays/pull/151
* Feature/add panama holidays by @amitsamtani in https://github.com/spatie/holidays/pull/147
* Add Norway Holidays by @Tor2r in https://github.com/spatie/holidays/pull/105
* Add Lithuanian holidays by @eimantaaas in https://github.com/spatie/holidays/pull/163
* Add Canadian Holidays by @thinkstylestudio in https://github.com/spatie/holidays/pull/41
* Add Turkmenistan Holidays by @kakajansh in https://github.com/spatie/holidays/pull/96

### New Contributors

* @KiritoXD01 made their first contribution in https://github.com/spatie/holidays/pull/57
* @thecaliskan made their first contribution in https://github.com/spatie/holidays/pull/149
* @srsbiz made their first contribution in https://github.com/spatie/holidays/pull/154
* @Martin-Welte made their first contribution in https://github.com/spatie/holidays/pull/33
* @ivanmercedes made their first contribution in https://github.com/spatie/holidays/pull/148
* @florinp made their first contribution in https://github.com/spatie/holidays/pull/27
* @ejchiroy made their first contribution in https://github.com/spatie/holidays/pull/106
* @UrbinCedric made their first contribution in https://github.com/spatie/holidays/pull/165
* @pierredup made their first contribution in https://github.com/spatie/holidays/pull/30
* @dlopez525 made their first contribution in https://github.com/spatie/holidays/pull/54
* @ndijkstra made their first contribution in https://github.com/spatie/holidays/pull/67
* @inDeev made their first contribution in https://github.com/spatie/holidays/pull/159
* @lowv-developer made their first contribution in https://github.com/spatie/holidays/pull/114
* @AvdylKrasniqi made their first contribution in https://github.com/spatie/holidays/pull/151
* @amitsamtani made their first contribution in https://github.com/spatie/holidays/pull/147
* @Tor2r made their first contribution in https://github.com/spatie/holidays/pull/105
* @eimantaaas made their first contribution in https://github.com/spatie/holidays/pull/163
* @thinkstylestudio made their first contribution in https://github.com/spatie/holidays/pull/41
* @kakajansh made their first contribution in https://github.com/spatie/holidays/pull/96

**Full Changelog**: https://github.com/spatie/holidays/compare/1.1.0...1.2.0

## 1.1.0 - 2024-01-19

### What's Changed

* Fix incorrect usage in README by @cybernerdie in https://github.com/spatie/holidays/pull/16
* Add Andorra Holidays by @BurtDS in https://github.com/spatie/holidays/pull/36
* Add documentation on how to contribute by @Nielsvanpach in https://github.com/spatie/holidays/pull/73
* Danish holidays by @RootAccessPlease in https://github.com/spatie/holidays/pull/5
* Introducing Basic Playground by @devajmeireles in https://github.com/spatie/holidays/pull/28
* fix: Oudjaarsdag is not a public holiday by @RickDBCN in https://github.com/spatie/holidays/pull/64
* Adds support for Portuguese Holidays by @lamelas in https://github.com/spatie/holidays/pull/9
* Added Zambian Holidays by @chandachewe10 in https://github.com/spatie/holidays/pull/83
* Add Italian holidays by @mauricius in https://github.com/spatie/holidays/pull/24
* Add French holidays by @levrailoup in https://github.com/spatie/holidays/pull/15
* Add Czech holidays by @vrerabek in https://github.com/spatie/holidays/pull/22
* Update Brazil.php by @juliofagundes in https://github.com/spatie/holidays/pull/101
* Added Uganda Public Holidays and  Unit Tests by @Crawford30 in https://github.com/spatie/holidays/pull/126
* Support for Venezuelan holidays by @ricardomartos in https://github.com/spatie/holidays/pull/125
* Add Macedonian holidays by @object505 in https://github.com/spatie/holidays/pull/119
* Adding Nicaragua Holidays by @calonzolg in https://github.com/spatie/holidays/pull/92
* add Philippine national holidays by @kndrckjvr in https://github.com/spatie/holidays/pull/25
* Adding Full Mexican Holidays by @davsaniuv in https://github.com/spatie/holidays/pull/23
* Add support for Irish public holidays by @marchanlon in https://github.com/spatie/holidays/pull/44
* Add support for Croatian public holidays by @mcbuckets in https://github.com/spatie/holidays/pull/45
* Bolivian holidays by @rats4final in https://github.com/spatie/holidays/pull/40
* Add Estonian holidays by @hulkur in https://github.com/spatie/holidays/pull/47
* Update README.md by @eltociear in https://github.com/spatie/holidays/pull/134
* Public Holidays for Malawi by @Crawford30 in https://github.com/spatie/holidays/pull/133
* Add Bangladesh holidays by @arifszn in https://github.com/spatie/holidays/pull/21
* Adding Full Mandatory Mexican holidays  by @dantes4ur in https://github.com/spatie/holidays/pull/20
* mexico fixes by @Nielsvanpach in https://github.com/spatie/holidays/pull/140

### New Contributors

* @cybernerdie made their first contribution in https://github.com/spatie/holidays/pull/16
* @BurtDS made their first contribution in https://github.com/spatie/holidays/pull/36
* @Nielsvanpach made their first contribution in https://github.com/spatie/holidays/pull/73
* @RootAccessPlease made their first contribution in https://github.com/spatie/holidays/pull/5
* @RickDBCN made their first contribution in https://github.com/spatie/holidays/pull/64
* @lamelas made their first contribution in https://github.com/spatie/holidays/pull/9
* @chandachewe10 made their first contribution in https://github.com/spatie/holidays/pull/83
* @mauricius made their first contribution in https://github.com/spatie/holidays/pull/24
* @levrailoup made their first contribution in https://github.com/spatie/holidays/pull/15
* @vrerabek made their first contribution in https://github.com/spatie/holidays/pull/22
* @juliofagundes made their first contribution in https://github.com/spatie/holidays/pull/101
* @Crawford30 made their first contribution in https://github.com/spatie/holidays/pull/126
* @ricardomartos made their first contribution in https://github.com/spatie/holidays/pull/125
* @object505 made their first contribution in https://github.com/spatie/holidays/pull/119
* @calonzolg made their first contribution in https://github.com/spatie/holidays/pull/92
* @kndrckjvr made their first contribution in https://github.com/spatie/holidays/pull/25
* @davsaniuv made their first contribution in https://github.com/spatie/holidays/pull/23
* @marchanlon made their first contribution in https://github.com/spatie/holidays/pull/44
* @mcbuckets made their first contribution in https://github.com/spatie/holidays/pull/45
* @rats4final made their first contribution in https://github.com/spatie/holidays/pull/40
* @hulkur made their first contribution in https://github.com/spatie/holidays/pull/47
* @eltociear made their first contribution in https://github.com/spatie/holidays/pull/134
* @arifszn made their first contribution in https://github.com/spatie/holidays/pull/21
* @dantes4ur made their first contribution in https://github.com/spatie/holidays/pull/20

**Full Changelog**: https://github.com/spatie/holidays/compare/1.0.2...1.1.0

## 1.0.2 - 2024-01-17

### What's Changed

* Add holidays for Austria @felixfrey in https://github.com/spatie/holidays/pull/6
* Add holidays for Brazil by @devajmeireles in https://github.com/spatie/holidays/pull/13
* Use correct timezone for NL by @dcc-bjorn in https://github.com/spatie/holidays/pull/4
* Use more common names for Dutch holidays by @CasEbb in https://github.com/spatie/holidays/pull/7

### New Contributors

* @dcc-bjorn made their first contribution in https://github.com/spatie/holidays/pull/4
* @felixfrey made their first contribution in https://github.com/spatie/holidays/pull/6
* @CasEbb made their first contribution in https://github.com/spatie/holidays/pull/7
* @devajmeireles made their first contribution in https://github.com/spatie/holidays/pull/13

**Full Changelog**: https://github.com/spatie/holidays/compare/1.0.1...1.0.2

## 1.0.1 - 2024-01-17

**Full Changelog**: https://github.com/spatie/holidays/compare/1.0.0...1.0.1

## 1.0.0 - 2024-01-17

**Full Changelog**: https://github.com/spatie/holidays/compare/0.0.2...1.0.0

## 0.0.2 - 2024-01-17

- experimental release

### What's Changed

* Add Hungary to the supported countries by @xHeaven in https://github.com/spatie/holidays/pull/3

### New Contributors

* @xHeaven made their first contribution in https://github.com/spatie/holidays/pull/3

**Full Changelog**: https://github.com/spatie/holidays/compare/0.0.1...0.0.2
