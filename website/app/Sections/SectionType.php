<?php

namespace App\Sections;

use Illuminate\Support\Facades\Validator;

abstract class SectionType
{
    public const THEMES = ['wh' => 'Trắng', 'dk' => 'Tối (lưới)', 'dk2' => 'Tối', 'bl' => 'Xanh gradient', 'rd' => 'Đỏ gradient'];

    abstract public function key(): string;

    /** Vietnamese label shown in the admin. */
    abstract public function label(): string;

    /** @return array<int, Field> */
    abstract public function schema(): array;

    /**
     * Turn stored data (one locale) into props for the Vue section component.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function hydrate(array $data): array
    {
        return $data;
    }

    /** A data-driven section with nothing visible is not rendered. */
    public function isEmpty(array $props): bool
    {
        return false;
    }

    /** @return array<int, Field> */
    public function fields(): array
    {
        return [
            Field::select('theme', 'Nền section', self::THEMES),
            ...$this->schema(),
        ];
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return array_merge(...array_map(fn (Field $f) => $f->rules(), $this->fields()));
    }

    /** @return array<int, mixed> Filament components */
    public function components(): array
    {
        return array_map(fn (Field $f) => $f->component(), $this->fields());
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function validate(array $data): array
    {
        return Validator::make($data, $this->rules())->validate();
    }
}
