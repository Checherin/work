<?php
$dbh = $conn->prepare('SELECT * FROM yavka WHERE login = :login');
$dbh->execute(['login'=>$_COOKIE['login']]);
if($dbh->rowCount()>0){
    $yavki = $dbh->fetchAll(PDO::FETCH_ASSOC);
    echo '<table>';
        echo '<thead>
            <tr>
                <th>№</th>
                <th>Книга</th>
                <th>Желаемая дата</th>
                <th>Способ оплаты</th>
                <th>Статус</th>
            </tr>
        </thead>';
    foreach($yavki as $yavka){
        echo '<tr>';
        echo '<td>' . $yavka['id'] . '</td>';
        echo '<td>' . $yavka['book'] . '</td>';
        echo '<td>' . $yavka['date'] . '</td>';
        echo '<td>' . $yavka['oplata'] . '</td>';
        if($yavka['status'] == 0){
            echo '<td style="background-color:rgba(17, 255, 0, 0.4)">Новая</td>';
        }else if($yavka['status'] == 1){
            echo '<td style="background-color:rgba(0, 4, 255, 0.4)">Одобрена</td>';
        }else if($yavka['status'] == 2){
            echo '<td style="background-color:rgba(218, 218, 218, 0.89)">Завершена</td>';
        }
        echo '</tr>';
    }
    echo '</table>';
}else{
    echo '<p>У вас нет заявок! <a href="./user.php">Формирование заявки</a></p>';
}
