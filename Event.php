<?php

class Event {
    public $id;
    public $title;
    public $college;
    public $date;
    public $location;




  
    function __construct($id, $title, $college, $date, $location) {
        $this->id = $id;
        $this->title = $title;
        $this->college = $college;
        $this->date = $date;
        $this->location = $location;
    }



  
    function setTitle($title) {
        $this->title = $title;
    }


  
    function getTitle() {
        return $this->title;
    }
}

?>
