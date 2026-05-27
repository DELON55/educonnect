<?php
require_once 'C:\xampp\htdocs\educonnect\apprenants\models\RevisionModel.php';

class RevisionController {
    private $model;

    public function __construct() {
        $this->model = new RevisionModel();
    }

    public function displayRevisions() {
        $courses = $this->model->getCourses();
        $revisions = $this->model->getRevisions();
        require 'C:\xampp\htdocs\educonnect\apprenants\views\revision\revision.php';
    }
}
?>
