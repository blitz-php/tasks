<?php

/**
 * This file is part of BlitzPHP Tasks.
 *
 * (c) 2025 Dimitri Sitchet Tomkeu <devcode.dst@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use BlitzPHP\Tasks\FrequenciesTrait;
use BlitzPHP\Utilities\DateTime\Date;

use function Kahlan\expect;

describe('FrequenciesTrait', function () {
    beforeAll(function () {
        $this->assertSame = function ($expected, $actual) {
            expect($expected)->toBe($actual);
        };
    });
    beforeEach(function () {
        $this->class = new class () {
            use FrequenciesTrait;
        };
    });

    it('testSetCron', function () {
        $cron = '5 10 11 12 6';

        $this->class->cron($cron);

        expect($cron)->toBe($this->class->getExpression());
    });

    it('testDaily', function () {
        $this->class->daily();

        expect('0 0 * * *')->toBe($this->class->getExpression());
    });

    it('testDailyWithTime', function () {
        $this->class->daily('4:08 pm');
        expect('08 16 * * *')->toBe($this->class->getExpression());

        $this->class->at('4:08 pm');
        expect('08 16 * * *')->toBe($this->class->getExpression());

        $this->class->at('04:28');
        expect('28 4 * * *')->toBe($this->class->getExpression());
    });

    it('testTime', function () {
        $this->class->time('4:08 pm');

        expect('08 16 * * *')->toBe($this->class->getExpression());
    });

    it('testHourly', function () {
        $this->class->hourly();

        expect('00 * * * *')->toBe($this->class->getExpression());
    });

    it('testHourlyWithMinutes', function () {
        $this->class->hourly(30);

        expect('30 * * * *')->toBe($this->class->getExpression());
    });

    it('testEveryFiveMinutes', function () {
        $this->class->everyFiveMinutes();

        expect('*/5 * * * *')->toBe($this->class->getExpression());
    });

    it('testEveryFifteenMinutes', function () {
        $this->class->everyFifteenMinutes();

        expect('*/15 * * * *')->toBe($this->class->getExpression());
    });

    it('testEveryThirtyMinutes', function () {
        $this->class->everyThirtyMinutes();

        expect('*/30 * * * *')->toBe($this->class->getExpression());
    });

    it('testEverySunday', function () {
        $this->class->sundays();

        expect('* * * * 0')->toBe($this->class->getExpression());
    });

    it('testEverySundayWithTime', function () {
        $this->class->sundays('4:08 pm');

        expect('08 16 * * 0')->toBe($this->class->getExpression());
    });

    it('testEveryMonday', function () {
        $this->class->mondays();

        expect('* * * * 1')->toBe($this->class->getExpression());
    });

    it('testEveryMondayWithTime', function () {
        $this->class->mondays('4:08 pm');

        expect('08 16 * * 1')->toBe($this->class->getExpression());
    });

    it('testEveryTuesday', function () {
        $this->class->tuesdays();

        expect('* * * * 2')->toBe($this->class->getExpression());
    });

    it('testEveryTuesdayWithTime', function () {
        $this->class->tuesdays('4:08 pm');

        expect('08 16 * * 2')->toBe($this->class->getExpression());
    });

    it('testEveryWednesday', function () {
        $this->class->wednesdays();

        expect('* * * * 3')->toBe($this->class->getExpression());
    });

    it('testEveryWednesdayWithTime', function () {
        $this->class->wednesdays('4:08 pm');

        expect('08 16 * * 3')->toBe($this->class->getExpression());
    });

    it('testEveryThursday', function () {
        $this->class->thursdays();

        $this->assertSame('* * * * 4', $this->class->getExpression());
    });

    it('testEveryThursdayWithTime', function () {
        $this->class->thursdays('4:08 pm');

        $this->assertSame('08 16 * * 4', $this->class->getExpression());
    });

    it('testEveryFriday', function () {
        $this->class->fridays();

        $this->assertSame('* * * * 5', $this->class->getExpression());
    });

    it('testEveryFridayWithTime', function () {
        $this->class->fridays('4:08 pm');

        $this->assertSame('08 16 * * 5', $this->class->getExpression());
    });

    it('testEverySaturday', function () {
        $this->class->saturdays();

        $this->assertSame('* * * * 6', $this->class->getExpression());
    });

    it('testEverySaturdayWithTime', function () {
        $this->class->saturdays('4:08 pm');

        $this->assertSame('08 16 * * 6', $this->class->getExpression());
    });

    it('testMonthly', function () {
        $this->class->monthly();

        $this->assertSame('0 0 1 * *', $this->class->getExpression());
    });

    it('testMonthlyWithTime', function () {
        $this->class->monthly('4:08 pm');

        $this->assertSame('08 16 1 * *', $this->class->getExpression());
    });

    it('testYearly', function () {
        $this->class->yearly();

        $this->assertSame('0 0 1 1 *', $this->class->getExpression());
    });

    it('testYearlyWithTime', function () {
        $this->class->yearly('4:08 pm');

        $this->assertSame('08 16 1 1 *', $this->class->getExpression());
    });

    it('testQuarterly', function () {
        $this->class->quarterly();

        $this->assertSame('0 0 1 */3 *', $this->class->getExpression());
    });

    it('testQuarterlyWithTime', function () {
        $this->class->quarterly('4:08 pm');

        $this->assertSame('08 16 1 */3 *', $this->class->getExpression());
    });

    it('testWeekdays', function () {
        $this->class->weekdays();

        $this->assertSame('0 0 * * 1-5', $this->class->getExpression());
    });

    it('testWeekdaysWithTime', function () {
        $this->class->weekdays('4:08 pm');

        $this->assertSame('08 16 * * 1-5', $this->class->getExpression());
    });

    it('testWeekends', function () {
        $this->class->weekends();

        $this->assertSame('0 0 * * 6-7', $this->class->getExpression());
    });

    it('testWeekendsWithTime', function () {
        $this->class->weekends('4:08 pm');

        $this->assertSame('08 16 * * 6-7', $this->class->getExpression());
    });

    it('testEveryHour', function () {
        $this->class->everyHour();

        $this->assertSame('0 * * * *', $this->class->getExpression());
    });

    it('testEveryHourWithHour', function () {
        $this->class->everyHour(3);
        $this->assertSame('0 */3 * * *', $this->class->getExpression());

        $this->class->everyTwoHours();
        $this->assertSame('0 */2 * * *', $this->class->getExpression());

        $this->class->everyThreeHours();
        $this->assertSame('0 */3 * * *', $this->class->getExpression());

        $this->class->everyFourHours();
        $this->assertSame('0 */4 * * *', $this->class->getExpression());

        $this->class->everySixHours();
        $this->assertSame('0 */6 * * *', $this->class->getExpression());
    });

    it('testEveryHourWithHourAndMinutes', function () {
        $this->class->everyHour(3, 15);

        $this->assertSame('15 */3 * * *', $this->class->getExpression());
    });

    it('testEveryOddHour', function () {
        $this->class->everyOddHour();

        $this->assertSame('0 1-23/2 * * *', $this->class->getExpression());
    });

    it('testBetweenHours', function () {
        $this->class->betweenHours(10, 12);

        $this->assertSame('* 10-12 * * *', $this->class->getExpression());
    });

    it('testHours', function () {
        $this->class->hours([12, 16]);

        $this->assertSame('* 12,16 * * *', $this->class->getExpression());
    });

    it('testEveryMonth', function () {
        $this->class->everyMonth();

        $this->assertSame('* * * * *', $this->class->getExpression());
    });

    it('testEveryMonthWithParameter', function () {
        $this->class->everyMonth(4);

        $this->assertSame('* * * */4 *', $this->class->getExpression());
    });

    it('testEveryMinute', function () {
        $this->class->everyMinute();

        $this->assertSame('* * * * *', $this->class->getExpression());
    });

    it('testEveryMinuteWithParameter', function () {
        $this->class->everyMinute(15);
        $this->assertSame('*/15 * * * *', $this->class->getExpression());

        $this->class->everyTwoMinutes();
        $this->assertSame('*/2 * * * *', $this->class->getExpression());

        $this->class->everyThreeMinutes();
        $this->assertSame('*/3 * * * *', $this->class->getExpression());

        $this->class->everyFourMinutes();
        $this->assertSame('*/4 * * * *', $this->class->getExpression());

        $this->class->everyTenMinutes();
        $this->assertSame('*/10 * * * *', $this->class->getExpression());

        $this->class->everyThirtyMinutes();
        $this->assertSame('*/30 * * * *', $this->class->getExpression());
    });

    it('testBetweenMinutes', function () {
        $this->class->betweenMinutes(15, 30);

        $this->assertSame('15-30 * * * *', $this->class->getExpression());
    });

    it('testMinutes', function () {
        $this->class->minutes([0, 10, 30]);

        $this->assertSame('0,10,30 * * * *', $this->class->getExpression());
    });

    it('testDays', function () {
        $this->class->days([0, 4]);

        $this->assertSame('* * * * 0,4', $this->class->getExpression());
    });

    it('testDaysOfMonth', function () {
        $this->class->daysOfMonth([1, 15]);

        $this->assertSame('* * 1,15 * *', $this->class->getExpression());
    });

    it('testLastDayOfMonth', function () {
        $this->class->lastDayOfMonth();
        $lastDay = Date::now()->endOfMonth()->getDay();

        $this->assertSame('0 0 ' . $lastDay . ' * *', $this->class->getExpression());
    });

    it('testMonths', function () {
        $this->class->months([1, 7]);

        $this->assertSame('* * * 1,7 *', $this->class->getExpression());
    });

    it('testBetweenMonths', function () {
        $this->class->betweenMonths(1, 7);

        $this->assertSame('* * * 1-7 *', $this->class->getExpression());
    });

    it('testBetween', function () {
        $this->class->between('10:00', '12:30');

        $this->assertSame('0-30 10-12 * * *', $this->class->getExpression());
    });

    it('testDailyAt', function () {
        $this->class->dailyAt('4:08 pm');

        $this->assertSame('08 16 * * *', $this->class->getExpression());
    });

    it('testMidnightAndNoon', function () {
        $this->class->midnight();
        $this->assertSame('0 0 * * *', $this->class->getExpression());

        $this->class->noon();
        $this->assertSame('00 12 * * *', $this->class->getExpression());
    });

    it('testTwiceDaily', function () {
        $this->class->twiceDaily();
        $this->assertSame('0 1,13 * * *', $this->class->getExpression());

        $this->class->twiceDaily(2, 14);
        $this->assertSame('0 2,14 * * *', $this->class->getExpression());
    });

    it('testTwiceDailyAt', function () {
        $this->class->twiceDailyAt(2, 14, 15);

        $this->assertSame('15 2,14 * * *', $this->class->getExpression());
    });

    it('testHourlyAt', function () {
        $this->class->hourlyAt(15);
        $this->assertSame('15 * * * *', $this->class->getExpression());

        $this->class->hourlyAt('30');
        $this->assertSame('30 * * * *', $this->class->getExpression());

        $this->class->hourlyAt([15, 30, 45]);
        $this->assertSame('15,30,45 * * * *', $this->class->getExpression());
    });

    it('testEveryEightHours', function () {
        $this->class->everyEightHours();
        $this->assertSame('0 */8 * * *', $this->class->getExpression());

        $this->class->everyEightHours(15);
        $this->assertSame('15 */8 * * *', $this->class->getExpression());
    });

    it('testEveryTwelveHours', function () {
        $this->class->everyTwelveHours();
        $this->assertSame('0 */12 * * *', $this->class->getExpression());

        $this->class->everyTwelveHours(30);
        $this->assertSame('30 */12 * * *', $this->class->getExpression());
    });

    it('testEveryEvenHour', function () {
        $this->class->everyEvenHour();
        $this->assertSame('0 */2 * * *', $this->class->getExpression());

        $this->class->everyEvenHour(10);
        $this->assertSame('10 */2 * * *', $this->class->getExpression());
    });

    it('testEveryTwentyMinutes', function () {
        $this->class->everyTwentyMinutes();

        $this->assertSame('*/20 * * * *', $this->class->getExpression());
    });

    it('testEveryOddMinute', function () {
        $this->class->everyOddMinute();

        $this->assertSame('1-59/2 * * * *', $this->class->getExpression());
    });

    it('testEveryDay', function () {
        $this->class->everyDay();
        $this->assertSame('0 0 * * *', $this->class->getExpression());

        $this->class->everyDay(0);
        $this->assertSame('0 0 * * *', $this->class->getExpression());

        $this->class->everyDay(2);
        $this->assertSame('0 0 */2 * *', $this->class->getExpression());

        $this->class->everyDay(3, '4:08 pm');
        $this->assertSame('08 16 */3 * *', $this->class->getExpression());
    });

    it('testEveryDayHelpers', function () {
        $this->class->everyTwoDays();
        $this->assertSame('0 0 */2 * *', $this->class->getExpression());

        $this->class->everyThreeDays('08:30');
        $this->assertSame('30 8 */3 * *', $this->class->getExpression());

        $this->class->everyFourDays();
        $this->assertSame('0 0 */4 * *', $this->class->getExpression());

        $this->class->everyFiveDays();
        $this->assertSame('0 0 */5 * *', $this->class->getExpression());

        $this->class->everyTenDays('22:15');
        $this->assertSame('15 22 */10 * *', $this->class->getExpression());

        $this->class->everyFifteenDays();
        $this->assertSame('0 0 */15 * *', $this->class->getExpression());

        $this->class->everyOddDay();
        $this->assertSame('0 0 1-31/2 * *', $this->class->getExpression());

        $this->class->everyOddDay('07:45');
        $this->assertSame('45 7 1-31/2 * *', $this->class->getExpression());
    });

    it('testBetweenDays', function () {
        $this->class->betweenDays(1, 5);

        $this->assertSame('* * * * 1-5', $this->class->getExpression());
    });

    it('testBetweenDaysOfMonth', function () {
        $this->class->betweenDaysOfMonth(10, 20);

        $this->assertSame('* * 10-20 * *', $this->class->getExpression());
    });

    it('testWeekly', function () {
        $this->class->weekly();
        $this->assertSame('0 0 * * 0', $this->class->getExpression());

        $this->class->weekly('4:08 pm');
        $this->assertSame('08 16 * * 0', $this->class->getExpression());
    });

    it('testWeeklyOn', function () {
        $this->class->weeklyOn();
        $this->assertSame('0 0 * * 0', $this->class->getExpression());

        $this->class->weeklyOn(1);
        $this->assertSame('0 0 * * 1', $this->class->getExpression());

        $this->class->weeklyOn([1, 3, 5], '09:30');
        $this->assertSame('30 9 * * 1,3,5', $this->class->getExpression());
    });

    it('testTwiceWeekly', function () {
        $this->class->twiceWeekly();
        $this->assertSame('0 0 * * 1,4', $this->class->getExpression());

        $this->class->twiceWeekly(2, 5, '14:00');
        $this->assertSame('00 14 * * 2,5', $this->class->getExpression());
    });

    it('testTwiceMonthly', function () {
        $this->class->twiceMonthly();
        $this->assertSame('0 0 1,16 * *', $this->class->getExpression());

        $this->class->twiceMonthly(5, 20, '08:15');
        $this->assertSame('15 8 5,20 * *', $this->class->getExpression());
    });

    it('testEveryMonthHelpers', function () {
        $this->class->everyTwoMonths();
        $this->assertSame('* * * */2 *', $this->class->getExpression());

        $this->class->everyThreeMonths();
        $this->assertSame('* * * */3 *', $this->class->getExpression());

        $this->class->everyFourMonths();
        $this->assertSame('* * * */4 *', $this->class->getExpression());

        $this->class->everySixMonths();
        $this->assertSame('* * * */6 *', $this->class->getExpression());
    });

    it('testMonthsWithSingleInt', function () {
        $this->class->months(6);

        $this->assertSame('* * * 6 *', $this->class->getExpression());
    });

    it('testBimonthly', function () {
        $this->class->bimonthly();
        $this->assertSame('0 0 1 */2 *', $this->class->getExpression());

        $this->class->bimonthly('06:30');
        $this->assertSame('30 6 1 */2 *', $this->class->getExpression());
    });

    it('testBimonthlyOn', function () {
        $this->class->bimonthlyOn(15);
        $this->assertSame('0 0 15 */2 *', $this->class->getExpression());

        $this->class->bimonthlyOn(10, '18:45');
        $this->assertSame('45 18 10 */2 *', $this->class->getExpression());
    });

    it('testTwiceYearly', function () {
        $this->class->twiceYearly();
        $this->assertSame('0 0 1 1,7 *', $this->class->getExpression());

        $this->class->twiceYearly(3, 9, '11:20');
        $this->assertSame('20 11 1 3,9 *', $this->class->getExpression());
    });

    it('testSemiAnnually', function () {
        $this->class->semiAnnually();
        $this->assertSame('0 0 1 1,7 *', $this->class->getExpression());

        $this->class->semiAnnually('05:00');
        $this->assertSame('00 5 1 1,7 *', $this->class->getExpression());
    });

    it('testAnnually', function () {
        $this->class->annually();
        $this->assertSame('0 0 1 1 *', $this->class->getExpression());

        $this->class->annually('4:08 pm');
        $this->assertSame('08 16 1 1 *', $this->class->getExpression());
    });

    it('testLastDayOfYear', function () {
        $this->class->lastDayOfYear();
        $this->assertSame('0 0 31 12 *', $this->class->getExpression());

        $this->class->lastDayOfYear('23:59');
        $this->assertSame('59 23 31 12 *', $this->class->getExpression());
    });
});
