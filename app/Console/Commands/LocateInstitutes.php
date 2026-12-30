<?php

namespace App\Console\Commands;

use App\Models\AddInstitute;
use App\Support\IndiaGeo;
use Illuminate\Console\Command;

/**
 * Reads the state, district and PIN of each centre out of the address the
 * office already typed for it.
 *
 * The public locator at /affiliated-institutes filters by state and district,
 * and those columns were added after the first centres were entered — so every
 * existing centre has them empty, the State dropdown has nothing in it and the
 * District dropdown can never open. The addresses do carry the place:
 * "… Kottayam, Kerala-686010".
 *
 * Only what the address states plainly is taken:
 *   - PIN: a 6-digit number in the address
 *   - State / UT: a name from the official list appearing in the address
 *   - District: only when the address says "Dist." or "District"
 *
 * Nothing is guessed. A column the office has already filled is never touched,
 * and a centre whose address does not say its state is reported so somebody can
 * add it in the panel instead. The city is never derived — the token before a
 * PIN is as often a locality as a city, and a wrong city on a public page is
 * worse than an empty one.
 */
class LocateInstitutes extends Command
{
    protected $signature = 'institutes:locate {--dry-run : Report what would change and write nothing}';

    protected $description = 'Fill each centre\'s state, district and PIN from its own address, for the public locator';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        if ($dry) {
            $this->warn('Dry run — nothing will be written.');
        }

        $states = IndiaGeo::states();
        $changed = $already = 0;
        $gaps = [];

        foreach (AddInstitute::orderBy('id')->get() as $institute) {
            $address = trim((string) $institute->institute_address);
            $set = [];

            if (trim((string) $institute->institute_pin) === '') {
                $pin = $this->pin($address);
                if ($pin !== null) {
                    $set['institute_pin'] = $pin;
                }
            }

            if (trim((string) $institute->institute_state) === '') {
                $state = $this->state($address, $states);
                if ($state !== null) {
                    $set['institute_state'] = $state;
                }
            }

            if (trim((string) $institute->institute_district) === '') {
                $district = $this->district($address);
                if ($district !== null) {
                    $set['institute_district'] = $district;
                }
            }

            $missing = [];
            foreach (['institute_state' => 'state', 'institute_district' => 'district',
                'institute_city' => 'city', 'institute_pin' => 'PIN'] as $column => $label) {
                if (trim((string) ($set[$column] ?? $institute->{$column})) === '') {
                    $missing[] = $label;
                }
            }
            if ($missing !== []) {
                $gaps[] = sprintf('%s (%s): still needs %s',
                    $institute->institute_name, $institute->institute_code, implode(', ', $missing));
            }

            if ($set === []) {
                $already++;

                continue;
            }

            $this->line(sprintf('  %s (%s): %s', $institute->institute_name, $institute->institute_code,
                implode(', ', array_map(
                    fn ($k, $v) => str_replace('institute_', '', $k) . ' = ' . $v,
                    array_keys($set), $set
                ))));
            $this->line('    from: ' . $address);

            if (!$dry) {
                $institute->forceFill($set)->save();
            }
            $changed++;
        }

        $this->newLine();
        $this->info(sprintf('%d centre%s filled in, %d left as %s',
            $changed, $changed === 1 ? '' : 's', $already, $already === 1 ? 'it was' : 'they were'));

        if ($gaps !== []) {
            $this->newLine();
            $this->warn('Still blank — the address does not say, so the office has to add these at Admin → Institutes:');
            foreach ($gaps as $gap) {
                $this->line('  ' . $gap);
            }
        }

        return self::SUCCESS;
    }

    /** A 6-digit Indian PIN written in the address, or null. */
    private function pin(string $address): ?string
    {
        // Not part of a longer number (a phone number must not be read as a PIN).
        if (preg_match_all('/(?<!\d)([1-9]\d{5})(?!\d)/', $address, $m)) {
            return end($m[1]);
        }

        return null;
    }

    /** A state or UT from the official list, named in the address. */
    private function state(string $address, array $states): ?string
    {
        $haystack = strtolower($address);
        $found = null;
        foreach ($states as $state) {
            $needle = strtolower($state);
            if (str_contains($haystack, $needle)) {
                // Longest match wins, so "West Bengal" is not read as "Bengal"
                // when both would match.
                if ($found === null || strlen($state) > strlen($found)) {
                    $found = $state;
                }
            }
        }

        return $found;
    }

    /** The district, but only where the address says so in those words. */
    private function district(string $address): ?string
    {
        if (!preg_match('/\b(?:dist|distt|district)\.?\s*[:\-]?\s*([A-Za-z][A-Za-z .]{2,40}?)\s*(?:,|$)/i', $address, $m)) {
            return null;
        }
        $district = trim(preg_replace('/\s+/', ' ', $m[1]), " .\t\n");

        return $district === '' ? null : $district;
    }
}
