<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;

class Field extends Component
{
    /**
     * Id shared with the control inside the field.
     */
    public string $fieldId = '';

    /**
     * Space-separated ids for aria-describedby.
     */
    public string $fieldDescribedBy = '';

    /**
     * Whether the control should be marked invalid.
     */
    public bool $fieldInvalid = false;

    /**
     * Counts generated ids so two fields with the same name stay distinct.
     */
    private static int $instance = 0;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Form control name. Also used to read Laravel's error bag.
         *
         * @var string
         */
        public $name = '',

        /**
         * Visible label.
         *
         * @var string
         */
        public $label = '',

        /**
         * Supporting text under the control.
         *
         * @var string
         */
        public $hint = '',

        /**
         * Error text. Null reads the error bag for $name.
         *
         * @var string|null
         */
        public $error = null,

        /**
         * Id of the control. Generated from the name when empty.
         *
         * @var string
         */
        public $id = '',

        /**
         * Whether the field is required.
         *
         * @var bool
         */
        public $required = false,

        /**
         * Whether the label shows the optional marker.
         *
         * @var bool
         */
        public $optional = false,
    ) {
        $slug = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $this->name), '-');

        if ($this->id !== '') {
            $this->fieldId = (string) $this->id;
        } else {
            self::$instance++;
            $this->fieldId = 'field-'.($slug !== '' ? $slug : 'control').'-'.self::$instance;
        }

        if ($this->error === null && $this->name !== '') {
            $shared = function_exists('view') ? view()->getShared() : [];
            $errors = $shared['errors'] ?? null;

            if ($errors && method_exists($errors, 'has') && $errors->has($this->name)) {
                $this->error = $errors->first($this->name);
            }
        }

        $this->error = $this->error ?? '';
        $this->fieldInvalid = $this->error !== '';

        $describedBy = [];

        if ($this->hint !== '') {
            $describedBy[] = $this->fieldId . '-hint';
        }

        if ($this->fieldInvalid) {
            $describedBy[] = $this->fieldId . '-error';
        }

        $this->fieldDescribedBy = implode(' ', $describedBy);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.forms.field');
    }
}
