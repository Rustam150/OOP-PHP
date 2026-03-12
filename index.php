<?php

// $person =  new Person();

// class Person {

// }

// $person = new Person();

// print_r($person);





// class Person {
//     public $name, $age ;

//     function hello(){
//         echo "Hello!! <br>";
//     }
// }

// $tom = new Person();
// $tom->name = "Tom";// установка свойств name
// $tom->age = 33; // установка свойств age

// $newName =  $tom->name;
// echo "Имя пользователя " . $newName . "<br>";
// $tom->hello();

// print_r($tom);

// class Person{
//     public $name = "Undefined", $age = 19;

//     function getName(){
//         echo $this->name;
//     }

//     function setName(){
//         $this->name = "Maga";
//     }
// }

// $maks = new Person();
// echo "Имя пользователя: " . $maks->name . "<br>";

// $maks->setName();
// echo "Имя пользователя: " . $maks->name . "<br>";



// // сравнение объектов 

// $a = new Person();
// $b = new Person();
// echo $a == $b; //1
// echo $a === $b; //0



//  КОНСТРУКТОР И ДЕСТРУКТОР КЛАССА (ОБЪЕКТА)

// class Person {
//     public $name, $age;
//     function __construct($name , $age){
//         $this->name = $name;
//         $this->age = $age;
//     }

//     function displyInfo(){
//         echo "Имя: $this->name; Age: $this->age<br>";
//     }
// }

// $alex = new Person ("Alex" , 33);
// $alex->displyInfo();



// ОБЪЯВЛЕНИЕ СВОЙСТВ ЧЕРЕЗ КОНСТРУКТООР 

// class Person {


//     function __construct(public $name , public $age){
//         $this->name = $name;
//         $this->age = $age;
//     }

//     function displyInfo(){
//         echo "Имя: $this->name; Age: $this->age<br>";
//     }
// }

// $alex = new Person ("Alex" , 33);
// $alex->displyInfo();



//   ДЕСТРУКТОРЫ
// class Person {


//     function __construct(public $name , public $age){
//         $this->name = $name;
//         $this->age = $age;
//     }

//     function displyInfo(){
//         echo "Имя: $this->name; Age: $this->age<br>";
//     }

//     function __destruct(){
//         echo "Вызов деструктора";
//     }
// }

// $alex = new Person ("Alex" , 33);
// $alex->displyInfo();

?>