<?php
class Book {
    public $title;
    public $author;

    public function __construct() {
        $this->title = "PHP Basics";
        $this->author = "Welling and Thomson";
    }
}

$book = new Book();
echo $book->title . "<br>";
echo $book->author;
?>
