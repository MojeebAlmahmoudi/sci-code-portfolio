<?php

namespace App\Core\Traits;

use App\Core\Enums\Status;

trait Toggleable
{
    public function isActive(): bool
    {
        return $this->status === Status::ACTIVE->value;
    }

    public function activate(): void
    {
        $this->update(['status' => Status::ACTIVE->value]);
    }

    public function deactivate(): void
    {
        $this->update(['status' => Status::INACTIVE->value]);
    }

    public function toggleStatus(): void
    {
        $this->isActive() ? $this->deactivate() : $this->activate();
    }
}
