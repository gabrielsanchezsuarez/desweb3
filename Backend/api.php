<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Conectar a la base de datos
$db = new SQLite3(__DIR__ . "/data.db");

// Crear tabla si no existe
$db->exec("CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    grade REAL CHECK(grade >= 0 AND grade <= 5),
    status TEXT NOT NULL
)");

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? null;
$id = $_GET["id"] ?? null;

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

switch ($method) {

    case "GET":
        if ($action === "students") {
            if ($id) {
                // GET /api.php?action=students&id=1
                $stmt = $db->prepare("SELECT * FROM students WHERE id = :id");
                $stmt->bindValue(":id", (int)$id, SQLITE3_INTEGER);
                $res = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
                if ($res) respond($res);
                else respond(["error" => "Estudiante no encontrado"], 404);
            } else {
                // GET /api.php?action=students
                $list = [];
                $res = $db->query("SELECT * FROM students ORDER BY id ASC");
                while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
                    $list[] = $row;
                }
                respond($list);
            }
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || trim($data["name"] ?? "") === "" || !isset($data["grade"])) {
            respond(["error" => "Datos inválidos", "recibido" => $data], 400);
        }

        // Calcular status según el promedio
        $grade = (float)$data["grade"];
        $status = ($grade >= 3) ? "Aprueba" : "Reprueba";

        $stmt = $db->prepare("INSERT INTO students (name, grade, status) VALUES (:name, :grade, :status)");
        $stmt->bindValue(":name", $data["name"], SQLITE3_TEXT);
        $stmt->bindValue(":grade", $grade, SQLITE3_FLOAT);
        $stmt->bindValue(":status", $status, SQLITE3_TEXT);
        $stmt->execute();

        respond([
            "message" => "Estudiante creado",
            "id" => $db->lastInsertRowID()
        ], 201);
        break;

    case "PUT":
        if ($action === "students" && $id) {
            $data = json_decode(file_get_contents("php://input"), true);
            if (!$data || trim($data["name"] ?? "") === "" || !isset($data["grade"])) {
                respond(["error" => "Datos inválidos"], 400);
            }

            // Calcular status según el promedio
            $grade = (float)$data["grade"];
            $status = ($grade >= 3) ? "Aprueba" : "Reprueba";

            $stmt = $db->prepare("UPDATE students SET name = :name, grade = :grade, status = :status WHERE id = :id");
            $stmt->bindValue(":name", $data["name"], SQLITE3_TEXT);
            $stmt->bindValue(":grade", $grade, SQLITE3_FLOAT);
            $stmt->bindValue(":status", $status, SQLITE3_TEXT);
            $stmt->bindValue(":id", (int)$id, SQLITE3_INTEGER);
            $stmt->execute();

            respond(["message" => "Estudiante actualizado"]);
        }
        break;

    case "DELETE":
        if ($action === "students" && $id) {
            $stmt = $db->prepare("DELETE FROM students WHERE id = :id");
            $stmt->bindValue(":id", (int)$id, SQLITE3_INTEGER);
            $stmt->execute();
            respond(["message" => "Estudiante eliminado"]);
        }
        break;

    default:
        respond(["error" => "Método no permitido"], 405);
}
