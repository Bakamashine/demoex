<?php

namespace Validation;

class BasicValidation
{
    public array $errorBag = [];

    protected string $value;
    protected string $key;

    public function setValues(string $value, string $key): static
    {
        $this->value = $value;
        $this->key = $key;
        return $this;
    }

    public function checkMaxSize(int $max = 255): static
    {
        if (strlen($this->value) > $max) {
            $this->setError($this->key, "$this->key должно быть меньше $max");
        }
        return $this;
    }

    private function setError(string $key, string $message): void
    {
        $this->errorBag[] = [
            "$key" => $message
        ];
    }

    public function checkMinSize(int $min = 1): static
    {
        if (strlen($this->value) < $min) {
            $this->setError($this->key, "$this->key должно быть больше $min");
        }
        return $this;
    }
}
