<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$festival_name = trim($_POST['festival_name']??'');
	$days = trim($_POST['days']??'');
	$city_id = trim($_POST['city_id']);
	try{
		$sql = "INSERT INTO exam_festivals(festival_name,days,city_id) VALUES(:festival_name,:days,:city_id)";
		$stmt = $pdo->prepare($sql);
		$stmt->bindParam(':festival_name',$festival_name, PDO::PARAM_STR);
		$stmt->bindParam(':days',$days, PDO::PARAM_INT);
		$stmt->bindParam(':city_id',$city_id, PDO::PARAM_INT);

		$stmt->execute();
	}
	catch(PDOException $e){
		exit("Festival could not be added");
	}
	header("Location: index.php");
	exit();
}

$sql = "SELECT exam_festivals.festival_id ,exam_festivals.festival_name, exam_festivals.days, exam_cities.city_name FROM exam_festivals INNER JOIN exam_cities ON exam_festivals.city_id = exam_cities.city_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$festivals = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>FullStack Exams</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<h1>Festivals</h1>
	<form action="" method="POST">
		<label>Festival Name : </label>
		<input type="text" name="festival_name">
		<label>Days : </label>
		<input type="number" name="days">
		<label>City Id : </label>
		<input type="number" name="city_id">
		<button type="submit">Submit</button>
	</form>

	<div class="container">
		<table>
			<tr>
				<th>Festival_Name</th>
				<th>Days</th>
				<th>City_Name</th>
			</tr>
			<?php foreach ($festivals as $festival): ?>
				<tr>
					<td><?= htmlspecialchars($festival['festival_name'])?></td>
					<td><?= htmlspecialchars($festival['days'])?></td>
					<td><?= htmlspecialchars($festival['city_name'])?></td>
				</tr>
			<?php endforeach; ?>
		</table>
	</div>
</body>
</html>