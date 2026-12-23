<?php

namespace GIS\Metable\Livewire\Admin\Metas;

use GIS\Metable\Interfaces\MetaModelInterface;
use GIS\Metable\Interfaces\ShouldMetaInterface;
use GIS\Metable\Models\Meta;
use GIS\Metable\Traits\MetaActionsTrait;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class IndexWire extends Component
{
    use WithFileUploads;
    use MetaActionsTrait;

    public ShouldMetaInterface $model;

    public function render(): View
    {
        $metaClass = config("metable.customMetaModel") ?? Meta::class;
        $metas = $metaClass::query()
            ->where("metable_id", $this->model->id)
            ->where("metable_type", $this->model::class)
            ->orderBy("name")
            ->get();
        return view('ma::livewire.admin.metas.index-wire', compact("metas"));
    }
}
