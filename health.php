<<<<<<< HEAD
<?php
header("Content-Type: application/json");
=======
<?php
header("Content-Type: application/json");
>>>>>>> fe605cec19625858004d81ba778548be8429b002
echo json_encode(["status" => "ok", "time" => date(DATE_ATOM)]);