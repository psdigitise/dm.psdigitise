<?php
// Example only: copy to db_config.php on the server and fill in real values.
// Never commit the real db_config.php.
return [
    'host' => 'localhost',        // keep MySQL reachable only from the web server
    'name' => 'your_database',
    'user' => 'your_db_user',
    'pass' => '',                 // set on server only; leave '' to disable DB saving
];
