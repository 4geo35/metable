@can("create", config("metable.customMetaModel") ?? \GIS\Metable\Models\Meta::class)
    <div class="flex items-center justify-end space-x-indent-half">
        <button type="button" class="btn btn-primary px-btn-x-ico lg:px-btn-x" wire:click="showCreate">
            <x-tt::ico.circle-plus />
            <span class="hidden lg:inline-block pl-btn-ico-text">Добавить</span>
        </button>
        <button type="button" class="btn btn-primary px-btn-x-ico lg:px-btn-x" wire:click="showCreateImage">
            <x-fa::ico.image />
            <span class="hidden lg:inline-block pl-btn-ico-text">Изображение</span>
        </button>
    </div>
@endcan
