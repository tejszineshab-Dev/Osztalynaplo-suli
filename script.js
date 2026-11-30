let classSelect = document.getElementById("classSelect");
let studentSelect = document.getElementById("studentSelect");
let result = document.getElementById("result");

function getAverage(grades) {
    let sum = 0;
    for (let i = 0; i < grades.length; i++) {
        sum += grades[i];
    }
    let avg = sum/grades.length
    return Math.round((avg + Number.EPSILON) * 100) / 100;
}

classSelect.addEventListener("change", () => {
    studentSelect.innerHTML = `<option value="">Choose a student!</option>`;
    if (classSelect.value === "") return;
    
    fetch(`ajax.php?action=getStudents&class=${encodeURIComponent(classSelect.value)}`)
        .then(response => response.json())
        .then(students => {
            students.forEach(student => {
                let studentName = Object.keys(student)[0]; 
                studentSelect.innerHTML += `<option value="${studentName}">${studentName}</option>`;
        });
        console.log(classSelect.value);
    });
});

studentSelect.addEventListener("change", () => {
    if (!classSelect.value || !studentSelect.value) {
        result.innerHTML = "";
        return;
    }

    fetch(`ajax.php?action=getGrades&class=${encodeURIComponent(classSelect.value)}&student=${encodeURIComponent(studentSelect.value)}`)
        .then(response => response.json())
        .then(data => {
            let out = `The choosen student was: ${classSelect.value} | ${studentSelect.value} (${data.gender}) <br>`;
            data.grades.forEach(subjectObj => {
                const [subject, subjectGrades] = Object.entries(subjectObj)[0];
                out += `${subject}: ${subjectGrades.join(", ")} | Average: ${getAverage(subjectGrades)}<br>`;
            });

            result.innerHTML = out;
        })
        .catch(error => console.error("Error:", error));
});