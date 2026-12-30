<?php
namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    /** A fake API answer, built by hand – the tests never call the real API. */
    private const RAW = [
        ['date' => '2027-05-01', 'localName' => 'Praznik rada', 'name' => 'Labour Day', 'countryCode' => 'BA',
         'global' => true, 'counties' => null, 'types' => ['Public']],
        ['date' => '2027-03-01', 'localName' => 'Dan nezavisnosti', 'name' => 'Independence Day', 'countryCode' => 'BA',
         'global' => false, 'counties' => ['BA-BIH'], 'types' => ['Public']],
    ];

    public function test_summarize_sorts_and_keeps_only_what_the_page_needs(): void
    {
        $this->assertSame([
            'country'  => 'Bosnia and Herzegovina',
            'year'     => 2027,
            'count'    => 2,
            'next'     => ['name' => 'Independence Day', 'date' => '2027-03-01', 'daysLeft' => 10],
            'holidays' => [
                ['date' => '2027-03-01', 'weekday' => 'Monday', 'name' => 'Independence Day',
                 'localName' => 'Dan nezavisnosti', 'weekend' => false, 'regional' => true],
                ['date' => '2027-05-01', 'weekday' => 'Saturday', 'name' => 'Labour Day',
                 'localName' => 'Praznik rada', 'weekend' => true, 'regional' => false],
            ],
        ], Holidays::summarize('Bosnia and Herzegovina', 2027, self::RAW, '2027-02-19'));
    }

    public function test_summarize_accepts_an_empty_list(): void
    {
        $result = Holidays::summarize('Croatia', 2027, [], '2027-01-01');

        $this->assertSame(0, $result['count']);
        $this->assertNull($result['next']);
        $this->assertSame([], $result['holidays']);
    }

    public function test_summarize_handles_missing_fields(): void
    {
        $raw = [['name' => 'No date'], ['date' => '2027-01-01', 'name' => "New Year's Day"]];
        $result = Holidays::summarize('Serbia', 2027, $raw, '2027-01-01');

        $this->assertSame(1, $result['count']);
        $this->assertSame("New Year's Day", $result['holidays'][0]['localName']);
    }

    public function test_summarize_rejects_an_error_answer(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Holidays::summarize('Serbia', 2027, ['title' => 'Not Found', 'status' => 404], '2027-01-01');
    }

    public function test_next_counts_today_and_is_null_when_no_holiday_is_left(): void
    {
        $holidays = [['date' => '2027-05-01', 'name' => 'Labour Day']];

        $this->assertSame(0, Holidays::next($holidays, '2027-05-01')['daysLeft']);
        $this->assertNull(Holidays::next($holidays, '2027-05-02'));
    }

    public function test_parse_year_rejects_text_and_years_out_of_range(): void
    {
        $this->assertSame(2027, Holidays::parseYear('2027'));
        $this->assertNull(Holidays::parseYear('abc'));
        $this->assertNull(Holidays::parseYear('1800'));
    }
}
