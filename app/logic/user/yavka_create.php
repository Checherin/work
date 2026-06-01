<?php
if(isset($_POST['book']) && isset($_POST['date']) && isset($_POST['oplata'])){
    $dbh = $conn->prepare('INSERT INTO yavka (login, email, book, date, oplata)
                            VALUES (:login, :email, :book, :date, :oplata)');
    $dbh->execute([
        'login'  =>$_COOKIE['login'],
        'email'  =>$_COOKIE['email'],
        'book'   =>$_POST['book'],
        'date'   =>$_POST['date'],
        'oplata' =>$_POST['oplata'],
    ]);
    $accept_yavka = '<p style="color:green;margin:10px;">Заявка успешно создана!</p>';
}else{
    $accept_yavka = '';
}