<div class="row">
    <div class="col w-full">
        <div class="card">
            <div class="card-body">
                <div class="space-y-indent-half">
                    <div class="flex justify-between">
                        <div class="flex flex-col space-y-indent-half md:flex-row md:space-x-indent-half md:space-y-0">
                            <select class="form-select" aria-label="Страница" wire:model.live="filterPage">
                                <option value="">-- Все страницы</option>
                                @foreach($pageList as $pageItem)
                                    <option value="{{ $pageItem }}" {{ $filterPage === $pageItem ? "selected" : "" }}>{{ $pageItem }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-outline-primary" wire:click="clearFilter">
                                {{ __("Clear") }}
                            </button>
                        </div>
                        @include("ma::admin.metas.includes.create-btn")
                    </div>
                    <x-tt::notifications.error prefix="metas-" />
                    <x-tt::notifications.success prefix="metas-" />
                </div>
            </div>

            @include("ma::admin.metas.includes.page-table")
            @include("ma::admin.metas.includes.meta-table-modals", ["hasPage" => true])
        </div>
    </div>
</div>
