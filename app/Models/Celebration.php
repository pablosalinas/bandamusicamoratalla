<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Celebration extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'celebrations';

    protected $fillable = [
        'name',
        'is_active',
        'start_date',
        'end_date',
        'event_date',
        'recurrence',
        'easter_offset',
        'days_before',
        'days_after',
        'display_duration',
        'effect_duration',
        'html_content',
        'css_content',
        'js_content',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'event_date' => 'date',
        'easter_offset' => 'integer',
        'days_before' => 'integer',
        'days_after' => 'integer',
        'display_duration' => 'integer',
        'effect_duration' => 'integer',
    ];

    /**
     * Devuelve los acontecimientos activos para la fecha/hora actual junto con sus temporizadores.
     */
    public static function getActivePayload(?DateTime $now = null): array
    {
        $now = $now ?? new DateTime();

        $daysBefore = (int) SiteSetting::getSetting('celebration_days_before', 5);
        $daysAfter = (int) SiteSetting::getSetting('celebration_days_after', 2);
        $cycleTimeSec = max(1, (int) SiteSetting::getSetting('celebration_cycle_time', 5));
        $cycleTimeMs = $cycleTimeSec * 1000;
        $cycleLimit = max(0, (int) SiteSetting::getSetting('celebration_cycle_limit', 0));

        $celebrations = self::where('is_active', true)->orderBy('id')->get();
        $activeCelebrations = [];

        foreach ($celebrations as $celeb) {
            if ($celeb->isVisibleAt($now, $daysBefore, $daysAfter)) {
                $activeCelebrations[] = $celeb;
            }
        }

        $itemDurations = [];
        $itemEffectDurations = [];
        $hasCustomDisplayFirst = false;

        foreach ($activeCelebrations as $index => $celeb) {
            $hasCustomDisp = $celeb->display_duration !== null && (int) $celeb->display_duration > 0;
            if ($index === 0) {
                $hasCustomDisplayFirst = $hasCustomDisp;
            }
            $itemDurations[] = $hasCustomDisp ? ((int) $celeb->display_duration * 1000) : $cycleTimeMs;
            $itemEffectDurations[] = ($celeb->effect_duration !== null && (int) $celeb->effect_duration > 0)
                ? ((int) $celeb->effect_duration * 1000)
                : 5000;
        }

        return [
            'items' => $activeCelebrations,
            'cycleTimeMs' => $cycleTimeMs,
            'cycleLimit' => $cycleLimit,
            'itemDurations' => $itemDurations,
            'itemEffectDurations' => $itemEffectDurations,
            'hasCustomDisplayFirst' => $hasCustomDisplayFirst,
        ];
    }

    /**
     * Determina si este acontecimiento debe mostrarse en la fecha/hora indicada.
     */
    public function isVisibleAt(DateTime $now, int $defaultDaysBefore = 5, int $defaultDaysAfter = 2): bool
    {
        $recurrence = $this->recurrence ?: 'none';
        $celebDaysBefore = $this->days_before !== null ? (int) $this->days_before : $defaultDaysBefore;
        $celebDaysAfter = $this->days_after !== null ? (int) $this->days_after : $defaultDaysAfter;

        if ($recurrence === 'none') {
            $start = $this->start_date ? new DateTime($this->start_date->format('Y-m-d H:i:s')) : null;
            $end = $this->end_date ? new DateTime($this->end_date->format('Y-m-d H:i:s')) : null;

            $windowStart = $start;
            $windowEnd = $end;

            if ($start && $this->days_before !== null) {
                $windowStart = (clone $start)->modify("-{$this->days_before} days");
                $windowStart->setTime(0, 0, 0);
            }

            if ($start && $this->days_after !== null) {
                $windowEnd = (clone $start)->modify("+{$this->days_after} days");
                $windowEnd->setTime(23, 59, 59);
            }

            return (!$windowStart || $windowStart <= $now) && (!$windowEnd || $windowEnd >= $now);
        }

        $occurrences = [];

        if ($recurrence === 'easter') {
            $year = (int) $now->format('Y');
            $easterDays = function_exists('easter_days') ? easter_days($year) : self::calculateEasterDays($year);
            $easterDate = new DateTime("{$year}-03-21");
            $easterDate->modify("+{$easterDays} days");

            $offset = (int) ($this->easter_offset ?? 0);
            $easterDate->modify(($offset >= 0 ? "+{$offset}" : (string) $offset) . ' days');
            $easterDate->setTime(0, 0, 0);
            $occurrences[] = $easterDate;
        } elseif ($this->event_date) {
            $baseDate = new DateTime($this->event_date->format('Y-m-d'));
            $baseMonth = (int) $baseDate->format('m');
            $baseDay = (int) $baseDate->format('d');

            if ($recurrence === 'annual') {
                $currentYear = (int) $now->format('Y');
                for ($y = -1; $y <= 1; $y++) {
                    $occ = clone $now;
                    $occ->setDate($currentYear + $y, $baseMonth, $baseDay);
                    $occ->setTime(0, 0, 0);
                    $occurrences[] = $occ;
                }
            } elseif ($recurrence === 'monthly') {
                $currentYear = (int) $now->format('Y');
                $currentMonth = (int) $now->format('m');
                for ($m = -1; $m <= 1; $m++) {
                    $occ = clone $now;
                    $occ->setDate($currentYear, $currentMonth + $m, $baseDay);
                    $occ->setTime(0, 0, 0);
                    $occurrences[] = $occ;
                }
            }
        }

        foreach ($occurrences as $occ) {
            $windowStart = clone $occ;
            $windowStart->modify("-{$celebDaysBefore} days");

            $windowEnd = clone $occ;
            $windowEnd->modify("+{$celebDaysAfter} days");
            $windowEnd->setTime(23, 59, 59);

            if ($now >= $windowStart && $now <= $windowEnd) {
                return true;
            }
        }

        return false;
    }

    /**
     * Respaldo del algoritmo de Gauss/Oudin por si la extensión PHP calendar no estuviera activa.
     */
    private static function calculateEasterDays(int $year): int
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        $march21 = new DateTime("{$year}-03-21");
        $easter = new DateTime(sprintf('%04d-%02d-%02d', $year, $month, $day));

        return (int) $march21->diff($easter)->days;
    }
}
