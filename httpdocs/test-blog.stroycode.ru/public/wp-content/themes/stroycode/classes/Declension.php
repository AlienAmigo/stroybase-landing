<?php

class Declension
{
    private string $first;
    private string $fourth;
    private string $fifth;

    public function __construct(string $one = "", string $four = "", string $five = "")
    {
        $this->first = $one;
        $this->fourth = $four;
        $this->fifth = $five;
    }

    public function get(int $num) : string
    {
        $num100 = $num % 100;
        $num10 = $num % 10;
        $res = $this->fifth;

        // для случая когда число больше 10 и меньше 20 (в каждой сотне)
        if ($num100 > 10 && $num100 < 20) {
            $res = $this->fifth;
        } else {
            if ($num10 > 1 && $num10 < 5) {
                // когда оканчивается на 2,3,4 (исключая все оканчивающиеся на 12, 13, 14)
                $res = $this->fourth;
            } else if ($num10 == 1) {
                //когда заканчиваются на 1 (исключая все оканчивающиеся на 11)
                $res = $this->first;
            }
        }

        return $res;
    }
}