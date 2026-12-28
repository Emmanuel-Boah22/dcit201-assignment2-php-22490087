
<?php


//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
