//Calvin Tetteh Quarshie 
// 22451692
//Question 4: Abstraction

<?php

interface Exportable
{
public function export(array $rows): string;

public function getFileExtension(): string;
}