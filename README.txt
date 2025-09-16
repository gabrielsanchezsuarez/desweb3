Gestión de Estudiantes

Autor: Ieremy Gonzalo Saavedra Cabrera  
Backend: PHP + SQLite3  

---

Cómo Ejecutar:
1. Copiar la carpeta en `C:\xampp\htdocs\Parcial_IeremySaavedra`.
2. Iniciar Apache en XAMPP.
3. Frontend: `http://localhost/Parcial_IeremySaavedra/frontend/index.html`
4. API: `http://localhost/Parcial_IeremySaavedra/backend/api.php?action=students`

Endpoints API:
| GET     | `/backend/api.php?action=students`            | Lista estudiantes  |
| GET     | `/backend/api.php?action=students&id={id}`    | Un estudiante      |
| POST    | `/backend/api.php?action=students`            | Crear estudiante   |
| PUT     | `/backend/api.php?action=students&id={id}`    | Actualizar         |
| DELETE  | `/backend/api.php?action=students&id={id}`    | Eliminar           |


Pruebas con cURL

Listar estudiantes:
```bash
curl http://localhost/Parcial_IeremySaavedra/backend/api.php?action=students

Crear estudiante:
curl -X POST http://localhost/Parcial_IeremySaavedra/backend/api.php?action=students \
  -H "Content-Type: application/json" \
  -d '{"name":"Ana García","grade":4.5}'

Actualizar estudiante:
curl -X PUT "http://localhost/Parcial_IeremySaavedra/backend/api.php?action=students&id=1" \
  -H "Content-Type: application/json" \
  -d '{"name":"Ana García López","grade":4.7}'

Eliminar Estudiantes:
curl -X DELETE "http://localhost/Parcial_IeremySaavedra/backend/api.php?action=students&id=1"

