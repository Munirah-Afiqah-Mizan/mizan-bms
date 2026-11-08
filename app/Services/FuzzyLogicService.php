<?php

namespace App\Services;

class FuzzyLogicService
{
    // ═══════════════════════════════════════════
    //  FUZZIFICATION — Days Remaining (0–30)
    // ═══════════════════════════════════════════

    private function fuzzifyDays(float $days): array
    {
        // Few: 0–10 days (high risk zone)
        // Moderate: 5–20 days
        // Many: 15–30+ days

        $few      = 0.0;
        $moderate = 0.0;
        $many     = 0.0;

        // Few (trapezoid left): fully Few if <= 5, zero if >= 15
        if ($days <= 0) {
            $few = 1.0;
        } elseif ($days <= 5) {
            $few = 1.0;
        } elseif ($days <= 15) {
            $few = (15 - $days) / 10;
        }

        // Moderate (triangle): peak at 10–15
        if ($days >= 5 && $days <= 10) {
            $moderate = ($days - 5) / 5;
        } elseif ($days >= 10 && $days <= 20) {
            $moderate = (20 - $days) / 10;
        }

        // Many (trapezoid right): zero if <= 15, fully Many if >= 25
        if ($days >= 25) {
            $many = 1.0;
        } elseif ($days >= 15) {
            $many = ($days - 15) / 10;
        }

        return [
            'few'      => round($few, 4),
            'moderate' => round($moderate, 4),
            'many'     => round($many, 4),
        ];
    }

    // ═══════════════════════════════════════════
    //  FUZZIFICATION — Document Completeness (0–100%)
    // ═══════════════════════════════════════════

    private function fuzzifyCompleteness(float $pct): array
    {
        // Low: 0–40%
        // Medium: 30–70%
        // High: 60–100%

        $low    = 0.0;
        $medium = 0.0;
        $high   = 0.0;

        // Low (trapezoid left)
        if ($pct <= 20) {
            $low = 1.0;
        } elseif ($pct <= 40) {
            $low = (40 - $pct) / 20;
        }

        // Medium (triangle): peak at 50
        if ($pct >= 30 && $pct <= 50) {
            $medium = ($pct - 30) / 20;
        } elseif ($pct >= 50 && $pct <= 70) {
            $medium = (70 - $pct) / 20;
        }

        // High (trapezoid right)
        if ($pct >= 80) {
            $high = 1.0;
        } elseif ($pct >= 60) {
            $high = ($pct - 60) / 20;
        }

        return [
            'low'    => round($low, 4),
            'medium' => round($medium, 4),
            'high'   => round($high, 4),
        ];
    }

    // ═══════════════════════════════════════════
    //  FUZZIFICATION — Service Complexity (crisp)
    // ═══════════════════════════════════════════

    private function fuzzifyComplexity(string $complexity): array
    {
        return match($complexity) {
            'Low'    => ['low' => 1.0, 'medium' => 0.0, 'high' => 0.0],
            'Medium' => ['low' => 0.0, 'medium' => 1.0, 'high' => 0.0],
            'High'   => ['low' => 0.0, 'medium' => 0.0, 'high' => 1.0],
            default  => ['low' => 1.0, 'medium' => 0.0, 'high' => 0.0],
        };
    }

    // ═══════════════════════════════════════════
    //  INFERENCE — 27 Rules (3×3×3)
    //  Inputs: days(3) × completeness(3) × complexity(3)
    //  Output: risk Low / Medium / High
    // ═══════════════════════════════════════════

