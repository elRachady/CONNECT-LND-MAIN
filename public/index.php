<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Test API Lightning (PHP)</title>
</head>
<body>
  <h1>💡 Tester API Lightning avec PHP</h1>

  <h2>1. Infos du nœud</h2>
  <form method="post">
    <button name="action" value="getinfo">🔍 Obtenir getinfo</button>
  </form>

  <h2>2. Solde du portefeuille</h2>
  <form method="post">
    <button name="action" value="balance">💰 Voir le solde</button>
  </form>

  <h2>3. Créer une facture</h2>
  <form method="post">
    <input type="number" name="sats" placeholder="Montant (sats)" required><br>
    <input type="text" name="description" placeholder="Description"><br>
    <button name="action" value="invoice">🧾 Créer la facture</button>
  </form>

  <h2>4. Payer une facture</h2>
  <form method="post">
    <textarea name="payreq" placeholder="BOLT11 (lnbc...)"></textarea><br>
    <button name="action" value="pay">💸 Payer</button>
  </form>

  <h2>Réponse :</h2>
  <pre style="background:#f0f0f0; padding:10px;">
<?php
function callApi($method, $url, $data = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://localhost:5003/api/" . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    if ($method === "POST") {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        echo "Erreur cURL : " . curl_error($ch);
    } else {
        echo $response;
    }

    curl_close($ch);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'getinfo':
            callApi("GET", "getinfo");
            break;
        case 'balance':
            callApi("GET", "balance");
            break;
        case 'invoice':
            $sats = (int) $_POST['sats'];
            $desc = $_POST['description'] ?? '';
            callApi("POST", "invoice", ["sats" => $sats, "description" => $desc]);
            break;
        case 'pay':
            $request = $_POST['payreq'] ?? '';
            callApi("POST", "pay", ["request" => $request]);
            break;
    }
}
?>
  </pre>
</body>
</html>
