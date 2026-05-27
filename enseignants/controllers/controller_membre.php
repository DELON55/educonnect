<?php
session_start();

require_once "../models/model_membre.php";

$apprenants = recupererApprenantsNonBannis();

include "../views/view_membre.php";

?>