<?php

require "../../models/profile/model_supprimer.php";




$query = $_SERVER["QUERY_STRING"];

#print_r($query);
supprimer_forums($query);












require "../../controllers/profile/controller_forums.php";