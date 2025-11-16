<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<?php

$transactionId = isset($_GET['tx']) ? $_GET['tx'] : '';


define('PAYPAL_ID', 'bidwave@business.com');
define('PAYPAL_SANDBOX', TRUE);

define('PAYPAL_RETURN_URL', 'http://localhost:3000/franz-ecom/Bid/templates/html/user/success.php?x=' . $transactionId);

define('PAYPAL_CANCEL_URL', 'http://localhost:3000/paypal/cancel.php');
define('PAYPAL_CURRENCY', 'PHP');



include_once '../../../php/dbConnection.php';


define('PAYPAL_URL', (PAYPAL_SANDBOX == true) ? "https://www.sandbox.paypal.com/cgi-bin/webscr" : "https://www.paypal.com/cgi-bin/webscr");


?>