//Calvin Tetteh Quarshie 
// 22451692
//Question 4: Abstraction

<?php

trait Timestampable
{
public function stamp(string $date): string
{
return "Generated on " . $date;
}
}