<?php

namespace App\Models;

use Database\Factories\GuideItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'material', 'accepted', 'bin', 'preparation', 'keywords'])]
class GuideItem extends Model
{
    /** @use HasFactory<GuideItemFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accepted' => 'boolean',
        ];
    }

    protected function materialLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => __(config("wastewise.materials.{$this->material}.label", 'General waste')),
        );
    }
}
