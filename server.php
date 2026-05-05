<?php
// Проверяем, пришли ли данные методом POST
if (isset($_POST['firstname']) && isset($_POST['lastname'])) {
    $fname = htmlspecialchars($_POST['firstname']);
    $lname = htmlspecialchars($_POST['lastname']);
    
    echo "Получено имя: " . $fname . ", Фамилия: " . $lname;
} else {
    echo "Данные не получены";
}
?>
