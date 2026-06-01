<?php
function form_yavka(){
    echo '<form method="post">
        <label>Выберите книгу</label>
        <select name="book">
            <option disabled selected>Книга</option>
            <option value="Мастер и Маргарита">Мастер и Маргарита</option>
            <option value="Станционный смотритель">Станционный смотритель</option>
            <option value="Толстый и тонкий">Толстый и тонкий</option>
        </select>
        <label>Выберите желаемую дату</label>
        <input type="date" name="date">
        <label>Выберите способ оплаты</label>
        <select name="oplata">
            <option disabled selected>Способ</option>
            <option value="Переводом по номеру телефона">Переводом по номеру телефона</option>
            <option value="Наличными">Наличными</option>
        </select>
        <button type="submit">Зарегистрироваться</button>
        <p>Уже есть заявки? <a href="./user_table.php">Мои заявки!</a></p>
    </form>';
}