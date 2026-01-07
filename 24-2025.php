<?php
echo "this is class and object code<br>";
class student{
    private $stud_name,$stud_number,$stud_class,$stud_bloodgroup;
    public function access ($n,$i,$c,$b)
    {
            $this->stud_name=$n;
            $this->stud_number=$i;
            $this->stud_class=$c;
            $this->stud_bloodgroup=$b;

    }
    function display()
    {
            echo "this is a student detail<br> ";
            echo "student name: " . $this->stud_name . "<br>";
            echo "student number: " . $this->stud_number . "<br>";
            echo "student class: " . $this->stud_class . "<br>";
            echo "student bloodgroup: " . $this->stud_bloodgroup . "<br>";
    }
}

$stud1=new student();
$stud1->access("kunal", 22, "fy bba", "a+");
$stud1->display();
?>