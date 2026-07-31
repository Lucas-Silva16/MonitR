<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ligar à BD
$conn = mysqli_connect('localhost', 'root', '', 'monitr');
if (!$conn) {
    die(json_encode(['erro' => 'Falha a conectar']));
}

// --------------- GET: consultar dados ---------------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $tipo = $_GET['tipo'] ?? 'temp';

    if ($tipo === 'passagem') {
        $result = $conn->query("SELECT * FROM passagens ORDER BY created_at");
    } elseif ($tipo === 'bandwidth') {
        $result = $conn->query("SELECT * FROM bandwidth ORDER BY created_at");
    } else {
        $result = $conn->query("SELECT * FROM temperatura_humidade ORDER BY created_at");
    }

    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows);
    $conn->close();
    exit;
}

// --------------- POST: inserir dados ---------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['erro' => 'Metodo nao permitido']));
}

$data = json_decode(file_get_contents('php://input'), true);

if ($data['tipo'] === 'passagem') {
    $stmt = $conn->prepare("INSERT INTO passagens (distancia) VALUES (?)");
    $stmt->bind_param('d', $data['distancia']);

} elseif ($data['tipo'] === 'temp') {
    $stmt = $conn->prepare("INSERT INTO temperatura_humidade (temperatura, humidade) VALUES (?, ?)");
    $stmt->bind_param('dd', $data['temp'], $data['humidade']);

} elseif ($data['tipo'] === 'bandwidth') {
    $stmt = $conn->prepare("INSERT INTO bandwidth (bytes_enviados, bytes_recebidos) VALUES (?, ?)");
    $stmt->bind_param('ii', $data['bytes_enviados'], $data['bytes_recebidos']);
}

$stmt->execute();
echo json_encode(['status' => 'ok', 'id' => $conn->insert_id]);
$conn->close();

?>