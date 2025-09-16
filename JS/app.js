// URL del API (ajústala si tu ruta cambia)
const API_URL = "http://localhost/Parcial_IeremySaavedra/backend/api.php?action=students";

// === Cargar estudiantes al iniciar ===
async function loadStudents() {
  const res = await fetch(API_URL);
  const data = await res.json();

  const tbody = document.querySelector("#studentsTable tbody");
  tbody.innerHTML = "";

  data.forEach(student => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${student.id}</td>
      <td>${student.name}</td>
      <td>${student.grade}</td>
      <td>${student.status}</td>
      <td>
        <button onclick="deleteStudent(${student.id})">Eliminar</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// === Agregar estudiante con el formulario ===
document.getElementById("studentForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const name = document.getElementById("name").value;
  const grade = parseFloat(document.getElementById("grade").value);

  // 🔹 Ya no mandamos "status", PHP lo calcula automáticamente
  const res = await fetch(API_URL, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ name, grade }) // 👈 solo estos dos
  });

  const result = await res.json();
  console.log(result);

  // Recargar lista después de agregar
  loadStudents();

  // Limpiar formulario
  e.target.reset();
});

// === Eliminar estudiante ===
async function deleteStudent(id) {
  if (!confirm("¿Seguro que quieres eliminar este estudiante?")) return;

  await fetch(`${API_URL}&id=${id}`, { method: "DELETE" });
  loadStudents(); // Recargar lista después de eliminar
}

// === Cargar al inicio ===
loadStudents();
