<?
$db_host='localhost'; // ваш хост
$db_name='radiomag'; // ваша бд
$db_user='root'; // пользователь бд
$db_pass=''; // пароль к бд
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);// включаем сообщения об ошибках
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name); // коннект с сервером бд
$mysqli->set_charset("utf8mb4"); // задаем кодировку
?>


<h1>Список заказов</h1>


<table class="catalog_table"><tr><th>ID</th><th>Дата заказа</th><th>Имя заказчика</th><th>E-mail</th><th>Телефон</th><th>Адрес</th><th>Цена</th></tr>
<?
$result = $mysqli->query('SELECT * FROM `order`'); // запрос на выборку
while($row = $result->fetch_assoc())// получаем все строки в цикле по одной
{?>
	<tr>
		<td><?=$row['id']?></td>
		<td><?=$row['date']?></td>
		<td><?=$row['name']?></td>
		<td><?=$row['email']?></td>
		<td><?=$row['phone']?></td>
		<td><?=$row['adres']?></td>
		<td><?=$row['summ']?></td>
	</tr>
<?}?>
</table>