<x-tt::modal.confirm wire:model="displayDelete">
    <x-slot name="title">Удалить мета тег</x-slot>
    <x-slot name="text">Будет невозможно восстановить мета тег!</x-slot>
</x-tt::modal.confirm>

<x-tt::modal.aside wire:model="displayImage">
    <x-slot name="title">Добавить тэг изображения</x-slot>
    <x-slot name="content">
        <form wire:submit.prevent="storeImage" class="space-y-indent-half" id="metaImageForm">
            @if (!empty($hasPage) && empty($metaId))
                <div>
                    <label for="metaPage" class="inline-block mb-2">
                        Страница<span class="text-danger">*</span>
                    </label>
                    <input type="text" id="metaPage"
                           class="form-control {{ $errors->has("metaPage") ? "border-danger" : "" }}"
                           required
                           wire:loading.attr="disabled"
                           wire:model="metaPage">
                    <x-tt::form.error name="metaPage"/>
                </div>
            @endif

            <div>
                <label for="metaImageFormImage" class="inline-block mb-2">Изображение</label>
                <input type="file" id="metaImageFormImage"
                       class="form-control {{ $errors->has('image') ? 'border-danger' : '' }}"
                       wire:loading.attr="disabled"
                       wire:model.lazy="image">
                <x-tt::form.error name="image"/>
                <div class="text-sm text-info">Файл будет преобразован под размер 1200x630</div>
            </div>

            <div class="flex items-center space-x-indent-half">
                <button type="button" class="btn btn-outline-dark" wire:click="closeData">
                    Отмена
                </button>
                <button type="submit" form="metaImageForm" class="btn btn-primary"
                        wire:loading.attr="disabled">
                    {{ $metaId ? "Обновить" : "Добавить" }}
                </button>
            </div>
        </form>
    </x-slot>
</x-tt::modal.aside>

<x-tt::modal.aside wire:model="displayData">
    <x-slot name="title">{{ $metaId ? "Редактировать" : "Добавить" }} мета тег</x-slot>
    <x-slot name="content">
        <form wire:submit.prevent="{{ $metaId ? 'update' : 'store' }}"
              class="space-y-indent-half" id="metaDataForm">
            @if (!empty($hasPage) && empty($metaId))
                <div>
                    <label for="metaPage" class="inline-block mb-2">
                        Страница<span class="text-danger">*</span>
                    </label>
                    <input type="text" id="metaPage"
                           class="form-control {{ $errors->has("metaPage") ? "border-danger" : "" }}"
                           required
                           wire:loading.attr="disabled"
                           wire:model="metaPage">
                    <x-tt::form.error name="metaPage"/>
                </div>
            @endif

            <div>
                <label for="metaName" class="inline-block mb-2">
                    Name<span class="text-danger">*</span>
                </label>
                <input type="text" id="metaName"
                       class="form-control {{ $errors->has('name') ? 'border-danger' : '' }}"
                       required
                       wire:loading.attr="disabled"
                       wire:model="name">
                <x-tt::form.error name="name" />
            </div>

            <div>
                <label for="metaContent" class="inline-block mb-2">
                    Content<span class="text-danger">*</span>
                </label>
                <input type="text" id="metaContent"
                       class="form-control {{ $errors->has('content') ? 'border-danger' : '' }}"
                       required
                       wire:loading.attr="disabled"
                       wire:model="content">
                <x-tt::form.error name="content" />
            </div>

            <div>
                <label for="metaProperty" class="inline-block mb-2">
                    Property
                </label>
                <input type="text" id="metaProperty"
                       class="form-control {{ $errors->has('property') ? 'border-danger' : '' }}"
                       wire:loading.attr="disabled"
                       wire:model="property">
                <x-tt::form.error name="property" />
            </div>

            <div class="form-check">
                <input type="checkbox"
                       class="form-check-input" id="metaSeparated"
                       wire:model="separated">
                <label for="metaSeparated" class="form-check-label">
                    {{ __("Don't create og") }}
                </label>
            </div>

            <div class="flex items-center space-x-indent-half">
                <button type="button" class="btn btn-outline-dark" wire:click="closeData">
                    {{ __("Cancel") }}
                </button>
                <button type="submit" form="metaDataForm" class="btn btn-primary"
                        wire:loading.attr="disabled">
                    {{ $metaId ? __("Update") : __("Add") }}
                </button>
            </div>
        </form>
    </x-slot>
</x-tt::modal.aside>
