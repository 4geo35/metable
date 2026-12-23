<?php

namespace GIS\Metable\Interfaces;

use ArrayAccess;
use JsonSerializable;
use Stringable;
use GIS\Fileable\Interfaces\ShouldImageInterface;
use Illuminate\Contracts\Broadcasting\HasBroadcastChannel;
use Illuminate\Contracts\Queue\QueueableEntity;
use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\CanBeEscapedWhenCastToString;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Contracts\View\View;

interface MetaModelInterface extends Arrayable, ArrayAccess, CanBeEscapedWhenCastToString,
    HasBroadcastChannel, Jsonable, JsonSerializable, QueueableEntity, Stringable, UrlRoutable, ShouldImageInterface
{
    public function child(): HasOne;
    public function parent(): BelongsTo;
    public function metable(): MorphTo;
    public function getRenderAttribute(): View;
    public function getClearRenderAttribute(): string;
}
