const API_BASE = "http://localhost/rico_api_demo/api";

const form = document.getElementById("studentForm");
const formTitle = document.getElementById("formTitle");
const submitBtn = document.getElementById("submitBtn");
const cancelBtn = document.getElementById("cancelBtn");
const studentIdInput = document.getElementById("studentId");
const studentsBody = document.getElementById("studentsBody");
const loading = document.getElementById("loading");

let isEditing = false;

loadStudents();

form.addEventListener("submit", async function (e) {
    e.preventDefault();

    const student = {
        name: document.getElementById("name").value.trim(),
        email: document.getElementById("email").value.trim(),
        phone: document.getElementById("phone").value.trim(),
        course: document.getElementById("course").value.trim(),
    };

    if (!student.name || !student.email || !student.phone || !student.course) {
        showToast("All fields are required.", "error");
        return;
    }

    if (isEditing) {
        student.id = parseInt(studentIdInput.value);
        await updateStudent(student);
    } else {
        await createStudent(student);
    }
});

cancelBtn.addEventListener("click", function () {
    resetForm();
});

async function loadStudents() {
    try {
        const res = await fetch(`${API_BASE}/read.php`);
        if (!res.ok) throw new Error("Failed to load students");
        const students = await res.json();
        renderStudents(students);
    } catch (err) {
        showToast(err.message, "error");
        studentsBody.innerHTML = '<tr><td colspan="6" class="empty-message">Failed to load students.</td></tr>';
    } finally {
        loading.style.display = "none";
    }
}

function renderStudents(students) {
    if (!students || students.length === 0) {
        studentsBody.innerHTML = '<tr><td colspan="6" class="empty-message">No students found.</td></tr>';
        return;
    }

    studentsBody.innerHTML = students.map(s => `
        <tr>
            <td>${s.id}</td>
            <td>${escapeHtml(s.name)}</td>
            <td>${escapeHtml(s.email)}</td>
            <td>${escapeHtml(s.phone)}</td>
            <td>${escapeHtml(s.course)}</td>
            <td>
                <button class="action-btn btn-edit" onclick="editStudent(${s.id})">Edit</button>
                <button class="action-btn btn-delete" onclick="deleteStudent(${s.id})">Delete</button>
            </td>
        </tr>
    `).join("");
}

async function createStudent(student) {
    try {
        const res = await fetch(`${API_BASE}/create.php`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(student),
        });
        const result = await res.json();
        if (!res.ok) throw new Error(result.message);
        showToast(result.message, "success");
        resetForm();
        await loadStudents();
    } catch (err) {
        showToast(err.message, "error");
    }
}

async function editStudent(id) {
    try {
        const res = await fetch(`${API_BASE}/read.php?id=${id}`);
        if (!res.ok) throw new Error("Student not found");
        const student = await res.json();

        document.getElementById("name").value = student.name;
        document.getElementById("email").value = student.email;
        document.getElementById("phone").value = student.phone;
        document.getElementById("course").value = student.course;
        studentIdInput.value = student.id;

        isEditing = true;
        formTitle.textContent = "Update Student";
        submitBtn.textContent = "Update Student";
        cancelBtn.style.display = "inline-block";
    } catch (err) {
        showToast(err.message, "error");
    }
}

async function updateStudent(student) {
    try {
        const res = await fetch(`${API_BASE}/update.php`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(student),
        });
        const result = await res.json();
        if (!res.ok) throw new Error(result.message);
        showToast(result.message, "success");
        resetForm();
        await loadStudents();
    } catch (err) {
        showToast(err.message, "error");
    }
}

async function deleteStudent(id) {
    if (!confirm("Are you sure you want to delete this student?")) return;

    try {
        const res = await fetch(`${API_BASE}/delete.php?id=${id}`, {
            method: "DELETE",
        });
        const result = await res.json();
        if (!res.ok) throw new Error(result.message);
        showToast(result.message, "success");
        await loadStudents();
    } catch (err) {
        showToast(err.message, "error");
    }
}

function resetForm() {
    form.reset();
    studentIdInput.value = "";
    isEditing = false;
    formTitle.textContent = "Add Student";
    submitBtn.textContent = "Add Student";
    cancelBtn.style.display = "none";
}

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

function showToast(message, type) {
    const existing = document.querySelector(".toast");
    if (existing) existing.remove();

    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    requestAnimationFrame(() => toast.classList.add("show"));

    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}
