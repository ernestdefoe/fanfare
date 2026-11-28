<?php

use Flarum\Database\Migration;

/**
 * A Rosette contest a member placed in: their place (1 to 3) and the category
 * awards they won, as names kept the way they were on the day.
 */
return Migration::addColumns('fanfare_achievements', [
    'place' => ['tinyInteger', 'unsigned' => true, 'nullable' => true],
    'awards' => ['text', 'nullable' => true],
]);
