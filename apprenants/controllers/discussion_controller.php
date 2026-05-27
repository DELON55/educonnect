<?php
require_once '../models/discussion_model.php';

class DiscussionController {
    private $discussionModel;

     function __construct() {
        $this->discussionModel = new DiscussionModel();
    }

     function view() {
        if (isset($_GET['id'])) {
            $forum_id = $_GET['id'];
            $discussions = $this->discussionModel->getDiscussions($forum_id);
            include '../views/view_list_discussions.php';
        } else {
            echo "ID du forum non spécifié.";
        }
    }

     function createDiscussion() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            session_start();
            $forum_id = $_POST['forum_id'];
            $utilisateur_id = $_SESSION['utilisateur_id'];
            $content = $_POST['content'];
            $this->discussionModel->createDiscussion($forum_id, $utilisateur_id, $content);
            header("Location: discussion_controller.php?action=view&id=$forum_id");
            exit;
        }
    }
}

// Diriger la requête vers l'action du contrôleur appropriée
$controller = new DiscussionController();

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'view':
            $controller->view();
            break;
        case 'createDiscussion':
            $controller->createDiscussion();
            break;
    }
}
?>
