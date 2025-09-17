<?php
class Order {
    public $id;
    public $user_id;
    public $course_id;
    public $status;

    public function __construct($id, $user_id, $course_id, $status) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->course_id = $course_id;
        $this->status = $status;
    }
}
