<?php

namespace GIS\Metable\Traits;

use GIS\Metable\Interfaces\MetaModelInterface;
use GIS\Metable\Models\Meta;

trait MetaActionsTrait
{
    public bool $displayData = false;
    public int|null $metaId = null;

    public string $name = "";
    public string $content = "";
    public string|null $property = null;
    public bool $separated = false;

    public bool $displayDelete = false;

    public function rules(): array
    {
        $rules = [
            "name" => ["required", "string", "max:50"],
            "content" => ["required", "string"],
            "property" => ["nullable", "string", "max:50"],
        ];
        if (isset($this->metaPage)) {
            $rules["metaPage"] = ["required", "string", "max:250"];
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

    public function showEdit(int $metaId): void
    {
        $this->resetFields();
        $this->metaId = $metaId;
        // Найти тег
        $meta = $this->findMeta();
        if (! $meta) return;
        // Проверить авторизацию
        $check = $this->checkAuth("update", $meta);
        if (! $check) return;

        $this->name = $meta->name;
        $this->content = $meta->content;
        $this->property = $meta->property;
        $this->separated = $meta->separated ? true : false;

        $this->displayData = true;
    }

    public function update(): void
    {
        // Найти тег
        $meta = $this->findMeta();
        if (! $meta) return;
        // Проверить авторизацию
        $check = $this->checkAuth("update", $meta);
        if (! $check) return;
        // Валидация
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

    public function closeData(): void
    {
        $this->resetFields();
        $this->displayData = false;
    }

    public function showDelete(int $metaId): void
    {
        $this->resetFields();
        $this->metaId = $metaId;
        // Найти тег
        $meta = $this->findMeta();
        if (! $meta) return;
        // Проверить авторизацию
        $check = $this->checkAuth("delete", $meta);
        if (! $check) return;

        $this->displayDelete = true;
    }

    public function closeDelete(): void
    {
        $this->displayDelete = false;
        $this->resetFields();
    }

    public function confirmDelete(): void
    {
        // Найти тег
        $meta = $this->findMeta();
        if (! $meta) return;
        // Проверить авторизацию
        $check = $this->checkAuth("delete", $meta);
        if (! $check) return;

        $meta->delete();
        session()->flash("metas-success", __("Meta tag successfully deleted"));

        $this->closeDelete();
    }

    protected function resetFields(): void
    {
        $forReset = ["name", "content", "property", "metaId"];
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
            return false;
        }
    }
}
