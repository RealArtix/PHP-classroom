const studentList = document.getElementById("studentList");
const classSelect = document.getElementById("classSelect");
const allStudentsBtn = document.getElementById("allStudentsBtn");

function loadStudents(className = "") {

    fetch("students.php?class=" + className)
        .then(response => response.json())
        .then(data => {

            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>Vezetéknév</th>
                            <th>Keresztnév</th>
                            <th>Nem</th>
                            <th>Osztály</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            data.forEach(student => {

                html += `
                    <tr>
                        <td>${student.lastname}</td>
                        <td>${student.firstname}</td>
                        <td>${student.gender}</td>
                        <td>${student.class}</td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;

            studentList.innerHTML = html;
        });
}

classSelect.addEventListener("change", function () {
    loadStudents(this.value);
});

allStudentsBtn.addEventListener("click", function (e) {

    e.preventDefault();

    classSelect.value = "";
    loadStudents();
});

loadStudents();
