<?php

namespace App\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

/**
 * Declarative field of a section schema: produces both validation rules and a Filament component.
 */
class Field
{
    private bool $required = false;

    private ?int $min = null;

    private ?int $max = null;

    /** @param array<int, Field> $children  @param array<string, string> $options */
    private function __construct(
        public readonly string $name,
        public readonly string $kind,
        public readonly string $label,
        private array $children = [],
        private array $options = [],
    ) {}

    public static function text(string $name, string $label): self
    {
        return new self($name, 'text', $label);
    }

    public static function textarea(string $name, string $label): self
    {
        return new self($name, 'textarea', $label);
    }

    public static function number(string $name, string $label): self
    {
        return new self($name, 'number', $label);
    }

    /** A list of short strings. */
    public static function list(string $name, string $label): self
    {
        return new self($name, 'list', $label);
    }

    /** @param array<string, string> $options */
    public static function select(string $name, string $label, array $options): self
    {
        return new self($name, 'select', $label, options: $options);
    }

    /** @param array<int, Field> $children */
    public static function repeater(string $name, string $label, array $children): self
    {
        return new self($name, 'repeater', $label, $children);
    }

    /** @param array<int, Field> $children */
    public static function group(string $name, string $label, array $children): self
    {
        return new self($name, 'group', $label, $children);
    }

    public function required(): self
    {
        $this->required = true;

        return $this;
    }

    public function min(int $min): self
    {
        $this->min = $min;

        return $this;
    }

    public function max(int $max): self
    {
        $this->max = $max;

        return $this;
    }

    /** @return array<string, array<int, string>> */
    public function rules(string $prefix = ''): array
    {
        $key = $prefix.$this->name;
        $base = [$this->required ? 'required' : 'nullable'];

        return match ($this->kind) {
            'text' => [$key => [...$base, 'string', 'max:'.($this->max ?? 255)]],
            'textarea' => [$key => [...$base, 'string', 'max:'.($this->max ?? 5000)]],
            'number' => [$key => [...$base, 'integer', 'min:'.($this->min ?? 0), 'max:'.($this->max ?? 100000)]],
            'select' => [$key => [...$base, 'in:'.implode(',', array_keys($this->options))]],
            'list' => [
                $key => [...$base, 'array', ...($this->min ? ['min:'.$this->min] : [])],
                "$key.*" => ['string', 'max:255'],
            ],
            'repeater' => array_merge(
                [$key => [...$base, 'array', ...($this->min ? ['min:'.$this->min] : []), ...($this->max ? ['max:'.$this->max] : [])]],
                ...array_map(fn (Field $c) => $c->rules("$key.*."), $this->children),
            ),
            'group' => array_merge(
                [$key => ['nullable', 'array']],
                ...array_map(fn (Field $c) => $c->rules("$key."), $this->children),
            ),
        };
    }

    public function component(): mixed
    {
        $c = match ($this->kind) {
            'text' => TextInput::make($this->name)->maxLength($this->max ?? 255),
            'textarea' => Textarea::make($this->name)->rows(3),
            'number' => TextInput::make($this->name)->numeric(),
            'select' => Select::make($this->name)->options($this->options)->native(false),
            'list' => TagsInput::make($this->name)->reorderable(),
            'repeater' => Repeater::make($this->name)
                ->schema(array_map(fn (Field $f) => $f->component(), $this->children))
                ->reorderable()->collapsible()->defaultItems(0)
                ->minItems($this->min)->maxItems($this->max),
            'group' => \Filament\Schemas\Components\Fieldset::make($this->label)
                ->statePath($this->name)
                ->schema(array_map(fn (Field $f) => $f->component(), $this->children)),
        };

        if ($this->kind !== 'group') {
            $c->label($this->label)->required($this->required);
        }

        return $c;
    }
}
