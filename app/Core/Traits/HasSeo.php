<?php

namespace App\Core\Traits;

trait HasSeo
{
    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?? $this->name ?? $this->title ?? '';
    }

    public function getSeoDescriptionAttribute(): string
    {
        return $this->meta_description ?? clone_text($this->description ?? $this->content ?? '', 160);
    }
}
