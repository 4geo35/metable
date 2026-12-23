@php($grouped = $grouped ?? false)

<x-tt::table>
    <x-slot name="head">
        <tr>
            <x-tt::table.heading class="text-left"><span class="text-nowrap">Отображение тега</span></x-tt::table.heading>
            <x-tt::table.heading class="text-left"><span class="text-nowrap">Создавать og</span></x-tt::table.heading>
            <x-tt::table.heading>Действия</x-tt::table.heading>
        </tr>
    </x-slot>
    <x-slot name="body">
        @foreach($metas as $groupKey => $group)
            @if ($grouped)
                <tr>
                    <td colspan="3"><h3 class="text-2xl font-medium">{{ $groupKey }}</h3></td>
                </tr>
            @endif
            @foreach($grouped ? $group : [$group] as $item)
                <tr>
                    <td>
                        <code class="text-[#d63384] text-sm text-nowrap">
                            {!! htmlspecialchars($item->clear_render) !!}
                        </code>
                    </td>
                    <td>{{ $item->separated ? "Нет" : "Да" }}</td>
                    <td>
                        <div class="flex justify-center">
                            @if (!$item->image)
                                <button type="button" class="btn btn-dark px-btn-x-ico rounded-e-none"
                                        @can("update", $item) wire:loading.attr="disabled"
                                        @else disabled
                                        @endcan
                                        wire:click="showEdit({{ $item->id }})">
                                    <x-tt::ico.edit />
                                </button>
                            @endif
                            <button type="button" class="btn btn-danger px-btn-x-ico {{ $item->image ? "" : "rounded-s-none" }}"
                                    @can("delete", $item) wire:loading.attr="disabled"
                                    @else disabled
                                    @endcan
                                    wire:click="showDelete({{ $item->id }})">
                                <x-tt::ico.trash />
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        @endforeach
    </x-slot>
</x-tt::table>
