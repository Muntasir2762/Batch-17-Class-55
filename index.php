<?php

    // class Test {

    //     public $parameter1;
    //     public $parameter2;

    //     public function __construct($number1, $number2)
    //     {
    //         $this->parameter1 = $number1; //20
    //         $this->parameter2 = $number2; //30
    //     }

    //     public function sum()
    //     {
    //         $result = $this->parameter1+$this->parameter2;
    //         return $result;
    //     }

    //     public function sub()
    //     {
    //         $result = $this->parameter1-$this->parameter2;
    //         return $result;
    //     }


    //     public function show()
    //     {
    //         echo "Good evening <br>";
    //     }

    //     public function message()
    //     {
    //         echo "Hello world <br>";
    //     }

    //     public function __destruct()
    //     {
    //         $this->parameter1 = 0;
    //         $this->parameter2 = 0;
    //     }

    // }

    // $test = new Test(20, 30);
    // echo $test->sum()."<br>";
    // echo $test->sub()."<br>";

    // $test = new Test(30, 40);
    //  echo $test->sum()."<br>";
    // echo $test->sub()."<br>";


    class Test {

        public function flat()
        {
            echo "2BHK flat <br>";
        }

        public function car()
        {
            echo "Premio <br>";
        }
    }

    class Test2 extends Test{

        public function bike()
        {
            echo "Royal Enfield <br>";
        }
    }

    $child = new Test2();
    $child->bike();
    $child->car();
    $child->flat();

?>