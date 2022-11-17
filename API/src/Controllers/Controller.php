<?php

interface Controller
{
    public function processSingularRequest(string $method, ?string $id) : void;
    public function processMultipleRequest(string $method) : void;
    public function getValidationErrors(array $data, bool $is_new = true): array;
}