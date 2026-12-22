<div class="flex flex-col space-y-indent-half md:flex-row md:space-x-indent-half md:space-y-0">
    <select class="form-select md:w-64" aria-label="Страница" wire:model.live="filterPage">
        <option value="">-- Все страницы</option>
        @foreach($pageList as $pageItem)
            <option value="{{ $pageItem }}" {{ $filterPage === $pageItem ? "selected" : "" }}>{{ $pageItem }}</option>
        @endforeach
    </select>
    <button type="button" class="btn btn-outline-primary" wire:click="clearFilter">
        {{ __("Clear") }}
    </button>
</div>
