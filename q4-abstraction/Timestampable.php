 <?php

// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 4: Abstraction (Timestampable)

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}