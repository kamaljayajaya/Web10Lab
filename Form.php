<?php
class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;

    public function __construct(string $action = '', string $submit = 'Kirim')
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        string $name,
        string $label,
        string $type = 'text',
        array $options = [],
        bool $required = false,
        string $default = ''
    ): void {
        $allowed = ['text', 'email', 'password', 'date', 'textarea', 'select', 'radio', 'checkbox'];
        if (!in_array($type, $allowed, true)) {
            $type = 'text';
        }
        $this->fields[] = compact('name', 'label', 'type', 'options', 'required', 'default');
    }

    private function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public function displayForm(array $values = []): void
    {
        echo '<form class="dynamic-form" action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->fields as $field) {
            $name = $this->e($field['name']);
            $value = $values[$field['name']] ?? $field['default'];
            $required = $field['required'] ? ' required' : '';
            echo '<div class="form-group"><label>' . $this->e($field['label']) . '</label>';

            switch ($field['type']) {
                case 'textarea':
                    echo '<textarea name="' . $name . '" rows="5"' . $required . '>' . $this->e($value) . '</textarea>';
                    break;
                case 'select':
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($field['options'] as $v => $label) {
                        $selected = ((string)$value === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case 'radio':
                case 'checkbox':
                    foreach ($field['options'] as $v => $label) {
                        $checked = $field['type'] === 'checkbox'
                            ? (in_array((string)$v, (array)$value, true) ? ' checked' : '')
                            : ((string)$value === (string)$v ? ' checked' : '');
                        $inputName = $field['type'] === 'checkbox' ? $name . '[]' : $name;
                        echo '<label class="choice"><input type="' . $field['type'] . '" name="' . $inputName .
                            '" value="' . $this->e($v) . '"' . $checked . $required . '> ' . $this->e($label) . '</label>';
                    }
                    break;
                default:
                    echo '<input type="' . $this->e($field['type']) . '" name="' . $name .
                        '" value="' . $this->e($value) . '"' . $required . '>';
            }
            echo '</div>';
        }
        echo '<button class="btn" type="submit">' . $this->e($this->submit) . '</button></form>';
    }
}
