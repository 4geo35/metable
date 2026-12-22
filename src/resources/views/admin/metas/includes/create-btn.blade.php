@can("create", config("metable.customMetaModel") ?? \GIS\Metable\Models\Meta::class)
    <button type="button" class="btn btn-primary px-btn-x-ico lg:px-btn-x" wire:click="showCreate">
        <x-tt::ico.circle-plus />
        <span class="hidden lg:inline-block pl-btn-ico-text">Добавить</span>
    </button>
@endcan
