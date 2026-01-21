<?php
require 'vendor/autoload.php';

$hizkuntzak = ['Euskera', 'Castellano', 'Inglés'];

$parametroak = [
    'testua' => '',
    'hizkuntza' => '',
];

$erroreak = [
    'testua' => '',
    'hizkuntza' => '',
];

$mezua = '';
$itzulpena = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $parametroak['testua'] = trim($_POST['testua']);
    $parametroak['hizkuntza'] = trim($_POST['hizkuntza']);

    if (mb_strlen($parametroak['testua']) == 0) {
        $erroreak['testua']  = 'Itzuli beharreko testua falta da';
    }

    if (!in_array($parametroak['hizkuntza'], $hizkuntzak)) {
        $erroreak['hizkuntza'] = 'Hizkuntza ez da baliozkoa';
    }

    $baliogabea = implode($erroreak);

    if ($baliogabea) {
        $mezua = 'Mesedez, zuzendu ondorengo akatsak:';
    } else {
		$mezua = 'Zure datuak zuzenak dira';
		$prompt = "{$parametroak['hizkuntza']} hizkuntzara itzuli testu hau: {$parametroak['testua']}";
		$openai_api_key = getenv('OPENAI_API_KEY');
		$client = OpenAI::client($openai_api_key);
		$response = $client->responses()->create([
			'model' => 'gpt-4o',
			'input' => [
					[
						'type' => 'message',
						'role' => 'system',
						'content' => 'Zu itzultzaile profesional bat zara. Testuaren itzulketa zuzena itzuli behar duzu soilik'
					],
					[
						'type' => 'message',
						'role' => 'user',
						'content' => $prompt
					]
				]
		]);
		$itzulpena = $response->outputText;
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Testuen itzultzailea</title>
    </head>
    <body style="background-color:#eee">
		<h1>Testuen itzultzailea</h1>
        <p><?= $mezua ?></p>
        <p><?= $erroreak['testua'] ?></p>        
        <p><?= $erroreak['hizkuntza'] ?></p>        
		<form action="" method="post">
			<table cellspacing="5" cellpadding="5" border="1">
				<tr>
					<td align="right"><label for="testua">Testua</label></td>
					<td><textarea id="testua" name="testua"><?php echo isset($_POST['testua']) ? htmlspecialchars($_POST['testua']) : ''; ?></textarea></td>
				</tr>
				<tr>
					<td align="right"><input type="radio" id="euskera" name="hizkuntza" value="Euskera" <?php if(isset($_POST['hizkuntza']) && $_POST['hizkuntza']=="Euskera") echo "checked"; ?>></td>
					<td><label for="euskera">Euskera</label></td>
				</tr>
				<tr>
					<td align="right"><input type="radio" id="castellano" name="hizkuntza" value="Castellano" <?php if(isset($_POST['hizkuntza']) && $_POST['hizkuntza']=="Castellano") echo "checked"; ?>></td>
					<td><label for="castellano">Castellano</label></td>
				</tr>
				<tr>
					<td align="right"><input type="radio" id="inglés" name="hizkuntza" value="Inglés" <?php if(isset($_POST['hizkuntza']) && $_POST['hizkuntza']=="Inglés") echo "checked"; ?>></td>
					<td><label for="inglés">Inglés</label></td>
				</tr>
				<tr>
					<td></td>
					<td><input type="submit" value="Itzuli"></td>
				</tr>
			</table>
		</form>
        <?php if(!empty($itzulpena)): ?>
            <p>Itzulpena:</p>
            <?php echo nl2br(htmlspecialchars($itzulpena)); ?>
        <?php endif; ?>
    </body>
</html>
