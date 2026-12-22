<?php

namespace GIS\Metable\Livewire\Admin\Metas;

use GIS\Metable\Models\Meta;
use GIS\Metable\Traits\MetaActionsTrait;
use GIS\TraitsHelpers\Facades\BuilderActions;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PageWire extends Component
{
    use MetaActionsTrait;

    public string $metaPage = "";

    public string $filterPage = "";

    public function render(): View
    {
        $metaModelClass = config("metable.customMetaModel") ?? Meta::class;
        $metas = $metaModelClass::query()
            ->whereNotNull("page")
            ->when($this->filterPage, fn ($query) => $query->where("page", $this->filterPage))
            ->orderByRaw("CASE WHEN `name` LIKE 'og:%' THEN 1 ELSE 0 END")
            ->orderBy("name")
            ->get()
            ->groupBy("page");

        $pageList = $metaModelClass::query()
            ->whereNotNull("page")
            ->distinct()
            ->orderBy("page")
            ->pluck("page");

        return view('ma::livewire.admin.metas.page-wire', compact("metas", "pageList"));
    }

    public function clearFilter(): void
    {
        $this->reset("filterPage");
    }
}
