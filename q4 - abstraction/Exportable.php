
<?php


/*
Name: Your Full Name
Student ID: Your Student ID
Question: 4 - Abstraction
*/

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
