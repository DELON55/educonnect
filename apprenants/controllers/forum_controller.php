<?php
require_once '../models/forum_model.php';

class ForumController {
    private $forumModel;

     function __construct() {
        $this->forumModel = new ForumModel();
    }

     function create() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $this->forumModel->createForum($title, $description);
            header("Location: forum_controller.php");
        } else {
            include '../views/view_creation_forum.php';
        }
    }

     function index() {
        $forums = $this->forumModel->getForums();
        include '../views/view_liste_forums.php';
    }

     function createMessage() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $forum_id = $_POST['forum_id'];
            $user_id = $_POST['user_id']; 
            $content = $_POST['content'];
            $this->forumModel->createMessage($forum_id, $user_id, $content);
            header("Location: forum.php?id=$forum_id");
        }
    }
}


$controller = new ForumController();

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'create':
            $controller->create();
            break;
        case 'createMessage':
            $controller->createMessage();
            break;
        default:
            $controller->index();
            break;
    }
} else {
    $controller->index();
}
?>
