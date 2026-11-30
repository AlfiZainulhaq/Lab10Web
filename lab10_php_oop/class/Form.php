<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $value = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => (bool)$required,
            "value"    => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="oop-form">';
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $reqAttr = $field["required"] ? ' required' : '';
            $val = $field["value"];

            echo '<tr>';
            echo '<td class="form-label"><label>' . $this->e($field["label"]) . ($field["required"] ? ' <span class="req">*</span>' : '') . '</label></td>';
            echo '<td class="form-input">';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="5"' . $reqAttr . '>' . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $reqAttr . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$val === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$val === (string)$v) ? ' checked' : '';
                        echo '<label class="inline-option"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $reqAttr . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $selectedArr = is_array($val) ? $val : ($val !== "" ? explode(",", (string)$val) : []);
                    $selectedArr = array_map('trim', $selectedArr);
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $selectedArr, true) ? ' checked' : '';
                        echo '<label class="inline-option"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $reqAttr . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($val) . '"' . $reqAttr . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($val) . '"' . $reqAttr . '>';
            }

            echo '</td></tr>';
        }
        echo '<tr><td></td><td><button type="submit" class="btn btn-primary">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
