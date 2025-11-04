<?php
/* -------------------- Access modifier -----------*/
/*   
  public :   Can be accessed from anywhere
  private:   Can only be access from inside teh class
  protected: Can be access inside the class and by inheriting classess

*/

class User{
    public $name;
    public $email;
    public $password;

    public function __construct($name, $email, $password){

       //echo "This is constructor";
       $this->name= $name;
       $this->email= $email;
       $this->password = $password;
    }

    function set_name($name){
        $this->name= $name;
       
    }

    function get_name(){
        return $this->name;
    }
}

// Instatiate a user object
$user1= new User("Ali", 'ali@gmail.com', "123");


echo $user1->name;



// Inheritence

class Employee extends User{
    public function __construct($name,$email, $password, $title){
        parent::__construct($name,$email, $password);
        $this->title=$title;
    }
}

$employee = new Employee("Rizwan","rizwan@gmail.com","123","Engineer");

echo $employee->title;

?>