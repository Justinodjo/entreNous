<?php

namespace App\Services;

use App\Models\Dinner;
use Illuminate\Support\Str;

class DinnerService
{
    /** Génère un slug unique à partir du titre et de la date. */
    public function uniqueSlug(string $title, ?string $date, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim($title.' '.($date ? substr($date, 0, 10) : '')));
        $base = $base !== '' ? $base : 'diner';
        $slug = $base;
        $i = 2;

        while (Dinner::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /**
     * Convertit un texte « une ligne par élément » en liste.
     *
     * @return array<int, string>
     */
    public function parseLines(?string $text): array
    {
        return collect(preg_split('/\R/u', (string) $text))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Convertit « 19 h 00 | Accueil et dégustation » (une ligne par étape) en liste structurée.
     *
     * @return array<int, array{time: string, label: string}>
     */
    public function parseProgram(?string $text): array
    {
        return collect($this->parseLines($text))
            ->map(function (string $line) {
                [$time, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

                return ['time' => $time, 'label' => $label];
            })
            ->filter(fn ($step) => $step['label'] !== '')
            ->values()
            ->all();
    }

    public function programToText(?array $program): string
    {
        return collect($program ?? [])->map(fn ($s) => $s['time'].' | '.$s['label'])->implode("\n");
    }
}
