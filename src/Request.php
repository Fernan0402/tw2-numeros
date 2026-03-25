<?php

class Request
{
    private $get;
    private $post;
    private $data = [];
    private $errors = [];

    public function __construct(array $get, array $post)
    {
        $this->get = $get;
        $this->post = $post;
    }

    public function getInt(string $key, int $default = null): ?int
    {
        if (isset($this->post[$key])) {
            $value = filter_var($this->post[$key], FILTER_VALIDATE_INT);
        } elseif (isset($this->get[$key])) {
            $value = filter_var($this->get[$key], FILTER_VALIDATE_INT);
        } else {
            return $default;
        }
        return $value !== false ? $value : $default;
    }

    public function validate(): array
    {
        $this->errors = [];
        $this->data = [];

        $n = $this->getInt('n', null);
        if ($n === null) {
            $this->errors[] = 'El campo "n" es requerido';
        } elseif ($n < 1 || $n > 1000) {
            $this->errors[] = 'El campo "n" debe estar entre 1 y 1000';
        } else {
            $this->data['n'] = $n;
        }

        $min = $this->getInt('min', null);
        $max = $this->getInt('max', null);

        if ($min !== null && $max !== null) {
            if ($min >= $max) {
                $this->errors[] = 'El valor mínimo debe ser menor que el máximo';
            } else {
                $this->data['min'] = $min;
                $this->data['max'] = $max;
            }
        } elseif ($min !== null || $max !== null) {
            $this->data['min'] = ($min !== null) ? $min : 1;
            $this->data['max'] = ($max !== null) ? $max : 10000;
        } else {
            $this->data['min'] = 1;
            $this->data['max'] = 10000;
        }

        return ['errors' => $this->errors, 'data' => $this->data];
    }

    public function all(): array
    {
        return array_merge($this->get, $this->post);
    }
}
