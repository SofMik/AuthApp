<?php
session_start();
session_unset();      // удаляет все переменные сессии
session_destroy();    // завершает сессию

header('Location: main.php'); // перенаправление на главную
exit;