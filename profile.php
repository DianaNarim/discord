<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
		html, body{
			height: 100%;
		}
	</style>
	<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous">
</head>
<body>
	<div class="col-12  p-3" style="background-color: #171A21;">
		<div class="col-8 mx-auto" >
			<div class="row">
				<div class="col-3" >
					<a href="index.html">
						<img src="logo.png" class="w-100">
					</a>
				</div>
				<div class="col-9 pt-4" >
					<a href="" class="text-light ms-4 text-uppercase">Магазин</a>
					<a href="" class="text-light ms-4 text-uppercase">Сообщество</a>
					<a href="" class="text-light ms-4 text-uppercase">O STEAM</a>
					<a href="" class="text-light ms-4 text-uppercase">Поддержка</a>					
				</div>
			</div>			
		</div>
	</div>
	<div class="col-12" style="background-color: #212429; height: 100%;">
		<div class="col-8 mx-auto p-5" style="background-color: #222431; height: 100%;">
			<div class="row">		
				<div class="col-8">
					<div class="row">
					<div class="col-4">
						<img src="profile.jfif" class="w-100">
					</div>
					<div class="col-8 p-3">

						<?php
   							 $name = $_GET['name'];
					   		 $mail = $_GET['mail'];
					   		 $age = $_GET['age'];
					   		 $password = $_GET['password'];
					    ?>
						<h2 style="color: white;" class="fw-light"> <?php  echo $name;?> </h2>
						<h4 style="color: white; margin-top: 10px;" class="fw-light fs-6"> Электронная почта: <?php  echo $mail;?></h4>
						<h4 style="color: white; margin-top: 20px;" class="fw-light fs-6"> Возраст: <?php  echo $age;?></h4>
						<h4 style="color: white;" class="fs-5"> 
						<?php 
							if ($age >= 16) { 
							echo "<h4 style = 'color:white'> Ограничений нет</h4>";
							}
							else if ($age < 16 ) {
								echo "<h4 style = ' color: white'> Ограничения есть</h4>";
							}
							
					 	?>
					 	
					 </h4>
					</div>

					</div>
					
				</div>
				<div class="col-4">
					<h2 style="color: white;" class="fw-light" > Уровень 1</h2>
					<h4 style="color: white;" class="fw-light fs-6"> ... </h4>
					<a href="edit.php">
						
					<button style="border-radius: 5px; background-color: #212429; color: white;" class="btn"> редактировать профиль</button>

					</a>
					
				</div>				
				</div>
		
					
			
			
		</div>
	</div>
</body>
</html>