    private function applyRules(array $days, array $comp, array $cx): array
    {
        $low    = 0.0;
        $medium = 0.0;
        $high   = 0.0;

        // Helper: min of 3 values (Mamdani AND)
        $and = fn($a, $b, $c) => min($a, $b, $c);

        // ── DAYS=Few (urgent) ──────────────────────────────
        $high   = max($high,   $and($days['few'], $comp['low'],    $cx['high']));   // R1
        $high   = max($high,   $and($days['few'], $comp['low'],    $cx['medium'])); // R2
        $high   = max($high,   $and($days['few'], $comp['low'],    $cx['low']));    // R3
        $high   = max($high,   $and($days['few'], $comp['medium'], $cx['high']));   // R4
        $high   = max($high,   $and($days['few'], $comp['medium'], $cx['medium'])); // R5
        $medium = max($medium, $and($days['few'], $comp['medium'], $cx['low']));    // R6
        $high   = max($high,   $and($days['few'], $comp['high'],   $cx['high']));   // R7
        $medium = max($medium, $and($days['few'], $comp['high'],   $cx['medium'])); // R8
        $medium = max($medium, $and($days['few'], $comp['high'],   $cx['low']));    // R9

        // ── DAYS=Moderate ──────────────────────────────────
        $high   = max($high,   $and($days['moderate'], $comp['low'],    $cx['high']));   // R10
        $high   = max($high,   $and($days['moderate'], $comp['low'],    $cx['medium'])); // R11
        $medium = max($medium, $and($days['moderate'], $comp['low'],    $cx['low']));    // R12
        $high   = max($high,   $and($days['moderate'], $comp['medium'], $cx['high']));   // R13
        $medium = max($medium, $and($days['moderate'], $comp['medium'], $cx['medium'])); // R14
        $medium = max($medium, $and($days['moderate'], $comp['medium'], $cx['low']));    // R15
        $medium = max($medium, $and($days['moderate'], $comp['high'],   $cx['high']));   // R16
        $low    = max($low,    $and($days['moderate'], $comp['high'],   $cx['medium'])); // R17
        $low    = max($low,    $and($days['moderate'], $comp['high'],   $cx['low']));    // R18

        // ── DAYS=Many (plenty of time) ─────────────────────
        $high   = max($high,   $and($days['many'], $comp['low'],    $cx['high']));   // R19
        $medium = max($medium, $and($days['many'], $comp['low'],    $cx['medium'])); // R20
        $low    = max($low,    $and($days['many'], $comp['low'],    $cx['low']));    // R21
        $medium = max($medium, $and($days['many'], $comp['medium'], $cx['high']));   // R22
        $low    = max($low,    $and($days['many'], $comp['medium'], $cx['medium'])); // R23
        $low    = max($low,    $and($days['many'], $comp['medium'], $cx['low']));    // R24
        $low    = max($low,    $and($days['many'], $comp['high'],   $cx['high']));   // R25
        $low    = max($low,    $and($days['many'], $comp['high'],   $cx['medium'])); // R26
        $low    = max($low,    $and($days['many'], $comp['high'],   $cx['low']));    // R27

        return [
            'low'    => round($low, 4),
            'medium' => round($medium, 4),
            'high'   => round($high, 4),
        ];
    }

    // ═══════════════════════════════════════════
    //  DEFUZZIFICATION — Centre of Gravity (COG)
    //  Output membership functions:
    //  Low: peak 20, Medium: peak 50, High: peak 80
    // ═══════════════════════════════════════════

    private function defuzzify(array $aggregated): float
    {
        // Triangle centroids
        $centroidLow    = 20.0;
        $centroidMedium = 50.0;
        $centroidHigh   = 80.0;

        $numerator   = ($aggregated['low']    * $centroidLow)
                     + ($aggregated['medium'] * $centroidMedium)
                     + ($aggregated['high']   * $centroidHigh);

        $denominator = $aggregated['low']
                     + $aggregated['medium']
                     + $aggregated['high'];

        if ($denominator == 0) return 50.0; // default medium

        return round($numerator / $denominator, 2);
    }

    // ═══════════════════════════════════════════
    //  MAIN: Calculate Deadline Risk
    // ═══════════════════════════════════════════

    public function calculate(
        float  $daysRemaining,
        float  $documentCompleteness,
        string $serviceComplexity
    ): array {
        // Clamp inputs
        $daysRemaining        = max(0, $daysRemaining);
        $documentCompleteness = max(0, min(100, $documentCompleteness));

        // Step 1: Fuzzify
        $fDays = $this->fuzzifyDays($daysRemaining);
        $fComp = $this->fuzzifyCompleteness($documentCompleteness);
        $fCx   = $this->fuzzifyComplexity($serviceComplexity);

        // Step 2: Apply rules
        $aggregated = $this->applyRules($fDays, $fComp, $fCx);

        // Step 3: Defuzzify
        $score = $this->defuzzify($aggregated);

        // Step 4: Crisp label
        $level = match(true) {
            $score >= 65 => 'High',
            $score >= 40 => 'Medium',
            default      => 'Low',
        };

        return [
            'score'       => $score,           // 0–100
            'level'       => $level,           // Low/Medium/High
            'inputs'      => [
                'days_remaining'          => $daysRemaining,
                'document_completeness'   => $documentCompleteness,
                'service_complexity'      => $serviceComplexity,
            ],
            'fuzzy_inputs' => [
                'days'         => $fDays,
                'completeness' => $fComp,
                'complexity'   => $fCx,
            ],
            'aggregated'  => $aggregated,
        ];
    }
}