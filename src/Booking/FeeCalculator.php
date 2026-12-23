<?php
/*
Full Name: IRFAN NAJMI BIN AFTA ASWADI
Student Reg. Number: 18DIT24F1086
Class: SW4_G1
Track & Group: SOFTWARE
Course: DFP40443 - FULL STACK DEVELOPMENT
Assessment: PRACTICAL WORK 1
Academic Session: Session II : 2026/2027
*/

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Booking hours must be between 1 and 4.');
        }

        $selectedCourt = null;
        foreach ($this->courts as $court) {
            if ($court['id'] === $courtId) {
                $selectedCourt = $court;
                break;
            }
        }

        if ($selectedCourt === null) {
            throw new InvalidArgumentException('The selected court is not valid.');
        }

        $start = strtotime($startTime);
        if ($start === false) {
            throw new InvalidArgumentException('The start time is not valid.');
        }

        $startHour = (int) date('G', $start);
        if ($startHour < 8 || $startHour + $hours > 22) {
            throw new InvalidArgumentException('Booking must start from 08:00 and end by 22:00.');
        }

        $fee = 0.0;
        for ($i = 0; $i < $hours; $i++) {
            $currentHour = $startHour + $i;
            if ($currentHour >= 17 && $currentHour < 22) {
                $fee += (float) $selectedCourt['peakRate'];
            } else {
                $fee += (float) $selectedCourt['normalRate'];
            }
        }

        if ($hours >= 3) {
            $fee *= 0.90;
        }

        return round($fee, 2);
    }
}
