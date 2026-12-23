<?php

namespace GIS\Metable\Traits;

use GIS\Metable\Interfaces\MetaModelInterface;
use GIS\Metable\Models\Meta;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait MetaActionsTrait
{
    public bool $displayData = false;
    public bool $displayDelete = false;
    public bool $displayImage = false;

    public int|null $metaId = null;

    public string $name = "";
    public string $content = "";
    public string|null $property = null;
    public bool $separated = false;

    public TemporaryUploadedFile|null $image = null;

    public function rules(): array
    {
        $rules = [
            "name" => ["required", "string", "max:50"],
            "content" => ["required", "string"],
            "property" => ["nullable", "string", "max:50"],
        ];
        if (isset($this->metaPage)) {
            $rules["metaPage"] = empty($this->metaId)
                ? ["required", "string", "max:250"]
                : ["nullable", "string", "max:250"];
        }
        return $rules;
    }

    public function validationAttributes(): array
    {
        return [
            "name" => "Name",
            "content" => "Content",
            "property" => "Property",
            "metaPage" => "Страница",
        ];
    }

    public function showCreate(): void
    {
        $this->resetFields();
        if (! $this->checkAuth("create")) return;

        if (isset($this->metaPage, $this->filterPage)) {
            $this->metaPage = $this->filterPage;
        }

        $this->displayData = true;
    }

    public function closeData(): void
    {
        $this->resetFields();
        $this->displayData = false;
    }

    public function showCreateImage(): void
    {
        $this->resetFields();
        if (! $this->checkAuth("create")) return;

        if (isset($this->metaPage, $this->filterPage)) {
            $this->metaPage = $this->filterPage;
        }

        $this->displayImage = true;
    }

    public function closeCreateImage(): void
    {
        $this->resetFields();
        $this->displayImage = false;
    }

    public function store(): void
    {
        if (! $this->checkAuth("create")) return;
        $this->validate();

        $data = [
            "name" => $this->name,
            "content" => $this->content,
            "property" => $this->property,
            "separated" => $this->separated ? now() : null,
        ];
        if (isset($this->metaPage)) {
            $data["page"] = $this->metaPage;
        }
        if (! empty($this->model ?? null)) {
            $this->model->metas()->create($data);
        } else {
            $metaModelClass = config("metable.customMetaModel") ?? Meta::class;
            $metaModelClass::query()->create($data);
        }

        session()->flash("metas-success", __("Meta tag successfully added"));
        $this->closeData();
    }

    public function storeImage(): void
    {
        if (! $this->checkAuth("create")) return;
        $rules = ["image" => ["required", "image", "mimes:jpg,jpeg,png,webp", "max:2048"],];
        if (isset($this->metaPage)) {
            $rules["metaPage"] = empty($this->metaId)
                ? ["required", "string", "max:250"]
                : ["nullable", "string", "max:250"];
        }
        $this->validate($rules, [], [
            "image" => "Изображение",
        ]);

        $data = [];
        if (isset($this->metaPage)) {
            $data["page"] = $this->metaPage;
        }
        if (! empty($this->model ?? null)) {
            $metaModel = $this->model->metas()->create($data);
        } else {
            $metaModelClass = config("metable.customMetaModel") ?? Meta::class;
            $metaModel = $metaModelClass::query()->create($data);
        }
        /**
         * @var MetaModelInterface $metaModel
         */
        $metaModel->livewireImage($this->image);

        session()->flash("metas-success", __("Meta tag successfully added"));
        $this->closeCreateImage();
    }

    public function showEdit(int $metaId): void
    {
        $this->resetFields();
        $this->metaId = $metaId;
        $meta = $this->findMeta();
        if (! $meta) { return; }
        if (! $this->checkAuth("update", $meta)) { return; }
        if ($meta->image) {
            session()->flash("metas-error", "Нельзя редактировать изображение");
            return;
        }

        $this->name = (string) $meta->name;
        $this->content = (string) $meta->content;
        $this->property = (string) $meta->property;
        $this->separated = (bool) $meta->separated;

        $this->displayData = true;
    }

    public function update(): void
    {
        $meta = $this->findMeta();
        if (! $meta) return;
        if (! $this->checkAuth("update", $meta)) return;
        if ($meta->image) {
            session()->flash("metas-error", "Нельзя редактировать изображение");
            $this->closeData();
            return;
        }

        $this->validate();
        $meta->update([
            "name" => $this->name,
            "content" => $this->content,
            "property" => $this->property,
            "separated" => $this->separated ? now() : null,
        ]);

        session()->flash("metas-success", __("Meta tag successfully updated"));
        $this->closeData();
    }

    public function showDelete(int $metaId): void
    {
        $this->resetFields();
        $this->metaId = $metaId;
        $meta = $this->findMeta();
        if (! $meta) return;
        if (! $this->checkAuth("delete", $meta)) return;

        $this->displayDelete = true;
    }

    public function closeDelete(): void
    {
        $this->displayDelete = false;
        $this->resetFields();
    }

    public function confirmDelete(): void
    {
        $meta = $this->findMeta();
        if (! $meta) return;
        if (! $this->checkAuth("delete", $meta)) return;

        $meta->delete();
        session()->flash("metas-success", __("Meta tag successfully deleted"));

        $this->closeDelete();
    }

    protected function resetFields(): void
    {
        $forReset = ["name", "content", "property", "metaId", "image"];
        if (isset($this->metaPage)) { $forReset[] = "metaPage"; }
        $this->reset($forReset);
    }

    protected function findMeta(): ?MetaModelInterface
    {
        $metaClass = config("metable.customMetaModel") ?? Meta::class;
        $meta = $metaClass::find($this->metaId);
        if (! $meta) {
            session()->flash("metas-error", __("Meta tag not found"));
            $this->closeData();
            $this->closeDelete();
            $this->closeCreateImage();
            return null;
        }
        return $meta;
    }

    protected function checkAuth(string $action, ?MetaModelInterface $meta = null): bool
    {
        try {
            $this->authorize($action, $meta ?? (config("metable.customMetaModel") ?? Meta::class));
            return true;
        } catch (\Exception $ex) {
            session()->flash("metas-error", __("Unauthorized action"));
            $this->closeData();
            $this->closeDelete();
            $this->closeCreateImage();
            return false;
        }
    }
}
