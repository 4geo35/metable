<?php

namespace GIS\Metable\Helpers;

use GIS\Metable\Interfaces\MetaModelInterface;
use GIS\Metable\Interfaces\ShouldMetaInterface;
use GIS\Metable\Models\Meta;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class MetaActionsManager
{
    public function createDefault(ShouldMetaInterface $model): void
    {
        $metas = $this->getByName($model, "title");
        if (! $metas) {
            $model->metas()->create([
                "name" => "title",
                "content" => $model->title
            ]);
        }

        if (empty($model->short)) return;
        $metas = $this->getByName($model, "description");
        if (! $metas) {
            $model->metas()->create([
                "name" => "description",
                "content" => $model->short
            ]);
        }
    }

    public function clearByModel(ShouldMetaInterface $model): void
    {
        foreach ($model->metas as $meta) {
            $meta->delete();
        }
        $this->forgetByModelCache($model);
    }

    public function getByName(ShouldMetaInterface $model, string $name): ?Collection
    {
        $metas = $model->metas()
            ->with("image")
            ->where("name", $name)
            ->get();
        if (! $metas->count()) return null;
        return $metas;
    }

    public function renderByModel(ShouldMetaInterface $model): array
    {
        $cacheKey = $this->makeCacheKey($model);
        [$rendered, $hasImage] = Cache::rememberForever($cacheKey, function () use ($model) {
            $rendered = [];
            $hasImage = false;
            foreach ($model->metas()->with("image")->get() as $meta) {
                if ($meta->image) { $hasImage = true; }
                $rendered[] = $meta->clear_render;
            }
            return [$rendered, $hasImage];
        });

        if (!$hasImage) {
            $url = $model->metaImageUrl();
            if ($url) {
                $url = htmlspecialchars($url, ENT_QUOTES, "UTF-8");
                $rendered[] = '<meta property="og:image" content="' . $url . '">';
            }
        }

        return $rendered;
    }

    public function forgetByModelCache(ShouldMetaInterface $model): void
    {
        Cache::forget($this->makeCacheKey($model));
    }

    public function getByPage(string $page): ?Collection
    {
        $metaModelClass = config("metable.customMetaModel") ?? Meta::class;
        $metas = $metaModelClass::query()
            ->with("image")
            ->where("page", $page)
            ->get();
        if (! $metas->count()) return null;
        return $metas;
    }

    public function renderByPage(string $page): array
    {
        $cacheKey = "meta-page:{$page}";
        return Cache::rememberForever($cacheKey, function () use ($page) {
            $metas = $this->getByPage($page);
            if (! $metas) { return []; }
            $rendered = [];
            foreach ($metas as $meta) {
                $rendered[] = $meta->clear_render;
            }
            return $rendered;
        });
    }

    public function forgetByPageCache(string $page): void
    {
        Cache::forget("meta-page:{$page}");
    }

    private function makeCacheKey(ShouldMetaInterface $model): string
    {
        $table = $model->getTable();
        return "meta-model:{$table}-{$model->id}";
    }
}
