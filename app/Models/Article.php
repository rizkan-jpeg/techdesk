<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'summary', 'body', 'views'];

    protected static function booted(): void
    {
        static::saving(function (Article $a) {
            if ($a->isDirty('title') || ! $a->slug) {
                $base = Str::slug($a->title); $slug = $base; $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($a->id)->exists()) { $slug = "$base-".$i++; }
                $a->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string { return 'slug'; }

    /** Body is plain text: blank lines separate paragraphs, lines starting with "- " are steps. */
    public function blocks(): array
    {
        return collect(preg_split("/\n\s*\n/", trim($this->body)))->map(function ($block) {
            $lines = array_map('trim', explode("\n", $block));
            $isList = collect($lines)->every(fn ($l) => str_starts_with($l, '- '));

            return $isList ? ['list', array_map(fn ($l) => substr($l, 2), $lines)] : ['p', implode(' ', $lines)];
        })->all();
    }
}
