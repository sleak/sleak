<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;

class SwitchControl extends Component
{
    public function __construct(
        public string $name = '',
        public string $label = '',
        public string $value = '1',
        public string $color = 'neutral',
        public bool $checked = false,
        public bool $disabled = false,
        public bool $invalid = false,
        public bool $required = false,
    ) {}

    public function trackClasses(): string
    {
        $classes = new ClassFactory();

        $classes->apply('relative inline-flex h-7 w-14 shrink-0 rounded-pill bg-muted transition-colors duration-200');

        $classes->apply(match ($this->color) {
            'primary' => 'peer-checked:bg-brand-primary',
            'secondary' => 'peer-checked:bg-brand-secondary',
            'success' => 'peer-checked:bg-brand-success',
            'warning' => 'peer-checked:bg-brand-warning',
            'danger' => 'peer-checked:bg-brand-error',
            default => 'peer-checked:bg-inverse',
        });

        if ($this->disabled) {
            $classes->apply('opacity-50');
        }

        return $classes->get();
    }

    public function render()
    {
        return $this->view('components.forms.switch');
    }
}
