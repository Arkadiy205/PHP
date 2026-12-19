<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Конструкция match</title>
 </head>
 <body>
  <h1>Конструкция match</h1>

<form method="post">
        <label>
            Выберите дату:
            <input type="date" name="date" required>
        </label>
        <button type="submit">Определить</button>
    </form>

    <?php
    if (!empty($_POST['date'])) {
        $datetime = new DateTime($_POST['date']);

        $day = (int) $datetime->format('N');

   echo match ($day) {
       1, 2, 3, 4, 5 => 'Это рабочий день',
       6, 7 => 'Это выходной день',
       default => 'Неизвестный день',
   }, PHP_EOL;

   echo '</pre>';
  ?> 
 </body>
</html>
