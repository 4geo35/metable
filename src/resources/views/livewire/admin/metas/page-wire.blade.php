<div class="row">
    <div class="col w-full">
        <div class="card">
            <div class="card-body">
                <div class="space-y-indent-half">
                    <div class="flex justify-between">
                        @include("ma::admin.metas.includes.search")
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
