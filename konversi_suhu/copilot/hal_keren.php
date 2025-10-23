<?php
date_default_timezone_set('Asia/Jakarta');
$hour = date('G');
if ($hour >= 5 && $hour < 12) {
	$greeting = "Selamat pagi";
} elseif ($hour >= 12 && $hour < 15) {
	$greeting = "Selamat siang";
} elseif ($hour >= 15 && $hour < 18) {
	$greeting = "Selamat sore";
} else {
	$greeting = "Selamat malam";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Halaman Keren PHP</title>
	<style>
		body {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			height: 100vh;
			margin: 0;
			background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 99%, #fad0c4 100%);
			transition: background 1s;
		}
		.jam {
			font-size: 5em;
			font-family: 'Courier New', Courier, monospace;
			font-weight: bold;
			margin-bottom: 20px;
			color: #fff;
			text-shadow: 2px 2px 8px #333;
		}
		.greeting {
			font-size: 2em;
			color: #333;
			background: rgba(255,255,255,0.7);
			padding: 10px 30px;
			border-radius: 20px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}
	</style>
</head>
<body>
	<div class="jam" id="jam"></div>
	<div class="greeting"><?php echo $greeting; ?>, User!</div>
	<script>
		function updateJam() {
			const now = new Date();
			let h = now.getHours().toString().padStart(2, '0');
			let m = now.getMinutes().toString().padStart(2, '0');
			let s = now.getSeconds().toString().padStart(2, '0');
			document.getElementById('jam').textContent = `${h}:${m}:${s}`;
			// Animasi warna background
			const colors = [
				'#ff9a9e', '#fad0c4', '#a18cd1', '#fbc2eb', '#f6d365', '#fdcbf1', '#a1c4fd', '#c2e9fb', '#d4fc79', '#96e6a1'
			];
			let idx = now.getSeconds() % colors.length;
			document.body.style.background = `linear-gradient(135deg, ${colors[idx]} 0%, ${colors[(idx+1)%colors.length]} 100%)`;
		}
		setInterval(updateJam, 1000);
		updateJam();
	</script>
</body>
</html>
